<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Nwidart\Modules\Facades\Module;
use ZipArchive;

class PluginController extends Controller
{
    /**
     * Built-in metadata definitions for all platform feature modules
     */
    protected array $modulePresets = [
        'Ecommerce' => [
            'title' => 'E-Commerce (Master Commerce & Store Engine)',
            'description' => 'Master e-commerce platform engine. Governs Products, Categories, Orders, Cart, Checkout, Multi-Vendor, Coupons, Delivery, and all shopping features. Deactivating this plugin turns off all e-commerce capabilities into a non-commerce CMS.',
            'category' => 'Core Commerce Engine',
            'icon' => 'fas fa-shopping-cart',
            'version' => '2.5.0',
            'author' => 'Rshop Core Team',
            'author_url' => 'https://rshop.com',
            'settings_route' => 'admin.orders.index',
            'is_core' => true,
        ],
        'EcommerceCore' => [
            'title' => 'E-Commerce Core (Cart, Checkout & Online Orders)',
            'description' => 'Powers online cart, direct checkout, payment gateways, add to cart buttons, and customer order processing. When deactivated, the storefront transforms into Catalog / Showcase Mode.',
            'category' => 'Core Commerce Engine',
            'icon' => 'fas fa-shopping-cart',
            'version' => '2.0.0',
            'author' => 'Rshop Core Team',
            'author_url' => 'https://rshop.com',
            'settings_route' => 'admin.orders.index',
            'is_core' => true,
        ],
        'MultiVendor' => [
            'title' => 'Multi-Vendor Marketplace (Seller System)',
            'description' => 'Turn your store into an Amazon/Daraz multi-vendor marketplace with vendor onboarding, store profiles, commissions, payouts, and seller portal.',
            'category' => 'Marketplace & Vendors',
            'icon' => 'fas fa-store',
            'version' => '1.2.0',
            'author' => 'Rshop Core Team',
            'author_url' => 'https://rshop.com',
            'settings_route' => 'admin.sellers.index',
            'is_core' => false,
        ],
        'Subscription' => [
            'title' => 'Seller Subscription & Membership Packages',
            'description' => 'Monetize vendor memberships with recurring subscription tiers, product upload limits, commission discounts, and custom pricing plans.',
            'category' => 'Monetization & Plans',
            'icon' => 'fas fa-crown',
            'version' => '1.1.0',
            'author' => 'Rshop Monetization',
            'author_url' => 'https://rshop.com',
            'settings_route' => 'admin.subscription-plans.index',
            'is_core' => false,
        ],
        'Affiliate' => [
            'title' => 'Affiliate & Referral Partner Network',
            'description' => 'Empower promoters with custom referral links, tier-based commission tracking, conversion logs, and payout approval systems.',
            'category' => 'Marketing & Growth',
            'icon' => 'fas fa-handshake',
            'version' => '1.0.0',
            'author' => 'Rshop Marketing',
            'author_url' => 'https://rshop.com',
            'settings_route' => 'admin.affiliates.index',
            'is_core' => false,
        ],
        'LiveChat' => [
            'title' => 'Real-Time Customer Live Chat',
            'description' => 'Live customer-to-admin support messaging interface with instantaneous notifications and ticket escalations.',
            'category' => 'Customer Support',
            'icon' => 'fas fa-comments',
            'version' => '1.1.0',
            'author' => 'Rshop Support',
            'author_url' => 'https://rshop.com',
            'settings_route' => 'admin.chat.index',
            'is_core' => false,
        ],
        'CouponSystem' => [
            'title' => 'Coupons, Promo Codes & Discounts',
            'description' => 'Create fixed or percentage discount promo codes, usage limits, minimum order spend, and vendor-specific voucher campaigns.',
            'category' => 'Promotions & Discounts',
            'icon' => 'fas fa-ticket-alt',
            'version' => '1.0.0',
            'author' => 'Rshop Promotions',
            'author_url' => 'https://rshop.com',
            'settings_route' => 'admin.coupons.index',
            'is_core' => false,
        ],
        'OrderTracking' => [
            'title' => 'Live Order Tracker & Timeline',
            'description' => 'Real-time order tracking portal with interactive shipment milestones, carrier details, and customer progress status.',
            'category' => 'Shipping & Logistics',
            'icon' => 'fas fa-truck-moving',
            'version' => '1.0.0',
            'author' => 'Rshop Logistics',
            'author_url' => 'https://rshop.com',
            'settings_route' => 'track-order',
            'is_core' => false,
        ],
        'AiShopDesigner' => [
            'title' => 'AI Dynamic Storefront & Page Builder',
            'description' => 'Visual drag-and-drop homepage layout builder, dynamic banner sliders, promotional grid blocks, and AI-assisted theme customizer.',
            'category' => 'Design & Appearance',
            'icon' => 'fas fa-magic',
            'version' => '1.2.0',
            'author' => 'Rshop AI Labs',
            'author_url' => 'https://rshop.com',
            'settings_route' => 'admin.home-page.index',
            'is_core' => false,
        ],
        'ProductReviews' => [
            'title' => 'Customer Product Reviews & Star Ratings',
            'description' => 'Verified purchaser review system with 1-5 star ratings, photo attachments, customer testimonials, and admin moderation.',
            'category' => 'Social Proof & Feedback',
            'icon' => 'fas fa-star',
            'version' => '1.0.0',
            'author' => 'Rshop Feedback',
            'author_url' => 'https://rshop.com',
            'settings_route' => 'admin.reviews.index',
            'is_core' => false,
        ],
        'WishlistSystem' => [
            'title' => 'Customer Wishlist & Saved Products',
            'description' => 'Allows shoppers to save favorite products to a personalized wishlist, get price-drop alerts, and easily move items to cart.',
            'category' => 'Customer Experience',
            'icon' => 'fas fa-heart',
            'version' => '1.0.0',
            'author' => 'Rshop Core Team',
            'author_url' => 'https://rshop.com',
            'settings_route' => null,
            'is_core' => false,
        ],
        'ProductCompare' => [
            'title' => 'Product Comparison Matrix & Side-by-Side Specs',
            'description' => 'Enables shoppers to compare product features, technical specs, prices, and ratings side-by-side with comparison drawer and dedicated compare page.',
            'category' => 'Customer Experience',
            'icon' => 'fas fa-balance-scale',
            'version' => '1.0.0',
            'author' => 'Rshop Catalog',
            'author_url' => 'https://rshop.com',
            'settings_route' => 'compare.index',
            'is_core' => false,
        ],
        'FlashSales' => [
            'title' => 'Flash Deals, Today\'s Deals & Countdown Campaigns',
            'description' => 'Create urgency and boost conversion with limited-time flash sales, today\'s deals quick action in header, countdown timers, and dedicated deal pages.',
            'category' => 'Promotions & Discounts',
            'icon' => 'fas fa-bolt',
            'version' => '1.0.0',
            'author' => 'Rshop Promotions',
            'author_url' => 'https://rshop.com',
            'settings_route' => 'admin.flash-sales.index',
            'is_core' => false,
        ],
        'ShippingMatrix' => [
            'title' => 'Delivery Companies & Courier API Hub',
            'description' => 'Automated courier integrations (Steadfast, Pathao, RedX, Paperfly, Custom API), automatic order dispatching on checkout/confirmation, and real-time webhook status synchronization.',
            'category' => 'Shipping & Logistics',
            'icon' => 'fas fa-truck-moving',
            'version' => '1.2.0',
            'author' => 'Rshop Logistics',
            'author_url' => 'https://rshop.com',
            'settings_route' => 'admin.delivery-options.index',
            'is_core' => false,
        ],
        'SupportTickets' => [
            'title' => 'Helpdesk & Support Ticket Desk',
            'description' => 'Full ticketing customer service desk with department assignment, priority levels (Low/Medium/Urgent), and threaded replies.',
            'category' => 'Customer Support',
            'icon' => 'fas fa-headset',
            'version' => '1.0.0',
            'author' => 'Rshop Support',
            'author_url' => 'https://rshop.com',
            'settings_route' => 'admin.support-tickets.index',
            'is_core' => false,
        ],
        'SeoEngine' => [
            'title' => 'Advanced SEO & Meta OpenGraph Manager',
            'description' => 'Search engine optimization suite for custom meta titles, keywords, canonical URLs, Twitter cards, and 301/302 redirects.',
            'category' => 'SEO & Optimization',
            'icon' => 'fas fa-search-location',
            'version' => '1.0.0',
            'author' => 'Rshop Marketing',
            'author_url' => 'https://rshop.com',
            'settings_route' => 'admin.seo.index',
            'is_core' => false,
        ],
        'CustomerWallet' => [
            'title' => 'Digital Customer Wallet & Cashback',
            'description' => 'In-app customer wallet allowing deposits, instant checkouts, refund balances, and promotional cashback rewards.',
            'category' => 'Payment & Wallet',
            'icon' => 'fas fa-wallet',
            'version' => '1.0.0',
            'author' => 'Rshop Finance',
            'author_url' => 'https://rshop.com',
            'settings_route' => null,
            'is_core' => false,
        ],
        'ProductVariants' => [
            'title' => 'Product Attributes & SKU Variant Matrix',
            'description' => 'Manage multi-attribute products with colors, sizes, materials, custom pricing, stock per SKU, and swatch pickers.',
            'category' => 'Catalog & Inventory',
            'icon' => 'fas fa-layer-group',
            'version' => '1.0.0',
            'author' => 'Rshop Catalog',
            'author_url' => 'https://rshop.com',
            'settings_route' => 'admin.products.index',
            'is_core' => false,
        ],
        'AnnouncementBar' => [
            'title' => 'Store Top Announcement & Notification Bar',
            'description' => 'Display responsive site-wide promotional banners at the top of the store with call-to-action buttons, timers, and custom colors.',
            'category' => 'Marketing & Sales',
            'icon' => 'fas fa-bullhorn',
            'version' => '1.0.0',
            'author' => 'Rshop Marketing',
            'author_url' => 'https://rshop.com',
            'settings_route' => 'admin.settings.header',
            'is_core' => false,
        ],
        'UserAuth' => [
            'title' => 'User Authentication & Customer Accounts (Login & Register)',
            'description' => 'Powers public customer registration, user sign-in, password recovery, customer account dashboard, and saved addresses. When deactivated, public registration and sign in are closed.',
            'category' => 'User Management & Security',
            'icon' => 'fas fa-user-lock',
            'version' => '1.5.0',
            'author' => 'Rshop Security Team',
            'author_url' => 'https://rshop.com',
            'settings_route' => 'admin.users.index',
            'is_core' => false,
        ],
    ];

