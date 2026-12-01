<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Theme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ThemeController extends Controller
{
    /**
     * Display a listing of all installed themes
     */
    public function index(Request $request)
    {
        // Auto-seed defaults if themes table is empty
        if (Theme::count() === 0) {
            foreach (Theme::getDefaultThemesData() as $data) {
                Theme::create($data);
            }
        }

        $activeArchetype = $request->query('archetype', 'all');
        
        $query = Theme::query();
        if ($activeArchetype !== 'all') {
            $query->where('archetype', $activeArchetype);
        }
        $themes = $query->orderBy('is_active', 'desc')->orderBy('created_at', 'desc')->get();
        $allThemes = Theme::all();
        $activeTheme = Theme::getActive();
        $previousTheme = Theme::getPreviousTheme();

        // Webhook URL and Secret for Claude MCP Sync
        $mcpWebhookUrl = url('/api/themes/claude-sync');
        $mcpUrl = url('/api/mcp');
        $mcpSecretKey = config('app.key');

        return view('admin.themes.index', compact(
            'themes',
            'allThemes',
            'activeTheme',
            'previousTheme',
            'activeArchetype',
            'mcpWebhookUrl',
            'mcpUrl',
            'mcpSecretKey'
        ));
    }

    /**
     * Show form to create a new theme manually
     */
    public function create()
    {
        return view('admin.themes.create');
    }

    /**
     * Store a newly created theme
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'archetype' => 'required|string|in:ecommerce,business,blog,custom',
            'description' => 'nullable|string|max:500',
            'author' => 'nullable|string|max:100',
            'primary_color' => 'nullable|string',
            'secondary_color' => 'nullable|string',
            'bg_color' => 'nullable|string',
            'text_color' => 'nullable|string',
            'heading_font' => 'nullable|string',
            'body_font' => 'nullable|string',
            'custom_css' => 'nullable|string',
            'custom_js' => 'nullable|string',
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (Theme::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $colors = [
            'primary' => $validated['primary_color'] ?? '#4f46e5',
            'secondary' => $validated['secondary_color'] ?? '#06b6d4',
            'accent' => '#f59e0b',
            'bg' => $validated['bg_color'] ?? '#f8fafc',
            'surface' => '#ffffff',
            'text' => $validated['text_color'] ?? '#0f172a',
            'border' => '#e2e8f0',
        ];

        $typography = [
            'heading_font' => $validated['heading_font'] ?? "'Outfit', sans-serif",
            'body_font' => $validated['body_font'] ?? "'Inter', sans-serif",
        ];

        // Generate baseline home sections based on archetype
        $homeSections = $this->getDefaultSectionsForArchetype($validated['archetype'], $validated['name']);

        $theme = Theme::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'archetype' => $validated['archetype'],
            'description' => $validated['description'] ?? "Custom {$validated['archetype']} theme.",
            'author' => $validated['author'] ?? 'Site Administrator',
            'version' => '1.0.0',
            'is_active' => false,
            'is_system' => false,
            'colors' => $colors,
            'typography' => $typography,
            'layout' => ['card_radius' => '14px'],
            'custom_css' => $validated['custom_css'] ?? '',
            'custom_js' => $validated['custom_js'] ?? '',
            'home_sections' => $homeSections,
        ]);

        if ($request->boolean('activate_immediately')) {
            $theme->activate();
        }

        return redirect()->route('admin.themes.index')->with('success', "Theme '{$theme->name}' created successfully.");
    }

    /**
     * Show form to edit an existing theme
     */
    public function edit(Theme $theme)
    {
        return view('admin.themes.edit', compact('theme'));
    }

    /**
     * Update an existing theme
     */
    public function update(Request $request, Theme $theme)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'archetype' => 'required|string|in:ecommerce,business,blog,custom',
            'primary_color' => 'required|string',
            'secondary_color' => 'required|string',
            'accent_color' => 'nullable|string',
            'bg_color' => 'required|string',
            'surface_color' => 'nullable|string',
            'text_color' => 'required|string',
            'border_color' => 'nullable|string',
            'heading_font' => 'required|string',
            'body_font' => 'required|string',
            'custom_css' => 'nullable|string',
            'custom_js' => 'nullable|string',
        ]);

        $colors = $theme->colors ?? [];
        $colors['primary'] = $validated['primary_color'];
        $colors['secondary'] = $validated['secondary_color'];
        $colors['accent'] = $validated['accent_color'] ?? '#f59e0b';
        $colors['bg'] = $validated['bg_color'];
        $colors['surface'] = $validated['surface_color'] ?? '#ffffff';
        $colors['text'] = $validated['text_color'];
        $colors['border'] = $validated['border_color'] ?? '#e2e8f0';

        $typography = $theme->typography ?? [];
        $typography['heading_font'] = $validated['heading_font'];
        $typography['body_font'] = $validated['body_font'];

        $theme->update([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'archetype' => $validated['archetype'],
            'colors' => $colors,
            'typography' => $typography,
            'custom_css' => $validated['custom_css'],
            'custom_js' => $validated['custom_js'],
        ]);

        Cache::forget(Theme::CACHE_KEY);

        return redirect()->route('admin.themes.index')->with('success', "Theme '{$theme->name}' updated successfully.");
    }

    /**
     * Activate a theme
     */
    public function activate(Request $request, Theme $theme)
    {
        $theme->activate();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Theme '{$theme->name}' is now active on the website.",
                'theme' => $theme,
            ]);
        }

        return redirect()->back()->with('success', "Theme '{$theme->name}' is now active.");
    }

    /**
     * Quick Switch dropdown handler (for seamless 1-click switcher)
     */
    public function quickSwitch(Request $request)
    {
        $request->validate([
            'theme_id' => 'required|exists:themes,id',
        ]);

        $theme = Theme::findOrFail($request->theme_id);
        $theme->activate();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Switched to '{$theme->name}' ({$theme->archetype}) successfully.",
                'theme_name' => $theme->name,
                'archetype' => $theme->archetype,
            ]);
        }

        return redirect()->back()->with('success', "Website active theme changed to '{$theme->name}'.");
    }

    /**
     * Rollback / Pull Back to the previous theme modification or theme
     */
    public function rollback(Request $request)
    {
        $previousTheme = Theme::rollback();

        if ($request->wantsJson() || $request->ajax()) {
            if ($previousTheme) {
                return response()->json([
                    'success' => true,
                    'message' => "Successfully pulled back to theme: '{$previousTheme->name}' ({$previousTheme->archetype})!",
                    'theme_name' => $previousTheme->name,
                    'archetype' => $previousTheme->archetype,
                ]);
            }
            return response()->json([
                'success' => false,
                'message' => "No previous theme or modification found to pull back to.",
            ], 404);
        }

        if ($previousTheme) {
            return redirect()->back()->with('success', "Successfully pulled back to previous theme: '{$previousTheme->name}'.");
        }

        return redirect()->back()->with('error', "No previous theme found to pull back to.");
    }

    /**
     * Clone/Duplicate an existing theme
     */
    public function cloneTheme(Theme $theme)
    {
        $baseName = "Copy of " . $theme->name;
        $baseSlug = Str::slug($baseName);
        $slug = $baseSlug;
        $counter = 1;
        while (Theme::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $newTheme = $theme->replicate(['is_active', 'is_system']);
        $newTheme->name = $baseName;
        $newTheme->slug = $slug;
        $newTheme->is_active = false;
        $newTheme->is_system = false;
        $newTheme->author = auth('admin')->user()->name ?? 'Administrator';
        $newTheme->save();

        return redirect()->route('admin.themes.index')->with('success', "Cloned theme as '{$newTheme->name}'.");
    }

    /**
     * Delete a custom theme
     */
    public function destroy(Theme $theme)
    {
        if ($theme->is_system) {
            return redirect()->back()->with('error', "System theme '{$theme->name}' cannot be deleted.");
        }

        if ($theme->is_active) {
            // Revert to default store before deletion
            $default = Theme::where('slug', 'default-store')->first();
            if ($default) {
                $default->activate();
            }
        }

        $themeName = $theme->name;
        $theme->delete();
        Cache::forget(Theme::CACHE_KEY);

        return redirect()->route('admin.themes.index')->with('success', "Theme '{$themeName}' deleted successfully.");
    }

    /**
     * AI Theme Generator (Supports Claude via OpenRouter, Smart Algorithmic Synthesis & Live Preview)
     */
    public function aiGenerate(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string|min:3|max:1000',
            'archetype' => 'nullable|string|in:ecommerce,business,blog,custom',
            'auto_activate' => 'nullable|boolean',
            'engine' => 'nullable|string',
        ]);

        $prompt = trim($request->prompt);
        $archetype = $request->archetype ?: $this->detectArchetypeFromPrompt($prompt);

        // 1. Try Claude via OpenRouter if requested or configured
        $design = null;
        if ($request->engine !== 'algorithmic') {
            $design = $this->generateWithClaude($prompt, $archetype);
        }

        // 2. Fallback to smart algorithmic synthesizer
        if (!$design) {
            $design = $this->synthesizeDesignFromPrompt($prompt, $archetype);
        }

        $baseSlug = Str::slug($design['name']);
        $slug = $baseSlug . '-' . time();

        $theme = Theme::create([
            'name' => $design['name'],
            'slug' => $slug,
            'archetype' => $archetype,
            'description' => $design['description'] ?? "AI-Generated theme for: \"{$prompt}\"",
            'author' => $design['author'] ?? 'Rshop AI Designer',
            'version' => '1.0.0',
            'is_active' => false,
            'is_system' => false,
            'colors' => $design['colors'],
            'typography' => $design['typography'],
            'layout' => $design['layout'] ?? ['card_radius' => '14px'],
            'custom_css' => $design['custom_css'] ?? '',
            'custom_html' => $design['custom_html'] ?? null,
            'custom_js' => $design['custom_js'] ?? '',
            'home_sections' => $design['home_sections'] ?? $this->getDefaultSectionsForArchetype($archetype, $design['name']),
            'prompt_history' => [
                'prompt' => $prompt,
                'generated_at' => now()->toIso8601String(),
                'user' => auth('admin')->user()->email ?? 'admin',
            ],
        ]);

        $shouldActivate = $request->boolean('auto_activate');
        if ($shouldActivate) {
            $theme->activate(true);
        }

        $previewUrl = url('/?theme_preview=' . $theme->id);

        if ($request->wantsJson() || $request->ajax() || $request->boolean('preview_only')) {
            return response()->json([
                'success' => true,
                'message' => "AI Theme '{$theme->name}' generated successfully!",
                'theme' => $theme,
                'theme_id' => $theme->id,
                'theme_slug' => $theme->slug,
                'preview_url' => $previewUrl,
                'is_active' => $theme->is_active,
                'colors' => $theme->colors,
                'typography' => $theme->typography,
                'edit_url' => route('admin.themes.edit', $theme->id),
                'redirect_url' => route('admin.themes.index'),
            ]);
        }

        return redirect()->route('admin.themes.index')->with('success', "AI Theme '{$theme->name}' generated successfully!");
    }

    /**
     * Generate theme design using Claude AI (OpenRouter integration)
     */
    protected function generateWithClaude(string $prompt, string $archetype): ?array
    {
        $settings = \App\Models\Setting::first();
        $apiKey = $settings->openrouter_api_key ?? null;
        if (!$apiKey) {
            return null;
        }

        $system = "You are an expert full-stack web theme and UI designer for Rshop Marketplace.
Based on the user's prompt, generate a complete, production-grade theme design JSON.
Output ONLY valid JSON with no markdown wrapping or backticks.
JSON Structure:
{
  \"name\": \"Descriptive Theme Name\",
  \"archetype\": \"{$archetype}\",
  \"description\": \"Short visual description\",
  \"colors\": {
    \"primary\": \"#hex\",
    \"secondary\": \"#hex\",
    \"accent\": \"#hex\",
    \"bg\": \"#hex\",
    \"surface\": \"#hex\",
    \"text\": \"#hex\",
    \"border\": \"#hex\"
  },
  \"typography\": {
    \"heading_font\": \"'Outfit', sans-serif\",
    \"body_font\": \"'Inter', sans-serif\"
  },
  \"layout\": {
    \"card_radius\": \"8px\"
  },
  \"custom_css\": \"Valid CSS targeting .main-header, .search-bar-enhanced, .search-btn, .rubbyn-product-card, .btn-primary, body, etc.\",
  \"custom_html\": \"Optional complete custom storefront Blade template code using available variables (\$categories, \$shopTodayProducts, \$flashSaleProducts, @include('partials.product-card', ['p' => \$p]))\"
}";

        try {
            $response = \Illuminate\Support\Facades\Http::timeout(15)->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
                'HTTP-Referer' => url('/'),
                'X-Title' => 'Rshop Universal Theme Studio',
            ])->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => 'anthropic/claude-3.5-sonnet',
                'messages' => [
                    ['role' => 'system', 'content' => $system],
                    ['role' => 'user', 'content' => "Create theme for: {$prompt}. Archetype: {$archetype}."],
                ],
                'temperature' => 0.7,
            ]);

            if ($response->successful()) {
                $content = trim($response->json('choices.0.message.content'));
                $content = preg_replace('/^```(?:json)?\s*/i', '', $content);
                $content = preg_replace('/\s*```$/i', '', $content);
                $decoded = json_decode($content, true);
                if (is_array($decoded) && !empty($decoded['colors'])) {
                    $decoded['author'] = 'Anthropic Claude 3.5 (OpenRouter)';
                    return $decoded;
                }
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Claude OpenRouter generation failed, falling back: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Direct Claude MCP / Webhook Sync (Receives themes pushed directly by Claude)
     */
    public function claudeWebhook(Request $request)
    {
        // Simple security token check
        $providedSecret = $request->header('X-Claude-Secret') ?? $request->input('secret_key');
        if ($providedSecret && $providedSecret !== config('app.key')) {
            return response()->json(['error' => 'Unauthorized sync key'], 401);
        }

        $payload = $request->json()->all() ?: $request->all();

        $name = $payload['name'] ?? 'Claude Custom Theme ' . date('M d');
        $archetype = $payload['archetype'] ?? 'business';
        $colors = $payload['colors'] ?? [
            'primary' => '#6366f1',
            'secondary' => '#06b6d4',
            'accent' => '#f59e0b',
            'bg' => '#f8fafc',
            'surface' => '#ffffff',
            'text' => '#0f172a',
            'border' => '#e2e8f0',
        ];

        $slug = Str::slug($name) . '-' . time();

        $theme = Theme::create([
            'name' => $name,
            'slug' => $slug,
            'archetype' => $archetype,
            'description' => $payload['description'] ?? 'Synced directly from Claude MCP Connector.',
            'author' => 'Anthropic Claude AI',
            'version' => '1.0.0',
            'is_active' => false,
            'is_system' => false,
            'colors' => $colors,
            'typography' => $payload['typography'] ?? [
                'heading_font' => "'Outfit', sans-serif",
                'body_font' => "'Inter', sans-serif",
            ],
            'layout' => $payload['layout'] ?? ['card_radius' => '16px'],
            'custom_css' => $payload['custom_css'] ?? '',
            'home_sections' => $payload['home_sections'] ?? $this->getDefaultSectionsForArchetype($archetype, $name),
            'mcp_synced_at' => now(),
        ]);

        if (!empty($payload['activate'])) {
            $theme->activate();
        }

        return response()->json([
            'success' => true,
            'message' => "Theme '{$theme->name}' successfully pushed and created via Claude MCP Sync!",
            'theme_id' => $theme->id,
            'theme_slug' => $theme->slug,
            'is_active' => $theme->is_active,
        ]);
    }

    /**
     * Quick Paste Blueprint (Allows pasting Claude-generated JSON/CSS directly)
     */
    public function quickPaste(Request $request)
    {
        $request->validate([
            'blueprint' => 'required|string',
            'name' => 'nullable|string|max:100',
            'archetype' => 'nullable|string|in:ecommerce,business,blog,custom',
        ]);

        $raw = trim($request->blueprint);
        $data = [];

        // Check if user pasted valid JSON
        if (str_starts_with($raw, '{') && str_ends_with($raw, '}')) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $data = $decoded;
            }
        }

        $name = $request->name ?: ($data['name'] ?? 'Pasted AI Theme ' . date('M d H:i'));
        $archetype = $request->archetype ?: ($data['archetype'] ?? 'business');
        $slug = Str::slug($name) . '-' . rand(100, 999);

        $colors = $data['colors'] ?? [
            'primary' => '#2563eb',
            'secondary' => '#10b981',
            'accent' => '#f59e0b',
            'bg' => '#ffffff',
            'surface' => '#f8fafc',
            'text' => '#1e293b',
            'border' => '#e2e8f0',
        ];

        // If raw was CSS rather than JSON
        $customCss = $data['custom_css'] ?? (str_contains($raw, '{') && str_contains($raw, ':') && !is_array($data) ? $raw : '');

        $theme = Theme::create([
            'name' => $name,
            'slug' => $slug,
            'archetype' => $archetype,
            'description' => 'Created via 1-Click AI Blueprint Paste.',
            'author' => 'AI Blueprint',
            'version' => '1.0.0',
            'is_active' => false,
            'is_system' => false,
            'colors' => $colors,
            'typography' => $data['typography'] ?? [
                'heading_font' => "'Outfit', sans-serif",
                'body_font' => "'Inter', sans-serif",
            ],
            'layout' => $data['layout'] ?? ['card_radius' => '14px'],
            'custom_css' => $customCss,
            'home_sections' => $data['home_sections'] ?? $this->getDefaultSectionsForArchetype($archetype, $name),
        ]);

        if ($request->boolean('activate_immediately')) {
            $theme->activate();
        }

        return redirect()->route('admin.themes.index')->with('success', "Pasted Theme '{$theme->name}' applied successfully.");
    }

    /**
     * Detect archetype from user prompt keywords
     */
    protected function detectArchetypeFromPrompt(string $prompt): string
    {
        $p = strtolower($prompt);
        if (str_contains($p, 'blog') || str_contains($p, 'news') || str_contains($p, 'magazine') || str_contains($p, 'article')) {
            return 'blog';
        }
        if (str_contains($p, 'shop') || str_contains($p, 'store') || str_contains($p, 'ecommerce') || str_contains($p, 'product') || str_contains($p, 'cart')) {
            return 'ecommerce';
        }
        if (str_contains($p, 'real estate') || str_contains($p, 'property') || str_contains($p, 'booking') || str_contains($p, 'hotel') || str_contains($p, 'listing')) {
            return 'custom';
        }
        return 'business';
    }

    /**
     * Synthesize design tokens, palette, and CSS from natural language prompt
     */
    protected function synthesizeDesignFromPrompt(string $prompt, string $archetype): array
    {
        $p = strtolower($prompt);

        // Color extraction, brand and moods
        $isAmazon = str_contains($p, 'amazon') || str_contains($p, 'mega mart') || str_contains($p, 'megamart') || str_contains($p, 'walmart') || str_contains($p, 'marketplace');
        $isNike = str_contains($p, 'nike') || str_contains($p, 'sport') || str_contains($p, 'athletic') || str_contains($p, 'sneaker');
        $isDark = str_contains($p, 'dark') || str_contains($p, 'black') || str_contains($p, 'night');
        $isLuxury = str_contains($p, 'luxury') || str_contains($p, 'gold') || str_contains($p, 'premium') || str_contains($p, 'elegant');
        $isTech = str_contains($p, 'tech') || str_contains($p, 'neon') || str_contains($p, 'cyber') || str_contains($p, 'startup') || str_contains($p, 'saas');
        $isHealth = str_contains($p, 'health') || str_contains($p, 'medical') || str_contains($p, 'clinic') || str_contains($p, 'doctor') || str_contains($p, 'pharma');
        $isGreen = str_contains($p, 'green') || str_contains($p, 'organic') || str_contains($p, 'eco') || str_contains($p, 'nature') || str_contains($p, 'farm');

        $customHtml = null;

        if ($isAmazon) {
            $primary = '#131921'; // Amazon Dark Navy
            $secondary = '#232f3e'; // Amazon Subnav
            $accent = '#febd69'; // Amazon Gold
            $bg = '#eaeded'; // Amazon Light Gray Background
            $surface = '#ffffff';
            $text = '#0f1111';
            $headingFont = "'Inter', sans-serif";
            $titlePrefix = 'Amazon Mega Mart';
            $name = "Amazon-Style Mega Mart";

            $customCss = "
            /* Amazon Mega Mart Pro Styling */
            body { background-color: #eaeded !important; color: #0f1111 !important; font-family: 'Inter', sans-serif !important; }
            .main-header { background: #131921 !important; color: #ffffff !important; border-bottom: none !important; }
            .logo h1, .logo a { color: #ffffff !important; }
            .search-bar-enhanced { border: 2px solid #febd69 !important; border-radius: 4px !important; }
            .category-dropdown { background: #f3f3f3 !important; border-right: 1px solid #ddd !important; }
            .search-btn { background: #febd69 !important; color: #111 !important; font-weight: 700 !important; }
            .cart-btn { background: #febd69 !important; color: #111 !important; }
            .rubbyn-product-card { border: 1px solid #e7e7e7 !important; border-radius: 4px !important; background: #ffffff !important; transition: transform 0.2s, box-shadow 0.2s !important; }
            .rubbyn-product-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.12) !important; transform: translateY(-2px); }
            .btn-primary, .rubbyn-product-card .btn { background: #ffd814 !important; border-color: #fcd200 !important; color: #0f1111 !important; border-radius: 20px !important; font-weight: 600 !important; }
            .btn-primary:hover, .rubbyn-product-card .btn:hover { background: #f7ca00 !important; }
            .amazon-subnav { background: #232f3e; color: #ffffff; padding: 8px 16px; font-size: 0.88rem; display: flex; gap: 20px; align-items: center; overflow-x: auto; }
            .amazon-subnav a { color: #ffffff; text-decoration: none; font-weight: 500; white-space: nowrap; }
            .amazon-subnav a:hover { color: #febd69; }
            .amazon-quad-box { background: #ffffff; border-radius: 4px; padding: 20px; border: 1px solid #e2e8f0; height: 100%; box-shadow: 0 1px 3px rgba(0,0,0,0.06); }
            ";

            $customHtml = <<<'HTML'
<!-- Amazon Sub-navigation strip -->
<div class="amazon-subnav shadow-sm mb-3">
    <div class="container d-flex align-items-center gap-3 overflow-x-auto py-1">
        <a href="{{ route('products.index') }}" class="d-flex align-items-center gap-1.5 fw-bold"><i class="fas fa-bars"></i> All Categories</a>
        <a href="{{ route('products.index', ['deals' => 1]) }}">Today's Deals</a>
        <a href="{{ route('products.index') }}">Best Sellers</a>
        <a href="{{ route('help-center') }}">Customer Service</a>
        <a href="{{ route('seller.register') }}">Sell on Rshop</a>
        @if(isset($categories))
            @foreach($categories->take(4) as $c)
                <a href="{{ route('products.index', ['category' => $c->id]) }}">{{ $c->name }}</a>
            @endforeach
        @endif
    </div>
</div>

<div class="container mb-4">
    <!-- Amazon 4-in-1 Quad Feature Boxes -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="amazon-quad-box">
                <h5 class="fw-bold mb-3" style="font-size: 1.05rem;">Top Deals in Electronics</h5>
                <div class="rounded-3 overflow-hidden bg-light mb-2 text-center p-3">
                    <i class="fas fa-headphones-simple fa-3x text-primary opacity-75"></i>
                </div>
                <a href="{{ route('products.index') }}" class="small text-primary fw-semibold text-decoration-none">Explore deals <i class="fas fa-arrow-right small"></i></a>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="amazon-quad-box">
                <h5 class="fw-bold mb-3" style="font-size: 1.05rem;">Refresh Your Space</h5>
                <div class="rounded-3 overflow-hidden bg-light mb-2 text-center p-3">
                    <i class="fas fa-couch fa-3x text-success opacity-75"></i>
                </div>
                <a href="{{ route('products.index') }}" class="small text-primary fw-semibold text-decoration-none">Shop home & living <i class="fas fa-arrow-right small"></i></a>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="amazon-quad-box">
                <h5 class="fw-bold mb-3" style="font-size: 1.05rem;">Trending in Fashion</h5>
                <div class="rounded-3 overflow-hidden bg-light mb-2 text-center p-3">
                    <i class="fas fa-shirt fa-3x text-warning opacity-75"></i>
                </div>
                <a href="{{ route('products.index') }}" class="small text-primary fw-semibold text-decoration-none">See collections <i class="fas fa-arrow-right small"></i></a>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="amazon-quad-box">
                <h5 class="fw-bold mb-3" style="font-size: 1.05rem;">Verified Multi-Vendor Stores</h5>
                <div class="rounded-3 overflow-hidden bg-light mb-2 text-center p-3">
                    <i class="fas fa-store fa-3x text-info opacity-75"></i>
                </div>
                <a href="{{ route('seller.register') }}" class="small text-primary fw-semibold text-decoration-none">Discover sellers <i class="fas fa-arrow-right small"></i></a>
            </div>
        </div>
    </div>

    <!-- Amazon Storefront Products Feed -->
    <div class="bg-white p-4 rounded-3 border mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0" style="font-size: 1.25rem;">Popular Products Recommended For You</h4>
            <a href="{{ route('products.index') }}" class="small text-primary fw-semibold text-decoration-none">See all products <i class="fas fa-angle-right"></i></a>
        </div>
        <div class="row g-3">
            @if(isset($shopTodayProducts) && count($shopTodayProducts) > 0)
                @foreach($shopTodayProducts as $p)
                    <div class="col-6 col-md-4 col-lg-3">
                        @include('partials.product-card', ['p' => $p])
                    </div>
                @endforeach
            @elseif(isset($onlyForYouProducts) && count($onlyForYouProducts) > 0)
                @foreach($onlyForYouProducts->take(8) as $p)
                    <div class="col-6 col-md-4 col-lg-3">
                        @include('partials.product-card', ['p' => $p])
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>
HTML;
        } elseif ($isLuxury) {
            $primary = '#b45309'; // Gold/Amber
            $secondary = '#1e293b';
            $accent = '#d97706';
            $bg = $isDark ? '#0f172a' : '#fafaf9';
            $surface = $isDark ? '#1e293b' : '#ffffff';
            $text = $isDark ? '#f8fafc' : '#1c1917';
            $headingFont = "'Playfair Display', Georgia, serif";
            $titlePrefix = 'Luxe';
        } elseif ($isTech) {
            $primary = '#6366f1'; // Indigo
            $secondary = '#06b6d4'; // Cyan
            $accent = '#ec4899'; // Pink
            $bg = $isDark ? '#090d16' : '#f8fafc';
            $surface = $isDark ? '#131b2e' : '#ffffff';
            $text = $isDark ? '#f1f5f9' : '#0f172a';
            $headingFont = "'Outfit', sans-serif";
            $titlePrefix = 'NextGen';
        } elseif ($isHealth) {
            $primary = '#0d9488'; // Teal
            $secondary = '#0284c7'; // Sky
            $accent = '#10b981';
            $bg = '#f0fdfa';
            $surface = '#ffffff';
            $text = '#134e4a';
            $headingFont = "'Plus Jakarta Sans', sans-serif";
            $titlePrefix = 'Care';
        } elseif ($isGreen) {
            $primary = '#15803d'; // Emerald/Green
            $secondary = '#ca8a04';
            $accent = '#eab308';
            $bg = '#f0fdf4';
            $surface = '#ffffff';
            $text = '#14532d';
            $headingFont = "'Outfit', sans-serif";
            $titlePrefix = 'Pure';
        } else {
            $primary = '#2563eb'; // Royal Blue
            $secondary = '#4f46e5';
            $accent = '#f59e0b';
            $bg = $isDark ? '#0f172a' : '#f8fafc';
            $surface = $isDark ? '#1e293b' : '#ffffff';
            $text = $isDark ? '#f8fafc' : '#1e293b';
            $headingFont = "'Outfit', sans-serif";
            $titlePrefix = 'Modern';
        }

        if (!isset($name)) {
            $cleanWords = array_filter(explode(' ', preg_replace('/[^a-zA-Z0-9\s]/', '', $prompt)), function($w) {
                return strlen($w) > 3 && !in_array(strtolower($w), ['create', 'make', 'theme', 'website', 'with', 'that', 'design', 'please']);
            });
            $subject = !empty($cleanWords) ? ucfirst(reset($cleanWords)) : ucfirst($archetype);
            $name = "{$titlePrefix} {$subject} Theme";
        }

        if (!isset($customCss)) {
            $customCss = "
            /* Generated for: {$name} */
            body { font-family: 'Inter', sans-serif; background-color: {$bg}; color: {$text}; }
            .hero-banner-custom {
                background: linear-gradient(135deg, {$primary} 0%, {$secondary} 100%);
                color: #ffffff;
                border-radius: 16px;
                padding: 60px 40px;
            }
            .ai-theme-badge {
                background-color: {$primary};
                color: #ffffff;
                font-weight: 600;
                padding: 4px 12px;
                border-radius: 20px;
            }
            ";
        }

        return [
            'name' => $name,
            'colors' => [
                'primary' => $primary,
                'secondary' => $secondary,
                'accent' => $accent,
                'bg' => $bg,
                'surface' => $surface,
                'text' => $text,
                'border' => $isDark ? '#334155' : '#e2e8f0',
            ],
            'typography' => [
                'heading_font' => $headingFont,
                'body_font' => "'Inter', sans-serif",
            ],
            'layout' => [
                'card_radius' => '16px',
                'is_dark' => $isDark,
            ],
            'custom_css' => $customCss,
            'custom_html' => $customHtml,
            'home_sections' => $this->getDefaultSectionsForArchetype($archetype, $name),
        ];
    }

    /**
     * Get default home sections based on archetype
     */
    protected function getDefaultSectionsForArchetype(string $archetype, string $name): array
    {
        if ($archetype === 'business') {
            return [
                ['type' => 'business_hero', 'title' => "{$name} - Business Overview & Hero", 'active' => true],
                ['type' => 'business_services', 'title' => 'Our Core Services & Solutions', 'active' => true],
                ['type' => 'business_about', 'title' => 'About Our Agency & Mission', 'active' => true],
                ['type' => 'business_portfolio', 'title' => 'Featured Projects & Deliverables', 'active' => true],
                ['type' => 'business_testimonials', 'title' => 'Client Testimonials', 'active' => true],
                ['type' => 'business_inquiry', 'title' => 'Request a Quote / Contact', 'active' => true],
            ];
        }

        if ($archetype === 'blog') {
            return [
                ['type' => 'blog_featured_hero', 'title' => 'Featured Lead Article', 'active' => true],
                ['type' => 'blog_trending_grid', 'title' => 'Trending Stories & Editor\'s Pick', 'active' => true],
                ['type' => 'blog_categories_feed', 'title' => 'Articles by Topic', 'active' => true],
                ['type' => 'blog_newsletter', 'title' => 'Subscribe to Our Newsletter', 'active' => true],
            ];
        }

        if ($archetype === 'custom') {
            return [
                ['type' => 'realestate_hero_search', 'title' => 'Hero Search & Listings', 'active' => true],
                ['type' => 'realestate_listings_grid', 'title' => 'Featured Listings & Properties', 'active' => true],
                ['type' => 'realestate_mortgage_calculator', 'title' => 'Dynamic Mortgage Calculator', 'active' => true],
                ['type' => 'realestate_inquiry_card', 'title' => 'Schedule a Tour / Contact', 'active' => true],
            ];
        }

        // Default e-commerce
        return [
            ['type' => 'ecommerce_hero', 'title' => 'Main Banner Slider', 'active' => true],
            ['type' => 'ecommerce_flash_sales', 'title' => 'Flash Sales Countdown', 'active' => true],
            ['type' => 'ecommerce_categories', 'title' => 'Shop by Category', 'active' => true],
            ['type' => 'ecommerce_featured_products', 'title' => 'Featured Products', 'active' => true],
            ['type' => 'ecommerce_vendors', 'title' => 'Top Verified Sellers', 'active' => true],
        ];
    }
}
