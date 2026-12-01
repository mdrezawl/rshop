<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Theme extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'archetype',
        'description',
        'author',
        'version',
        'preview_image',
        'is_active',
        'is_system',
        'colors',
        'typography',
        'layout',
        'custom_css',
        'custom_html',
        'custom_js',
        'home_sections',
        'prompt_history',
        'mcp_synced_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_system' => 'boolean',
        'colors' => 'array',
        'typography' => 'array',
        'layout' => 'array',
        'home_sections' => 'array',
        'prompt_history' => 'array',
        'mcp_synced_at' => 'datetime',
    ];

    /**
     * Cache key for active theme
     */
    const CACHE_KEY = 'rshop_active_theme';
    const PREVIOUS_KEY = 'rshop_previous_theme_id';
    const HISTORY_STACK_KEY = 'rshop_theme_history_stack';

    /**
     * Get currently active theme with caching (supports ?theme_preview=ID for instant live previews)
     */
    public static function getActive(): ?self
    {
        try {
            if (function_exists('request') && request() && request()->has('theme_preview')) {
                $previewId = request('theme_preview');
                $previewTheme = self::where('id', $previewId)->orWhere('slug', $previewId)->first();
                if ($previewTheme) {
                    return $previewTheme;
                }
            }
        } catch (\Throwable $e) {
            // Ignore preview error in background/cli
        }

        return Cache::remember(self::CACHE_KEY, 3600, function () {
            $theme = self::where('is_active', true)->first();
            if (!$theme) {
                $theme = self::where('slug', 'default-store')->first() ?: self::first();
            }
            return $theme;
        });
    }

    /**
     * Get the previous active theme before the latest activation
     */
    public static function getPreviousTheme(): ?self
    {
        $currentActive = self::where('is_active', true)->first();
        $currentActiveId = $currentActive ? $currentActive->id : 0;

        $previousId = Cache::get(self::PREVIOUS_KEY);
        if ($previousId && $previousId != $currentActiveId) {
            $prev = self::find($previousId);
            if ($prev) {
                return $prev;
            }
        }

        $history = Cache::get(self::HISTORY_STACK_KEY, []);
        for ($i = count($history) - 1; $i >= 0; $i--) {
            $histId = $history[$i];
            if ($histId != $currentActiveId) {
                $prev = self::find($histId);
                if ($prev) {
                    return $prev;
                }
            }
        }

        // Fallback: If current is not default-store, default-store is a safe rollback target
        if ($currentActive && $currentActive->slug !== 'default-store') {
            return self::where('slug', 'default-store')->first();
        }

        return null;
    }

    /**
     * Rollback / Pull Back to the previous theme
     */
    public static function rollback(): ?self
    {
        $targetTheme = self::getPreviousTheme();
        if (!$targetTheme) {
            return null;
        }

        $currentActive = self::where('is_active', true)->first();

        // Swap previous ID
        if ($currentActive) {
            Cache::put(self::PREVIOUS_KEY, $currentActive->id, 86400 * 30);
        }

        // Update history stack
        $history = Cache::get(self::HISTORY_STACK_KEY, []);
        if (!empty($history)) {
            array_pop($history);
            Cache::put(self::HISTORY_STACK_KEY, $history, 86400 * 30);
        }

        // Activate the target theme without pushing duplicate history
        self::where('id', '!=', $targetTheme->id)->update(['is_active' => false]);
        $targetTheme->is_active = true;
        $targetTheme->save();
        Cache::forget(self::CACHE_KEY);

        return $targetTheme;
    }

    /**
     * Activate this theme and deactivate all others
     */
    public function activate(bool $trackHistory = true): bool
    {
        $currentActive = self::where('is_active', true)->first();
        if ($trackHistory && $currentActive && $currentActive->id !== $this->id) {
            Cache::put(self::PREVIOUS_KEY, $currentActive->id, 86400 * 30);
            $history = Cache::get(self::HISTORY_STACK_KEY, []);
            $history[] = $currentActive->id;
            if (count($history) > 30) {
                $history = array_slice($history, -30);
            }
            Cache::put(self::HISTORY_STACK_KEY, $history, 86400 * 30);
        }

        self::where('id', '!=', $this->id)->update(['is_active' => false]);
        $this->is_active = true;
        $saved = $this->save();
        Cache::forget(self::CACHE_KEY);
        return $saved;
    }

    /**
     * Compile CSS variables and custom rules
     */
    public function getCompiledCssAttribute(): string
    {
        $colors = $this->colors ?? [];
        $typography = $this->typography ?? [];

        $primary = $colors['primary'] ?? '#4f46e5';
        $secondary = $colors['secondary'] ?? '#06b6d4';
        $accent = $colors['accent'] ?? '#f59e0b';
        $bg = $colors['bg'] ?? '#f8fafc';
        $surface = $colors['surface'] ?? '#ffffff';
        $text = $colors['text'] ?? '#0f172a';
        $border = $colors['border'] ?? '#e2e8f0';

        $headingFont = $typography['heading_font'] ?? "'Outfit', sans-serif";
        $bodyFont = $typography['body_font'] ?? "'Inter', sans-serif";

        $css = "
        :root {
            --rshop-primary: {$primary};
            --rshop-secondary: {$secondary};
            --rshop-accent: {$accent};
            --rshop-bg: {$bg};
            --rshop-surface: {$surface};
            --rshop-text: {$text};
            --rshop-border: {$border};
            --rshop-font-heading: {$headingFont};
            --rshop-font-body: {$bodyFont};
        }
        ";

        if (!empty($this->custom_css)) {
            $bridgedCss = $this->bridgeGenericSelectors($this->custom_css);
            $css .= "\n" . $bridgedCss;
        }

        return $css;
    }

    /**
     * Bridge generic e-commerce / web selectors to Rshop proprietary DOM classes
     * Allows AI models (Claude, ChatGPT) writing standard CSS to automatically bind to site elements
     */
    public function bridgeGenericSelectors(string $css): string
    {
        $bridges = [
            '/(?<![\w-])\.product-card(?![\w-])/' => ':is(.product-card, .rubbyn-product-card)',
            '/(?<![\w-])\.site-header(?![\w-])/' => ':is(.site-header, .main-header)',
            '/(?<![\w-])\.search-bar(?!\s*(?:input|button))(?![\w-])/' => ':is(.search-bar, .search-bar-enhanced)',
            '/(?<![\w-])\.search-form(?!\s*(?:input|button))(?![\w-])/' => ':is(.search-form, .search-bar-enhanced)',
            '/(?<![\w-])\.search-bar\s+input(?![\w-])/' => ':is(.search-bar input, .search-bar-enhanced .search-input, .search-input)',
            '/(?<![\w-])\.search-bar\s+button(?![\w-])/' => ':is(.search-bar button, .search-bar-enhanced .search-btn, .search-btn)',
            '/(?<![\w-])\.product-title(?![\w-])/' => ':is(.product-title, .rubbyn-product-card h3.fw-semibold, .rubbyn-product-card .product-title)',
            '/(?<![\w-])\.add-to-cart(?![\w-])/' => ':is(.add-to-cart, .rubbyn-product-card .btn-primary, .rubbyn-product-card .btn)',
            '/(?<![\w-])\.buy-now(?![\w-])/' => ':is(.buy-now, .btn-buy-now, .rubbyn-product-card .btn-outline-primary)',
            '/(?<![\w-])\.sub-nav(?![\w-])/' => ':is(.sub-nav, .nav-category-strip, .header-categories)',
            '/(?<![\w-])\.category-nav(?![\w-])/' => ':is(.category-nav, .nav-category-strip, .header-categories)',
            '/(?<![\w-])\.site-footer(?![\w-])/' => ':is(.site-footer, .main-footer, footer)',
        ];

        return preg_replace(array_keys($bridges), array_values($bridges), $css);
    }

    /**
     * Render dynamic custom HTML or Blade template
     */
    public function renderCustomHtml(array $data = []): string
    {
        if (empty($this->custom_html)) {
            return '';
        }

        try {
            return \Illuminate\Support\Facades\Blade::render($this->custom_html, $data);
        } catch (\Throwable $e) {
            return $this->custom_html;
        }
    }

    /**
     * Default themes for seeding and presets
     */
    public static function getDefaultThemesData(): array
    {
        return [
            [
                'name' => 'Default Rshop Marketplace',
                'slug' => 'default-store',
                'archetype' => 'ecommerce',
                'description' => 'Original high-converting multi-vendor marketplace with hero banners, flash sales, product grids, and seller stores.',
                'author' => 'Rshop Core',
                'version' => '1.0.0',
                'is_active' => true,
                'is_system' => true,
                'colors' => [
                    'primary' => '#1a56db',
                    'secondary' => '#0e9f6e',
                    'accent' => '#f59e0b',
                    'bg' => '#f8fafc',
                    'surface' => '#ffffff',
                    'text' => '#1f2937',
                    'border' => '#e5e7eb',
                ],
                'typography' => [
                    'heading_font' => "'Outfit', sans-serif",
                    'body_font' => "'Inter', sans-serif",
                ],
                'layout' => [
                    'navbar_style' => 'ecommerce_full',
                    'hero_style' => 'slider',
                    'card_radius' => '12px',
                ],
                'custom_css' => '',
                'home_sections' => [
                    ['type' => 'ecommerce_hero', 'title' => 'Main Banner Slider', 'active' => true],
                    ['type' => 'ecommerce_flash_sales', 'title' => 'Flash Sales Countdown', 'active' => true],
                    ['type' => 'ecommerce_categories', 'title' => 'Shop by Category', 'active' => true],
                    ['type' => 'ecommerce_featured_products', 'title' => 'Featured Products', 'active' => true],
                    ['type' => 'ecommerce_vendors', 'title' => 'Top Verified Sellers', 'active' => true],
                ],
            ],
            [
                'name' => 'Apex Modern Business & Agency',
                'slug' => 'apex-business',
                'archetype' => 'business',
                'description' => 'Sleek corporate & digital agency theme with high-impact hero, interactive services showcase, team, portfolio, and lead quote inquiry.',
                'author' => 'Rshop AI Studio',
                'version' => '1.0.0',
                'is_active' => false,
                'is_system' => true,
                'colors' => [
                    'primary' => '#0f172a',
                    'secondary' => '#6366f1',
                    'accent' => '#06b6d4',
                    'bg' => '#ffffff',
                    'surface' => '#f8fafc',
                    'text' => '#0f172a',
                    'border' => '#e2e8f0',
                ],
                'typography' => [
                    'heading_font' => "'Outfit', sans-serif",
                    'body_font' => "'Inter', sans-serif",
                ],
                'layout' => [
                    'navbar_style' => 'corporate_clean',
                    'hero_style' => 'split_agency',
                    'card_radius' => '16px',
                ],
                'custom_css' => '
                .business-hero { background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%); color: #ffffff; }
                .service-card { transition: all 0.3s ease; border-radius: 16px; }
                .service-card:hover { transform: translateY(-6px); box-shadow: 0 20px 30px rgba(99, 102, 241, 0.12); }
                ',
                'home_sections' => [
                    ['type' => 'business_hero', 'title' => 'Agency Value Proposition & CTA', 'active' => true],
                    ['type' => 'business_services', 'title' => 'Core Capabilities & Services', 'active' => true],
                    ['type' => 'business_about', 'title' => 'Company Mission & Numbers', 'active' => true],
                    ['type' => 'business_portfolio', 'title' => 'Recent Projects & Case Studies', 'active' => true],
                    ['type' => 'business_testimonials', 'title' => 'Client Success Stories', 'active' => true],
                    ['type' => 'business_inquiry', 'title' => 'Request Free Consultation', 'active' => true],
                ],
            ],
            [
                'name' => 'Nordic Editorial Blog & Magazine',
                'slug' => 'nordic-blog',
                'archetype' => 'blog',
                'description' => 'Clean, editorial-grade publishing theme for news, thought leadership, guides, and magazines with reading time and author highlights.',
                'author' => 'Rshop AI Studio',
                'version' => '1.0.0',
                'is_active' => false,
                'is_system' => true,
                'colors' => [
                    'primary' => '#111827',
                    'secondary' => '#4b5563',
                    'accent' => '#ef4444',
                    'bg' => '#fafafa',
                    'surface' => '#ffffff',
                    'text' => '#1f2937',
                    'border' => '#e5e7eb',
                ],
                'typography' => [
                    'heading_font' => "'Georgia', serif",
                    'body_font' => "'Inter', sans-serif",
                ],
                'layout' => [
                    'navbar_style' => 'editorial_minimal',
                    'hero_style' => 'magazine_grid',
                    'card_radius' => '8px',
                ],
                'custom_css' => '
                .article-headline { font-family: "Georgia", serif; letter-spacing: -0.5px; }
                .blog-card { border-bottom: 1px solid #e5e7eb; padding-bottom: 1.5rem; }
                ',
                'home_sections' => [
                    ['type' => 'blog_featured_hero', 'title' => 'Today\'s Lead Story', 'active' => true],
                    ['type' => 'blog_trending_grid', 'title' => 'Trending & Must-Read Articles', 'active' => true],
                    ['type' => 'blog_categories_feed', 'title' => 'Topic Feeds & Deep Dives', 'active' => true],
                    ['type' => 'blog_newsletter', 'title' => 'Weekly Digest Subscription', 'active' => true],
                ],
            ],
            [
                'name' => 'Luxe Real Estate & Living',
                'slug' => 'luxe-real-estate',
                'archetype' => 'custom',
                'description' => 'Inspired by the UltimaPress demo: luxury property listings with price filters, amenities preview, dynamic mortgage calculator, and booking inquiry.',
                'author' => 'Rshop AI Studio (UltimaPress Blueprint)',
                'version' => '1.0.0',
                'is_active' => false,
                'is_system' => true,
                'colors' => [
                    'primary' => '#0c4a6e',
                    'secondary' => '#0284c7',
                    'accent' => '#d97706',
                    'bg' => '#f0f9ff',
                    'surface' => '#ffffff',
                    'text' => '#0f172a',
                    'border' => '#bae6fd',
                ],
                'typography' => [
                    'heading_font' => "'Outfit', sans-serif",
                    'body_font' => "'Inter', sans-serif",
                ],
                'layout' => [
                    'navbar_style' => 'luxury_translucent',
                    'hero_style' => 'search_filter_hero',
                    'card_radius' => '18px',
                ],
                'custom_css' => '
                .realestate-hero { background: linear-gradient(rgba(12, 74, 110, 0.8), rgba(12, 74, 110, 0.9)), url("https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80"); background-size: cover; color: #fff; }
                .property-badge { background: rgba(2, 132, 199, 0.15); color: #0284c7; font-weight: 600; padding: 4px 10px; border-radius: 20px; }
                .mortgage-widget { background: #ffffff; border: 2px solid #bae6fd; border-radius: 16px; padding: 24px; box-shadow: 0 10px 25px rgba(2, 132, 199, 0.1); }
                ',
                'home_sections' => [
                    ['type' => 'realestate_hero_search', 'title' => 'Find Your Dream Property', 'active' => true],
                    ['type' => 'realestate_listings_grid', 'title' => 'Exclusive Featured Properties', 'active' => true],
                    ['type' => 'realestate_mortgage_calculator', 'title' => 'Smart Mortgage & Repayment Calculator', 'active' => true],
                    ['type' => 'realestate_agents', 'title' => 'Meet Our Top Agents', 'active' => true],
                    ['type' => 'realestate_inquiry_card', 'title' => 'Schedule a Private Property Tour', 'active' => true],
                ],
            ],
        ];
    }
}