    /**
     * Permanent local plugin repository directory (Add Plugin library - never deleted on uninstall)
     */
    protected function getRepositoryPath(): string
    {
        $path = storage_path('app/plugin_repository');
        File::ensureDirectoryExists($path);
        return $path;
    }

    /**
     * Archive a module directory into the permanent Add Plugin repository
     */
    protected function archiveToRepository(string $moduleName, ?string $sourcePath = null): void
    {
        $source = $sourcePath ?? base_path("Modules/{$moduleName}");
        if (!File::exists($source)) {
            return;
        }

        $repoDir = $this->getRepositoryPath() . '/' . $moduleName;
        if (!File::exists($repoDir)) {
            File::copyDirectory($source, $repoDir);
        } elseif ($sourcePath !== null) {
            // Custom ZIP upload update: refresh repository copy
            File::deleteDirectory($repoDir);
            File::copyDirectory($source, $repoDir);
        }
    }

    /**
     * Build unified metadata array for a plugin name from presets, installed dir, or repository dir
     */
    protected function buildPluginMetadata(string $name, ?\Nwidart\Modules\Module $mod = null, ?string $repoDir = null): array
    {
        $preset = $this->modulePresets[$name] ?? [];
        $dirPath = $mod ? $mod->getPath() : $repoDir;

        $jsonMeta = [];
        if ($dirPath && File::exists($dirPath . '/module.json')) {
            try {
                $jsonMeta = json_decode(File::get($dirPath . '/module.json'), true) ?? [];
            } catch (\Exception $e) {
                $jsonMeta = [];
            }
        }

        $title = $preset['title'] ?? ($jsonMeta['title'] ?? $jsonMeta['display_name'] ?? $name);
        $description = $preset['description'] ?? ($jsonMeta['description'] ?? 'Modular system plugin for extended platform capabilities.');
        $category = $preset['category'] ?? ($jsonMeta['category'] ?? 'General Addon');
        $icon = $preset['icon'] ?? ($jsonMeta['icon'] ?? 'fas fa-plug');
        $version = $preset['version'] ?? ($jsonMeta['version'] ?? '1.0.0');
        $author = $preset['author'] ?? ($jsonMeta['author'] ?? 'Rshop Team');
        $authorUrl = $preset['author_url'] ?? ($jsonMeta['author_url'] ?? null);
        $isCore = $preset['is_core'] ?? false;
        $settingsRoute = $preset['settings_route'] ?? ($jsonMeta['settings_route'] ?? null);

        $featuredSlugs = ['Ecommerce', 'MultiVendor', 'AiShopDesigner', 'UserAuth', 'ShippingMatrix', 'CouponSystem', 'SeoEngine', 'LiveChat'];

        return [
            'name' => $name,
            'title' => $title,
            'description' => $description,
            'category' => $category,
            'icon' => $icon,
            'version' => $version,
            'author' => $author,
            'author_url' => $authorUrl,
            'is_core' => $isCore,
            'is_featured' => in_array($name, $featuredSlugs, true),
            'is_installed' => $mod !== null,
            'is_enabled' => $mod ? $mod->isEnabled() : false,
            'settings_route' => ($settingsRoute && \Illuminate\Support\Facades\Route::has($settingsRoute)) ? route($settingsRoute) : null,
            'path' => $mod ? $mod->getPath() : null,
            'in_repository' => true,
        ];
    }

