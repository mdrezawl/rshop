<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Theme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class McpController extends Controller
{
    /**
     * Unified MCP Handler for GET, POST, and OPTIONS requests
     * Model Context Protocol (MCP) JSON-RPC 2.0 implementation for Claude.ai
     */
    public function handle(Request $request)
    {
        $corsHeaders = [
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, POST, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, Authorization, X-Requested-With, X-Claude-Secret, Accept, Mcp-Session-Id',
        ];

        // 1. Handle Preflight OPTIONS
        if ($request->isMethod('OPTIONS')) {
            return response('', 204, $corsHeaders);
        }

        // 2. Handle GET request (SSE Stream or Server Info Check)
        if ($request->isMethod('GET')) {
            if (str_contains($request->header('Accept', ''), 'text/event-stream')) {
                return response("event: endpoint\ndata: " . url('/api/mcp') . "\n\n", 200, array_merge($corsHeaders, [
                    'Content-Type' => 'text/event-stream',
                    'Cache-Control' => 'no-cache',
                    'Connection' => 'keep-alive',
                ]));
            }

            return response()->json([
                'status' => 'online',
                'service' => 'Rshop Universal Theme Studio MCP Server',
                'version' => '2.0.0',
                'protocolVersion' => '2024-11-05',
                'description' => 'Full-Stack Anthropic Claude Remote Connector for instant live theme design, custom layouts, Blade templates, and rollback.',
                'tools' => [
                    'create_and_activate_theme',
                    'update_theme_template',
                    'read_theme_template',
                    'get_site_architecture_cheatsheet',
                    'rollback_theme',
                    'list_installed_themes',
                    'get_active_theme',
                    'delete_theme',
                    'list_features',
                    'toggle_feature',
                ],
            ], 200, $corsHeaders);
        }

        // 3. Handle POST request (JSON-RPC 2.0)
        $raw = $request->getContent();
        $payload = json_decode($raw, true);

        if (!$payload) {
            $payload = $request->all();
        }

        // Support batch or single JSON-RPC
        if (isset($payload[0]) && is_array($payload[0])) {
            $responses = [];
            foreach ($payload as $single) {
                $res = $this->processJsonRpc($single);
                if ($res !== null) {
                    $responses[] = $res;
                }
            }
            return response()->json($responses, 200, $corsHeaders);
        }

        $response = $this->processJsonRpc($payload);
        if ($response === null) {
            return response('', 204, $corsHeaders);
        }

        return response()->json($response, 200, $corsHeaders);
    }

    /**
     * Process an individual JSON-RPC 2.0 message
     */
    protected function processJsonRpc(?array $msg): ?array
    {
        if (!$msg || !is_array($msg)) {
            return [
                'jsonrpc' => '2.0',
                'id' => null,
                'error' => [
                    'code' => -32700,
                    'message' => 'Parse error: invalid JSON payload',
                ],
            ];
        }

        $id = $msg['id'] ?? null;
        $method = $msg['method'] ?? '';
        $params = $msg['params'] ?? [];

        switch ($method) {
            case 'initialize':
                return [
                    'jsonrpc' => '2.0',
                    'id' => $id,
                    'result' => [
                        'protocolVersion' => '2024-11-05',
                        'capabilities' => [
                            'tools' => [
                                'listChanged' => false,
                            ],
                        ],
                        'serverInfo' => [
                            'name' => 'Rshop Universal Theme Studio',
                            'version' => '2.0.0',
                        ],
                    ],
                ];

            case 'notifications/initialized':
            case 'initialized':
                return $id !== null ? ['jsonrpc' => '2.0', 'id' => $id, 'result' => []] : null;

            case 'ping':
                return [
                    'jsonrpc' => '2.0',
                    'id' => $id,
                    'result' => (object)[],
                ];

            case 'tools/list':
                return [
                    'jsonrpc' => '2.0',
                    'id' => $id,
                    'result' => [
                        'tools' => $this->getToolsSchema(),
                    ],
                ];

            case 'tools/call':
                $toolName = $params['name'] ?? '';
                $toolArgs = $params['arguments'] ?? [];
                return [
                    'jsonrpc' => '2.0',
                    'id' => $id,
                    'result' => $this->executeToolCall($toolName, $toolArgs),
                ];

            default:
                if ($id === null) {
                    return null;
                }
                return [
                    'jsonrpc' => '2.0',
                    'id' => $id,
                    'error' => [
                        'code' => -32601,
                        'message' => "Method '{$method}' not found",
                    ],
                ];
        }
    }

    /**
     * Define schemas for all tools available to Claude
     */
    protected function getToolsSchema(): array
    {
        return [
            [
                'name' => 'get_site_architecture_cheatsheet',
                'description' => 'Get the complete cheat-sheet of the website DOM structure, exact CSS classes, available Blade components, and database variables. Call this FIRST when asked to build realistic themes like Amazon, Nike, Apple, or custom layouts.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => (object)[],
                ],
            ],
            [
                'name' => 'create_and_activate_theme',
                'description' => 'Synthesize a new theme with full control over colors, fonts, CSS, layout configuration, and even full custom HTML/Blade homepage templates. Immediately activates it live on the site, saving it as an individual theme in the database.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'name' => [
                            'type' => 'string',
                            'description' => 'Descriptive name for the theme (e.g. "Amazon Mega Mart", "Cyberpunk Tech Store", "Minimalist Luxury")',
                        ],
                        'archetype' => [
                            'type' => 'string',
                            'enum' => ['ecommerce', 'business', 'blog', 'custom'],
                            'description' => 'Website archetype: "ecommerce", "business", "blog", "custom"',
                        ],
                        'description' => [
                            'type' => 'string',
                            'description' => 'Brief explanation of visual direction and purpose',
                        ],
                        'primary_color' => [
                            'type' => 'string',
                            'description' => 'Hex code for primary color (e.g. "#131921" for Amazon dark navy or "#2563eb")',
                        ],
                        'secondary_color' => [
                            'type' => 'string',
                            'description' => 'Hex code for secondary accent color (e.g. "#febd69" for Amazon orange)',
                        ],
                        'accent_color' => [
                            'type' => 'string',
                            'description' => 'Hex code for highlight badge / star color (e.g. "#f59e0b" or "#ff9900")',
                        ],
                        'bg_color' => [
                            'type' => 'string',
                            'description' => 'Hex code for body background (e.g. "#eaeded" for Amazon gray)',
                        ],
                        'surface_color' => [
                            'type' => 'string',
                            'description' => 'Hex code for card/surface color (e.g. "#ffffff")',
                        ],
                        'text_color' => [
                            'type' => 'string',
                            'description' => 'Hex code for text (e.g. "#0f1111")',
                        ],
                        'heading_font' => [
                            'type' => 'string',
                            'description' => 'CSS font family for headings (e.g. "\'Outfit\', sans-serif" or "\'Inter\', sans-serif")',
                        ],
                        'body_font' => [
                            'type' => 'string',
                            'description' => 'CSS font family for body text',
                        ],
                        'custom_css' => [
                            'type' => 'string',
                            'description' => 'Custom CSS code targeting site elements: .main-header, .navbar, .search-bar-enhanced, .search-btn, .rubbyn-product-card, .btn-primary, .category-dropdown, .filter-sidebar, etc.',
                        ],
                        'custom_html' => [
                            'type' => 'string',
                            'description' => 'OPTIONAL full custom HTML/Blade layout code for the homepage template! You can output complete layouts with sub-nav bars, quad feature boxes, horizontal deal carousels, sidebars, and product feeds. Variables available: $categories, $products, $flashSaleProducts, $newArrivalProducts, $shopTodayProducts, $brands, $sections. Use @include(\'partials.product-card\', [\'p\' => $product]) to render standard product cards.',
                        ],
                        'custom_js' => [
                            'type' => 'string',
                            'description' => 'Optional custom JavaScript',
                        ],
                        'layout' => [
                            'type' => 'object',
                            'description' => 'Optional layout configuration object (e.g. {"navbar_style": "amazon_strip", "card_style": "flat_white", "has_sidebar": true})',
                        ],
                        'activate' => [
                            'type' => 'boolean',
                            'description' => 'Whether to immediately activate this theme live on the website (defaults to true)',
                        ],
                    ],
                    'required' => ['name', 'archetype'],
                ],
            ],
            [
                'name' => 'update_theme_template',
                'description' => 'Update an existing theme\'s layout, custom_html, custom_css, colors, typography, or sections without creating a new theme. Perfect for refining or fixing themes (like Amazon Mega Mart).',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'theme_identifier' => [
                            'type' => 'string',
                            'description' => 'Slug or integer ID of the theme to update (e.g. "rshop-mega-mart" or active theme)',
                        ],
                        'custom_html' => [
                            'type' => 'string',
                            'description' => 'New custom HTML/Blade layout template code for the homepage',
                        ],
                        'custom_css' => [
                            'type' => 'string',
                            'description' => 'New or updated custom CSS',
                        ],
                        'colors' => [
                            'type' => 'object',
                            'description' => 'Updated colors array {primary, secondary, accent, bg, surface, text}',
                        ],
                        'name' => [
                            'type' => 'string',
                            'description' => 'Updated name',
                        ],
                        'activate' => [
                            'type' => 'boolean',
                            'description' => 'Whether to ensure this theme is active immediately',
                        ],
                    ],
                    'required' => ['theme_identifier'],
                ],
            ],
            [
                'name' => 'read_theme_template',
                'description' => 'Read an existing theme\'s current custom_html, custom_css, and metadata.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'theme_identifier' => [
                            'type' => 'string',
                            'description' => 'Slug or integer ID of the theme (defaults to active theme if empty)',
                        ],
                    ],
                ],
            ],
            [
                'name' => 'rollback_theme',
                'description' => 'Pull back (revert) the website to the previous active theme before the latest modification or activation.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => (object)[],
                ],
            ],
            [
                'name' => 'list_installed_themes',
                'description' => 'List all installed themes in the website database, showing active status, archetype, author, and slugs.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => (object)[],
                ],
            ],
            [
                'name' => 'get_active_theme',
                'description' => 'Get full details of the currently live active theme on the website.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => (object)[],
                ],
            ],
            [
                'name' => 'delete_theme',
                'description' => 'Delete an individual custom theme from the website gallery by its slug or ID.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'theme_identifier' => [
                            'type' => 'string',
                            'description' => 'Slug or integer ID of the theme to delete',
                        ],
                    ],
                    'required' => ['theme_identifier'],
                ],
            ],
            [
                'name' => 'list_features',
                'description' => 'List all modular CMS features and capabilities (EcommerceCore, MultiVendor, Subscription, FlashSales, CouponSystem, WishlistSystem, ProductCompare, ProductReviews, LiveChat, ShippingMatrix, etc.) and their current active/inactive status.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => (object)[],
                ],
            ],
            [
                'name' => 'toggle_feature',
                'description' => 'Manually activate or deactivate any modular CMS feature (e.g. "MultiVendor" to toggle multi-vendor seller system on/off, "EcommerceCore" to toggle between e-commerce and catalog showcase mode, "FlashSales", "CouponSystem", "WishlistSystem", "ShippingMatrix", etc.).',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'feature_name' => [
                            'type' => 'string',
                            'description' => 'Name or alias of the feature module (e.g. "MultiVendor", "EcommerceCore", "FlashSales", "CouponSystem", "WishlistSystem", "ShippingMatrix")',
                        ],
                        'action' => [
                            'type' => 'string',
                            'enum' => ['enable', 'disable', 'toggle'],
                            'description' => 'Action to perform: "enable", "disable", or "toggle" (defaults to "toggle")',
                        ],
                    ],
                    'required' => ['feature_name'],
                ],
            ],
        ];
    }

    /**
     * Execute an MCP Tool Call
     */
    protected function executeToolCall(string $toolName, array $args): array
    {
        switch ($toolName) {
            case 'get_site_architecture_cheatsheet':
                return $this->toolGetSiteArchitectureCheatsheet();

            case 'create_and_activate_theme':
                return $this->toolCreateAndActivateTheme($args);

            case 'update_theme_template':
                return $this->toolUpdateThemeTemplate($args);

            case 'read_theme_template':
                return $this->toolReadThemeTemplate($args);

            case 'rollback_theme':
                return $this->toolRollbackTheme();

            case 'list_installed_themes':
                return $this->toolListInstalledThemes();

            case 'get_active_theme':
                return $this->toolGetActiveTheme();

            case 'delete_theme':
                return $this->toolDeleteTheme($args);

            case 'list_features':
                return $this->toolListFeatures();

            case 'toggle_feature':
                return $this->toolToggleFeature($args);

            default:
                return [
                    'content' => [
                        [
                            'type' => 'text',
                            'text' => "Tool '{$toolName}' is not recognized.",
                        ],
                    ],
                    'isError' => true,
                ];
        }
    }

    /**
     * Tool: Architecture Cheatsheet for Claude
     */
    protected function toolGetSiteArchitectureCheatsheet(): array
    {
        $doc = <<<EOT
=== RSHOP UNIVERSAL CMS - SITE ARCHITECTURE & BLADE CHEATSHEET ===

YOU HAVE FULL ACCESS TO DEVELOP COMPLETE, BESPOKE THEMES!
You are NOT limited to colors or CSS. You can supply complete HTML/Blade homepage layouts (`custom_html`) and targeted CSS (`custom_css`).

--- 1. EXACT CSS CLASS MAPPINGS FOR HEADER & COMPONENTS ---
* Top utility strip: `.top-header-content`, `.top-left`, `.top-right`, `.top-link`
* Main Navbar Header: `.main-header`, `.navbar`, `.nav-left`, `.nav-center`, `.nav-right`
* Logo: `.logo`, `.logo img`, `.logo-tagline`
* Search Bar:
  - Container form: `.search-bar-enhanced`
  - Category select: `.category-dropdown`
  - Input wrapper: `.search-input-wrapper`
  - Input field: `.search-input`
  - Submit button: `.search-btn`
* Cart & Actions: `.cart-btn`, `.cart-btn .badge`, `.quick-action-btn`
* Product Card:
  - Card container: `.rubbyn-product-card` (border, border-radius, background)
  - Wishlist icon button: `.rubbyn-wishlist-btn`
  - Discount badge: `.position-absolute.bg-danger`
  - Product Image link & img: `a img.rubbyn-img`
  - Store Name: `.fw-semibold` (subheading)
  - Product Title: `h3.fw-semibold`
  - Rating stars: `.bi-star-fill`
  - Price: `span.fw-bold.text-black`
  - Action buttons: `.btn-primary` (Add to cart), `.btn-outline-primary`
* Footer: `.footer`, `.footer-top`, `.footer-col`, `.footer-bottom`

--- 2. BLADE VARIABLES AVAILABLE IN `custom_html` ---
When you supply `custom_html`, it is dynamically compiled with Blade. You can write:
* `@foreach(\$categories as \$cat)` -> List categories with `{{ \$cat->name }}`, `{{ route('products.index', ['category' => \$cat->id]) }}`
* `@foreach(\$shopTodayProducts as \$p)` or `@foreach(\$flashSaleProducts as \$p)`:
  You can render products using the native partial:
  `@include('partials.product-card', ['p' => \$p])`
  Or write completely custom product cards with your own HTML!
* Other available collections:
  - `\$flashSaleProducts` (Active flash deals)
  - `\$newArrivalProducts` (Latest arrivals)
  - `\$shopTodayProducts` (Top products, 12 items)
  - `\$onlyForYouProducts` (Personalized recommendation products, 32 items)
  - `\$sliderImages` (Hero banners from admin)
  - `\$brands` (Top brand names)
  - `\$categories` (Menu categories)

--- 3. HOW TO IMPLEMENT AN AMAZON-STYLE LAYOUT ---
In `custom_html`:
1. Sub-nav strip: Dark strip (`#232f3e`) with "All Categories", "Today's Deals", "Customer Service", "Gift Cards", "Sell".
2. Amazon Feature Quad Boxes: 4-in-1 cards ("Gaming Accessories", "Shop deals in Electronics", "Refresh your space", "Top sellers in Fashion").
3. Horizontal Scrolling Carousel: Deals & flash sale carousel with yellow/orange discount badges.
4. Two-column or full layout with filter sidebar.
In `custom_css`:
- Header navy: `.main-header { background: #131921 !important; color: #fff !important; }`
- Search bar: `.search-bar-enhanced { border-radius: 4px !important; } .search-btn { background: #febd69 !important; color: #111 !important; }`
- Yellow pill button: `.btn-primary, .rubbyn-product-card .btn { background: #ffd814 !important; border-color: #fcd200 !important; color: #0f1111 !important; border-radius: 20px !important; }`
- Buy Now orange pill: `.btn-buy-now { background: #ffa41c !important; border-color: #ff8f00 !important; color: #0f1111 !important; border-radius: 20px !important; }`
- Body background: `body { background-color: #eaeded !important; }`
EOT;

        return [
            'content' => [
                [
                    'type' => 'text',
                    'text' => $doc,
                ],
            ],
            'isError' => false,
        ];
    }

    /**
     * Tool: Create and activate a new theme
     */
    protected function toolCreateAndActivateTheme(array $args): array
    {
        $name = trim($args['name'] ?? 'Claude AI Theme ' . date('M d H:i'));
        $archetype = strtolower($args['archetype'] ?? 'ecommerce');
        if (!in_array($archetype, ['ecommerce', 'business', 'blog', 'custom'])) {
            $archetype = 'ecommerce';
        }

        $baseSlug = Str::slug($name);
        $slug = $baseSlug . '-' . time();

        $colors = [
            'primary' => $args['primary_color'] ?? '#6366f1',
            'secondary' => $args['secondary_color'] ?? '#06b6d4',
            'accent' => $args['accent_color'] ?? '#f59e0b',
            'bg' => $args['bg_color'] ?? '#f8fafc',
            'surface' => $args['surface_color'] ?? '#ffffff',
            'text' => $args['text_color'] ?? '#0f172a',
            'border' => '#e2e8f0',
        ];

        $typography = [
            'heading_font' => $args['heading_font'] ?? "'Outfit', sans-serif",
            'body_font' => $args['body_font'] ?? "'Inter', sans-serif",
        ];

        $sections = $this->getDefaultSectionsForArchetype($archetype, $name);
        $shouldActivate = isset($args['activate']) ? (bool)$args['activate'] : true;

        $theme = Theme::create([
            'name' => $name,
            'slug' => $slug,
            'archetype' => $archetype,
            'description' => $args['description'] ?? "Bespoke full-stack theme synthesized by Anthropic Claude via MCP.",
            'author' => 'Claude AI (Custom Connector)',
            'version' => '1.0.0',
            'is_active' => false,
            'is_system' => false,
            'colors' => $colors,
            'typography' => $typography,
            'layout' => $args['layout'] ?? ['card_radius' => '16px'],
            'custom_css' => $args['custom_css'] ?? '',
            'custom_html' => $args['custom_html'] ?? null,
            'custom_js' => $args['custom_js'] ?? '',
            'home_sections' => $sections,
            'mcp_synced_at' => now(),
        ]);

        if ($shouldActivate) {
            $theme->activate(true);
        }

        $statusMsg = $shouldActivate ? 'and is now LIVE on your website' : 'and is saved in your Themes Gallery';
        $siteUrl = url('/');
        $previewUrl = url('/?theme_preview=' . $theme->id);
        $hasCustomHtml = !empty($args['custom_html']) ? "Yes (Full Bespoke Blade/HTML Layout)" : "No (Uses Archetype Default with Custom CSS)";

        return [
            'content' => [
                [
                    'type' => 'text',
                    'text' => "🎉 SUCCESS: Theme '{$theme->name}' was created {$statusMsg}!\n"
                        . "• Theme ID: #{$theme->id} (Independent theme entity in database)\n"
                        . "• Archetype: " . ucfirst($theme->archetype) . "\n"
                        . "• Slug: {$theme->slug}\n"
                        . "• Custom Layout/HTML: {$hasCustomHtml}\n"
                        . "• Direct Preview URL: {$previewUrl}\n"
                        . "• Website Live URL: {$siteUrl}\n"
                        . "• Saved to Admin Themes Gallery: You can customize, roll back, or delete this theme at any time from your Admin Panel (/admin/themes).",
                ],
            ],
            'isError' => false,
        ];
    }

    /**
     * Tool: Update an existing theme template
     */
    protected function toolUpdateThemeTemplate(array $args): array
    {
        $identifier = trim($args['theme_identifier'] ?? '');
        $theme = null;

        if (!empty($identifier)) {
            $theme = Theme::where('slug', $identifier)->orWhere('id', $identifier)->first();
        }

        if (!$theme) {
            $theme = Theme::getActive();
        }

        if (!$theme) {
            return [
                'content' => [['type' => 'text', 'text' => "No theme found matching '{$identifier}'."]],
                'isError' => true,
            ];
        }

        if (isset($args['name'])) {
            $theme->name = $args['name'];
        }

        if (isset($args['custom_css'])) {
            $theme->custom_css = $args['custom_css'];
        }

        if (isset($args['custom_html'])) {
            $theme->custom_html = $args['custom_html'];
        }

        if (isset($args['colors']) && is_array($args['colors'])) {
            $theme->colors = array_merge($theme->colors ?? [], $args['colors']);
        }

        if (isset($args['layout']) && is_array($args['layout'])) {
            $theme->layout = array_merge($theme->layout ?? [], $args['layout']);
        }

        $theme->mcp_synced_at = now();
        $theme->save();

        if (!empty($args['activate'])) {
            $theme->activate(true);
        }

        Cache::forget(Theme::CACHE_KEY);

        $previewUrl = url('/?theme_preview=' . $theme->id);

        return [
            'content' => [
                [
                    'type' => 'text',
                    'text' => "✅ Theme '{$theme->name}' (ID: #{$theme->id}, slug: {$theme->slug}) template has been updated and refreshed live!\n"
                        . "• Custom CSS Updated: " . (!empty($args['custom_css']) ? 'Yes' : 'No') . "\n"
                        . "• Custom HTML/Layout Updated: " . (!empty($args['custom_html']) ? 'Yes' : 'No') . "\n"
                        . "• Active Status: " . ($theme->is_active ? 'LIVE on Website' : 'Inactive (Saved in Themes Gallery)') . "\n"
                        . "• Direct Preview URL: {$previewUrl}",
                ],
            ],
            'isError' => false,
        ];
    }

    /**
     * Tool: Read theme template
     */
    protected function toolReadThemeTemplate(array $args): array
    {
        $identifier = trim($args['theme_identifier'] ?? '');
        $theme = !empty($identifier) ? Theme::where('slug', $identifier)->orWhere('id', $identifier)->first() : Theme::getActive();

        if (!$theme) {
            return [
                'content' => [['type' => 'text', 'text' => "Theme not found."]],
                'isError' => true,
            ];
        }

        return [
            'content' => [
                [
                    'type' => 'text',
                    'text' => "Theme '{$theme->name}' Details:\n"
                        . "• Slug: {$theme->slug}\n"
                        . "• Archetype: {$theme->archetype}\n"
                        . "• Is Active: " . ($theme->is_active ? 'YES' : 'NO') . "\n"
                        . "• Colors: " . json_encode($theme->colors, JSON_PRETTY_PRINT) . "\n"
                        . "• Layout: " . json_encode($theme->layout, JSON_PRETTY_PRINT) . "\n\n"
                        . "--- Custom CSS ---\n" . ($theme->custom_css ?: '(none)') . "\n\n"
                        . "--- Custom HTML/Blade Layout ---\n" . ($theme->custom_html ?: '(none, using default archetype layout)'),
                ],
            ],
            'isError' => false,
        ];
    }

    /**
     * Tool: Rollback / Pull Back to previous theme
     */
    protected function toolRollbackTheme(): array
    {
        $previousTheme = Theme::rollback();

        if ($previousTheme) {
            return [
                'content' => [
                    [
                        'type' => 'text',
                        'text' => "⏪ PULL BACK SUCCESSFUL: The website has been rolled back to previous theme '{$previousTheme->name}' ({$previousTheme->archetype})! It is now active and live on your site.",
                    ],
                ],
                'isError' => false,
            ];
        }

        return [
            'content' => [
                [
                    'type' => 'text',
                    'text' => "No previous theme or modification found in rollback history to pull back to.",
                ],
            ],
            'isError' => true,
        ];
    }

    /**
     * Tool: List installed themes
     */
    protected function toolListInstalledThemes(): array
    {
        $themes = Theme::orderBy('is_active', 'desc')->get();
        $summary = "Installed Themes (" . $themes->count() . "):\n";

        foreach ($themes as $t) {
            $activeTag = $t->is_active ? '[ACTIVE LIVE]' : '[INACTIVE]';
            $systemTag = $t->is_system ? '(System)' : '(Custom/Deletable)';
            $hasHtml = !empty($t->custom_html) ? ' [Bespoke Blade Layout]' : '';
            $previewUrl = url('/?theme_preview=' . $t->id);
            $summary .= "- {$activeTag} ID: #{$t->id} | {$t->name} (slug: {$t->slug}, archetype: {$t->archetype}) {$systemTag}{$hasHtml}\n  Preview URL: {$previewUrl}\n";
        }

        return [
            'content' => [
                [
                    'type' => 'text',
                    'text' => $summary,
                ],
            ],
            'isError' => false,
        ];
    }

    /**
     * Tool: Get active theme details
     */
    protected function toolGetActiveTheme(): array
    {
        $active = Theme::getActive();
        if (!$active) {
            return [
                'content' => [['type' => 'text', 'text' => 'No active theme found.']],
                'isError' => true,
            ];
        }

        $info = [
            'id' => $active->id,
            'name' => $active->name,
            'slug' => $active->slug,
            'archetype' => $active->archetype,
            'author' => $active->author,
            'colors' => $active->colors,
            'typography' => $active->typography,
            'is_system' => $active->is_system,
            'has_custom_html' => !empty($active->custom_html),
        ];

        return [
            'content' => [
                [
                    'type' => 'text',
                    'text' => "Current Active Theme:\n" . json_encode($info, JSON_PRETTY_PRINT),
                ],
            ],
            'isError' => false,
        ];
    }

    /**
     * Tool: Delete a custom theme
     */
    protected function toolDeleteTheme(array $args): array
    {
        $identifier = trim($args['theme_identifier'] ?? '');
        if (empty($identifier)) {
            return [
                'content' => [['type' => 'text', 'text' => 'theme_identifier is required.']],
                'isError' => true,
            ];
        }

        $theme = Theme::where('id', $identifier)->orWhere('slug', $identifier)->first();
        if (!$theme) {
            return [
                'content' => [['type' => 'text', 'text' => "Theme '{$identifier}' not found."]],
                'isError' => true,
            ];
        }

        if ($theme->is_system) {
            return [
                'content' => [['type' => 'text', 'text' => "System theme '{$theme->name}' cannot be deleted."]],
                'isError' => true,
            ];
        }

        if ($theme->is_active) {
            $default = Theme::where('slug', 'default-store')->first();
            if ($default) {
                $default->activate(false);
            }
        }

        $name = $theme->name;
        $theme->delete();
        Cache::forget(Theme::CACHE_KEY);

        return [
            'content' => [
                [
                    'type' => 'text',
                    'text' => "Theme '{$name}' was successfully deleted from the website gallery.",
                ],
            ],
            'isError' => false,
        ];
    }

    /**
     * Get baseline sections for archetype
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

        return [
            ['type' => 'ecommerce_hero', 'title' => 'Main Banner Slider', 'active' => true],
            ['type' => 'ecommerce_flash_sales', 'title' => 'Flash Sales Countdown', 'active' => true],
            ['type' => 'ecommerce_categories', 'title' => 'Shop by Category', 'active' => true],
            ['type' => 'ecommerce_featured_products', 'title' => 'Featured Products', 'active' => true],
            ['type' => 'ecommerce_vendors', 'title' => 'Top Verified Sellers', 'active' => true],
        ];
    }

    /**
     * Tool: List all modular CMS features
     */
    protected function toolListFeatures(): array
    {
        $statusesFile = base_path('modules_statuses.json');
        $statuses = file_exists($statusesFile) ? json_decode(file_get_contents($statusesFile), true) : [];

        $descriptions = [
            'Ecommerce' => 'Master E-Commerce Engine. Powers products, cart, checkout, orders, multi-vendor, coupons, flash sales, and delivery. When disabled, all store features turn off into a non-commerce CMS.',
            'EcommerceCore' => 'Powers shopping cart, checkout, and online order purchasing. When disabled, the site runs in Catalog Showcase Mode.',
            'MultiVendor' => 'Amazon/Daraz multi-vendor marketplace with seller onboarding, vendor shops, commissions, and seller dashboards.',
            'Subscription' => 'Vendor subscription membership plans and monthly billing tiers.',
            'Affiliate' => 'Affiliate marketing partner network with custom referral links and commissions.',
            'FlashSales' => 'Limited-time flash sale campaigns, countdown timers, and special deal banners.',
            'CouponSystem' => 'Discount vouchers, promo codes, percentage/fixed discounts, and minimum spend rules.',
            'WishlistSystem' => 'Customer wishlist and save-for-later favorites list.',
            'ProductCompare' => 'Side-by-side product feature and spec comparison drawer.',
            'ProductReviews' => 'Verified customer star ratings, review moderation, and photo attachments.',
            'ShippingMatrix' => 'Courier integration hub (Steadfast, Pathao, RedX) and delivery zones.',
            'OrderTracking' => 'Live order tracking portal with interactive shipment milestones.',
            'LiveChat' => 'Customer-to-store live chat support messaging.',
            'SupportTickets' => 'Helpdesk customer ticket management system.',
            'SeoEngine' => 'Meta tags, OpenGraph social previews, canonical URLs, and 301/302 redirects.',
            'ProductVariants' => 'Product color, size, and SKU variation matrix.',
            'CustomerWallet' => 'Digital customer wallet for deposits, cashback, and instant refunds.',
            'AnnouncementBar' => 'Top site-wide notification and announcement banner.',
            'AiShopDesigner' => 'Visual drag-and-drop homepage builder and AI design tools.',
            'UserAuth' => 'Customer account authentication, public user registration, and sign-in portal. When disabled, customer registration and login are closed.',
        ];

        $text = "=== CMS MODULAR FEATURES & STATUSES ===\n";
        foreach ($statuses as $name => $isEnabled) {
            $statusTag = $isEnabled ? '[ACTIVE]' : '[INACTIVE]';
            $desc = $descriptions[$name] ?? 'Platform capability module';
            $text .= "- {$statusTag} {$name}: {$desc}\n";
        }

        $text .= "\nYou can use the 'toggle_feature' tool to enable or disable any of these features at any time.";

        return [
            'content' => [['type' => 'text', 'text' => $text]],
            'isError' => false,
        ];
    }

    /**
     * Tool: Toggle a modular feature on/off
     */
    protected function toolToggleFeature(array $args): array
    {
        $feature = trim($args['feature_name'] ?? '');
        $action = strtolower($args['action'] ?? 'toggle');

        $aliasMap = [
            'ecommerce' => 'Ecommerce',
            'Ecommerce' => 'Ecommerce',
            'EcommerceCore' => 'Ecommerce',
            'ecommercecore' => 'Ecommerce',
            'cart' => 'Ecommerce',
            'checkout' => 'Ecommerce',
            'vendor' => 'MultiVendor',
            'vendors' => 'MultiVendor',
            'multivendor' => 'MultiVendor',
            'coupons' => 'CouponSystem',
            'reviews' => 'ProductReviews',
            'deals' => 'FlashSales',
            'flash_sales' => 'FlashSales',
            'shipping' => 'ShippingMatrix',
            'delivery' => 'ShippingMatrix',
            'chat' => 'LiveChat',
            'tickets' => 'SupportTickets',
            'wishlist' => 'WishlistSystem',
            'compare' => 'ProductCompare',
            'auth' => 'UserAuth',
            'userauth' => 'UserAuth',
            'user_auth' => 'UserAuth',
            'login' => 'UserAuth',
            'register' => 'UserAuth',
            'registration' => 'UserAuth',
        ];

        $lookup = $aliasMap[$feature] ?? $feature;

        $statusesFile = base_path('modules_statuses.json');
        if (!file_exists($statusesFile)) {
            return [
                'content' => [['type' => 'text', 'text' => 'modules_statuses.json not found.']],
                'isError' => true,
            ];
        }

        $statuses = json_decode(file_get_contents($statusesFile), true) ?? [];
        if (!array_key_exists($lookup, $statuses) && !array_key_exists('Ecommerce', $statuses)) {
            return [
                'content' => [['type' => 'text', 'text' => "Feature '{$feature}' was not found. Use 'list_features' to view all available modules."]],
                'isError' => true,
            ];
        }

        $current = (bool)($statuses[$lookup] ?? $statuses['Ecommerce'] ?? true);
        $new = ($action === 'enable') ? true : (($action === 'disable') ? false : !$current);

        $statuses[$lookup] = $new;
        if ($lookup === 'Ecommerce' || $lookup === 'EcommerceCore') {
            $statuses['Ecommerce'] = $new;
            $statuses['EcommerceCore'] = $new;
        }
        file_put_contents($statusesFile, json_encode($statuses, JSON_PRETTY_PRINT));

        // Also sync Nwidart Module if exists
        try {
            $mod = \Nwidart\Modules\Facades\Module::find($lookup) ?? \Nwidart\Modules\Facades\Module::find('Ecommerce');
            if ($mod) {
                $new ? $mod->enable() : $mod->disable();
            }
        } catch (\Throwable $e) {}

        \Illuminate\Support\Facades\Artisan::call('optimize:clear');

        $statusWord = $new ? 'ACTIVATED' : 'DEACTIVATED';
        $extraNotice = '';
        if (($lookup === 'Ecommerce' || $lookup === 'EcommerceCore') && !$new) {
            $exportUrl = url('/admin/products/export');
            $extraNotice = "\n• Master E-Commerce Deactivated: All store features (Products, Categories, Orders, Multi-Vendor, Coupons, FlashSales, ShippingMatrix, Cart, Checkout) are now suspended.\n• Product Data Safe: You can export a full 1-click products CSV backup anytime at: {$exportUrl}\n• Site Mode: Switched to Non-Commerce Content CMS Mode.";
        }

        return [
            'content' => [
                [
                    'type' => 'text',
                    'text' => "✅ Feature '{$lookup}' has been {$statusWord} successfully!\n"
                        . "• Current Status: " . ($new ? 'Active (Live)' : 'Inactive (Disabled)') . "\n"
                        . "• The website frontend and admin menus have been updated immediately."
                        . $extraNotice,
                ],
            ],
            'isError' => false,
        ];
    }
}