    /**
     * Build full catalog for the WordPress-style Add Plugin Directory
     */
    protected function buildAvailableCatalog(): array
    {
        $installedModules = [];
        foreach (Module::all() as $mod) {
            $installedModules[$mod->getName()] = $mod;
        }

        $repoDirs = [];
        $repoPath = $this->getRepositoryPath();
        foreach (File::directories($repoPath) as $dir) {
            $repoDirs[basename($dir)] = $dir;
        }

        $allNames = array_unique(array_merge(
            array_keys($this->modulePresets),
            array_keys($installedModules),
            array_keys($repoDirs)
        ));

        $catalog = [];
        foreach ($allNames as $name) {
            $catalog[] = $this->buildPluginMetadata(
                $name,
                $installedModules[$name] ?? null,
                $repoDirs[$name] ?? null
            );
        }

        return $catalog;
    }

    /**
     * Display all currently INSTALLED plugins & features (WordPress Installed Plugins view)
     */
    public function index(Request $request)
    {
        $rawModules = Module::all();
        $pluginList = [];

        foreach ($rawModules as $mod) {
            $name = $mod->getName();
            $pluginList[] = $this->buildPluginMetadata($name, $mod, $this->getRepositoryPath() . '/' . $name);
        }

        usort($pluginList, fn($a, $b) => strcmp($a['title'], $b['title']));

        $availableCatalog = $this->buildAvailableCatalog();
        $uninstalledCount = count(array_filter($availableCatalog, fn($p) => !$p['is_installed']));

        $stats = [
            'total' => count($pluginList),
            'active' => count(array_filter($pluginList, fn($p) => $p['is_enabled'])),
            'disabled' => count(array_filter($pluginList, fn($p) => !$p['is_enabled'])),
            'uninstalled' => $uninstalledCount,
            'catalog_total' => count($availableCatalog),
        ];

        return view('admin.plugins.index', compact('pluginList', 'stats'));
    }

    /**
     * WordPress-style Add Plugins Directory (Search & Install; permanent library - cannot delete from here)
     */
    public function add(Request $request)
    {
        $catalog = $this->buildAvailableCatalog();
        $categories = array_values(array_unique(array_map(fn($p) => $p['category'], $catalog)));
        sort($categories);

        $stats = [
            'total' => count($catalog),
            'featured' => count(array_filter($catalog, fn($p) => $p['is_featured'])),
            'installed' => count(array_filter($catalog, fn($p) => $p['is_installed'])),
            'available' => count(array_filter($catalog, fn($p) => !$p['is_installed'])),
        ];

        $initialQuery = trim((string) $request->query('s', ''));

        return view('admin.plugins.add', compact('catalog', 'categories', 'stats', 'initialQuery'));
    }

    /**
     * Install and enable a module from Add Plugin directory (restoring from repository if archived)
     */
    public function install(Request $request, $moduleName)
    {
        $preset = $this->modulePresets[$moduleName] ?? null;
        $dir = base_path("Modules/{$moduleName}");
        $repoDir = $this->getRepositoryPath() . '/' . $moduleName;

        // 1. Restore full archived module from repository if available
        if (File::exists($repoDir) && !File::exists($dir)) {
            File::copyDirectory($repoDir, $dir);
        } else {
            File::ensureDirectoryExists($dir);
        }

        // 2. Ensure module.json exists
        $moduleJsonPath = $dir . '/module.json';
        if (!File::exists($moduleJsonPath)) {
            $jsonContent = [
                'name' => $moduleName,
                'alias' => strtolower($moduleName),
                'description' => $preset['description'] ?? 'Platform feature module',
                'keywords' => [strtolower($moduleName), 'rshop', 'module'],
                'priority' => 0,
                'providers' => [],
                'files' => [],
            ];
            File::put($moduleJsonPath, json_encode($jsonContent, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        }

        // 3. Ensure composer.json exists
        $composerJsonPath = $dir . '/composer.json';
        if (!File::exists($composerJsonPath)) {
            $composerContent = [
                'name' => 'rshop/' . strtolower($moduleName),
                'description' => $preset['description'] ?? 'Platform feature module',
                'type' => 'laravel-module',
                'require' => [],
            ];
            File::put($composerJsonPath, json_encode($composerContent, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        }

        // Keep repository copy synced
        $this->archiveToRepository($moduleName);

        // 4. Enable in modules_statuses.json
        $statusFile = base_path('modules_statuses.json');
        $statuses = File::exists($statusFile) ? (json_decode(File::get($statusFile), true) ?? []) : [];
        $statuses[$moduleName] = true;
        if (in_array(strtolower($moduleName), ['ecommerce', 'ecommercecore'], true)) {
            $statuses['Ecommerce'] = true;
            $statuses['EcommerceCore'] = true;
        }
        File::put($statusFile, json_encode($statuses, JSON_PRETTY_PRINT));

        // Attempt module migrations & assets if module defines providers
        try {
            $installedModule = Module::find($moduleName);
            if ($installedModule) {
                $installedModule->enable();
                Artisan::call('module:migrate', ['module' => $moduleName]);
            }
        } catch (\Throwable $e) {
            // Safe ignore for metadata-only modules
        }

        Artisan::call('optimize:clear');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Plugin '{$moduleName}' installed and activated successfully.",
            ]);
        }

        return redirect()->back()->with('success', "Plugin '{$moduleName}' installed and activated successfully.");
    }

    /**
     * Toggle plugin status (Enable / Disable)
     */
    public function toggle(Request $request, $moduleName)
    {
        $isEcommerceToggle = in_array(strtolower($moduleName), ['ecommerce', 'ecommercecore'], true);
        $targetModule = $isEcommerceToggle ? 'Ecommerce' : $moduleName;

        $module = Module::find($targetModule) ?? Module::find($moduleName);

        try {
            if ($module) {
                if ($module->isEnabled()) {
                    $module->disable();
                    $statusText = 'deactivated';
                    $isEnabled = false;
                } else {
                    $module->enable();
                    $statusText = 'activated';
                    $isEnabled = true;
                }
            } else {
                // Check modules_statuses.json fallback
                $statusesFile = base_path('modules_statuses.json');
                if (file_exists($statusesFile)) {
                    $statuses = json_decode(file_get_contents($statusesFile), true) ?? [];
                    $current = $statuses[$targetModule] ?? ($statuses[$moduleName] ?? false);
                    $isEnabled = !$current;
                    $statuses[$targetModule] = $isEnabled;
                    if ($isEcommerceToggle) {
                        $statuses['Ecommerce'] = $isEnabled;
                        $statuses['EcommerceCore'] = $isEnabled;
                    }
                    file_put_contents($statusesFile, json_encode($statuses, JSON_PRETTY_PRINT));
                    $statusText = $isEnabled ? 'activated' : 'deactivated';
                } else {
                    if ($request->ajax() || $request->wantsJson()) {
                        return response()->json(['success' => false, 'message' => "Feature module '{$moduleName}' not found."], 404);
                    }
                    return redirect()->back()->with('error', "Feature module '{$moduleName}' not found.");
                }
            }

            // Sync both Ecommerce and EcommerceCore in statuses file
            $statusesFile = base_path('modules_statuses.json');
            if ($isEcommerceToggle && file_exists($statusesFile)) {
                $statuses = json_decode(file_get_contents($statusesFile), true) ?? [];
                $statuses['Ecommerce'] = $isEnabled;
                $statuses['EcommerceCore'] = $isEnabled;
                file_put_contents($statusesFile, json_encode($statuses, JSON_PRETTY_PRINT));
            }

            Artisan::call('optimize:clear');

            $message = "Plugin '{$moduleName}' {$statusText} successfully.";
            if ($isEcommerceToggle && !$isEnabled) {
                $message .= " All dependent store features (Products, Cart, Checkout, Multi-Vendor, Coupons, Delivery) are now suspended. Products backup can be exported anytime.";
            }

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'is_enabled' => $isEnabled,
                    'message' => $message,
                ]);
            }

            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Error toggling plugin: ' . $e->getMessage());
        }
    }

    /**
     * Handle WordPress style bulk actions
     */
    public function bulkAction(Request $request)
    {
        $action = $request->input('action');
        $modules = $request->input('modules', []);

        if (empty($modules) || $action === '-1') {
            return redirect()->back()->with('error', 'Please select one or more plugins and a valid bulk action.');
        }

        $statusFile = base_path('modules_statuses.json');
        $statuses = File::exists($statusFile) ? (json_decode(File::get($statusFile), true) ?? []) : [];

        $count = 0;
        foreach ($modules as $moduleName) {
            $isEcom = in_array(strtolower($moduleName), ['ecommerce', 'ecommercecore'], true);
            $targetModule = $isEcom ? 'Ecommerce' : $moduleName;

            $mod = Module::find($targetModule) ?? Module::find($moduleName);

            if ($action === 'activate') {
                if ($mod) $mod->enable();
                $statuses[$moduleName] = true;
                if ($isEcom) {
                    $statuses['Ecommerce'] = true;
                    $statuses['EcommerceCore'] = true;
                }
                $count++;
            } elseif ($action === 'deactivate') {
                if ($mod) $mod->disable();
                $statuses[$moduleName] = false;
                if ($isEcom) {
                    $statuses['Ecommerce'] = false;
                    $statuses['EcommerceCore'] = false;
                }
                $count++;
            } elseif ($action === 'delete') {
                // Archive to Add Plugin repository BEFORE removing from Installed Plugins
                $this->archiveToRepository($moduleName);
                if ($mod) {
                    $mod->disable();
                    if (File::exists($mod->getPath())) {
                        File::deleteDirectory($mod->getPath());
                    }
                } elseif (File::exists(base_path("Modules/{$moduleName}"))) {
                    File::deleteDirectory(base_path("Modules/{$moduleName}"));
                }
                unset($statuses[$moduleName]);
                if ($isEcom) {
                    unset($statuses['Ecommerce'], $statuses['EcommerceCore']);
                }
                $count++;
            }
        }

        File::put($statusFile, json_encode($statuses, JSON_PRETTY_PRINT));
        Artisan::call('optimize:clear');

        return redirect()->route('admin.plugins.index')->with('success', "Bulk action '{$action}' applied successfully to {$count} plugin(s).");
    }

    /**
     * Upload and install new plugin via ZIP file
     */
    public function upload(Request $request)
    {
        $request->validate([
            'plugin_zip' => 'required|file|mimes:zip|max:51200', // 50MB max
        ], [
            'plugin_zip.required' => 'Please choose a .zip file to upload.',
            'plugin_zip.mimes' => 'The uploaded file must be a valid ZIP archive.',
            'plugin_zip.max' => 'The ZIP file size must not exceed 50MB.',
        ]);

        $zipFile = $request->file('plugin_zip');
        $zip = new ZipArchive();
        $openResult = $zip->open($zipFile->getRealPath());

        if ($openResult !== true) {
            return redirect()->back()->with('error', 'Could not open the uploaded ZIP file.');
        }

        $tempExtractPath = storage_path('app/temp_plugins/' . uniqid('plugin_', true));
        File::ensureDirectoryExists($tempExtractPath);

        try {
            $zip->extractTo($tempExtractPath);
            $zip->close();

            // Locate module.json in extracted files
            $moduleJsonPath = null;
            $moduleSourceDir = null;

            if (File::exists($tempExtractPath . '/module.json')) {
                $moduleJsonPath = $tempExtractPath . '/module.json';
                $moduleSourceDir = $tempExtractPath;
            } else {
                // Check subdirectories
                $subDirs = File::directories($tempExtractPath);
                foreach ($subDirs as $subDir) {
                    if (File::exists($subDir . '/module.json')) {
                        $moduleJsonPath = $subDir . '/module.json';
                        $moduleSourceDir = $subDir;
                        break;
                    }
                }
            }

            if (!$moduleJsonPath || !$moduleSourceDir) {
                File::deleteDirectory($tempExtractPath);
                return redirect()->back()->with('error', 'Invalid plugin ZIP! The package must contain a module.json file.');
            }

            $moduleData = json_decode(File::get($moduleJsonPath), true);
            $moduleName = $moduleData['name'] ?? basename($moduleSourceDir);

            if (empty($moduleName)) {
                File::deleteDirectory($tempExtractPath);
                return redirect()->back()->with('error', 'Plugin name could not be resolved from module.json.');
            }

            // Target destination in Modules/ AND permanent archive in Add Plugin repository
            $destinationPath = base_path('Modules/' . $moduleName);

            if (File::exists($destinationPath)) {
                File::deleteDirectory($destinationPath);
            }

            File::copyDirectory($moduleSourceDir, $destinationPath);
            $this->archiveToRepository($moduleName, $moduleSourceDir);
            File::deleteDirectory($tempExtractPath);

            $installedModule = Module::find($moduleName);
            if ($installedModule) {
                $installedModule->enable();

                try {
                    Artisan::call('module:migrate', ['module' => $moduleName]);
                } catch (\Exception $migEx) {
                    // ignore
                }

                try {
                    Artisan::call('module:publish', ['module' => $moduleName]);
                } catch (\Exception $pubEx) {
                    // ignore
                }
            }

            Artisan::call('optimize:clear');

            return redirect()->route('admin.plugins.index')->with('success', "Plugin '{$moduleName}' installed and activated successfully (also saved to Add Plugin library).");
        } catch (\Exception $e) {
            if (File::exists($tempExtractPath)) {
                File::deleteDirectory($tempExtractPath);
            }
            return redirect()->back()->with('error', 'Installation failed: ' . $e->getMessage());
        }
    }

    /**
     * Uninstall / Delete plugin from Installed Plugins (keeps archived safely in Add Plugin repository)
     */
    public function destroy(Request $request, $moduleName)
    {
        $module = Module::find($moduleName);
        $modulePath = $module ? $module->getPath() : base_path("Modules/{$moduleName}");

        if (!$module && !File::exists($modulePath)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Plugin is not currently installed.'], 404);
            }
            return redirect()->back()->with('error', 'Plugin is not currently installed.');
        }

        try {
            // 1. Archive full plugin source into Add Plugin repository BEFORE removing from Modules/
            $this->archiveToRepository($moduleName, $modulePath);

            // 2. Disable and remove from Installed Modules/
            if ($module) {
                $module->disable();
            }

            if (File::exists($modulePath)) {
                File::deleteDirectory($modulePath);
            }

            // 3. Remove from modules_statuses.json
            $statusFile = base_path('modules_statuses.json');
            if (File::exists($statusFile)) {
                $statuses = json_decode(File::get($statusFile), true) ?? [];
                unset($statuses[$moduleName]);
                if (in_array(strtolower($moduleName), ['ecommerce', 'ecommercecore'], true)) {
                    unset($statuses['Ecommerce'], $statuses['EcommerceCore']);
                }
                File::put($statusFile, json_encode($statuses, JSON_PRETTY_PRINT));
            }

            Artisan::call('optimize:clear');

            $msg = "Plugin '{$moduleName}' uninstalled from Installed Plugins. You can reinstall it anytime from Add Plugin.";
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => $msg]);
            }

            return redirect()->route('admin.plugins.index')->with('success', $msg);
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Error uninstalling plugin: ' . $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Error uninstalling plugin: ' . $e->getMessage());
        }
    }

    /**
     * Restore and ensure all platform feature modules are present and active
     */
    public function restoreDefaults(Request $request)
    {
        try {
            $statusFile = base_path('modules_statuses.json');
            $statuses = File::exists($statusFile) ? (json_decode(File::get($statusFile), true) ?? []) : [];

            foreach ($this->modulePresets as $name => $preset) {
                $dir = base_path("Modules/{$name}");
                $repoDir = $this->getRepositoryPath() . '/' . $name;

                if (!File::exists($dir) && File::exists($repoDir)) {
                    File::copyDirectory($repoDir, $dir);
                } else {
                    File::ensureDirectoryExists($dir);
                }

                $moduleJsonPath = $dir . '/module.json';
                if (!File::exists($moduleJsonPath)) {
                    $jsonContent = [
                        'name' => $name,
                        'alias' => strtolower($name),
                        'description' => $preset['description'] ?? 'Platform module',
                        'keywords' => [strtolower($name), 'rshop', 'module'],
                        'priority' => 0,
                        'providers' => [],
                        'files' => [],
                    ];
                    File::put($moduleJsonPath, json_encode($jsonContent, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
                }

                $composerJsonPath = $dir . '/composer.json';
                if (!File::exists($composerJsonPath)) {
                    $composerContent = [
                        'name' => 'rshop/' . strtolower($name),
                        'description' => $preset['description'] ?? 'Platform module',
                        'type' => 'laravel-module',
                        'require' => [],
                    ];
                    File::put($composerJsonPath, json_encode($composerContent, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
                }

                $statuses[$name] = true;
            }

            File::put($statusFile, json_encode($statuses, JSON_PRETTY_PRINT));

            Artisan::call('optimize:clear');

            return redirect()->route('admin.plugins.index')->with('success', 'All platform modules and features have been restored and verified successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Restore failed: ' . $e->getMessage());
        }
    }
}
