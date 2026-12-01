<?php

namespace App\Services;

use App\Models\BlogComment;
use App\Models\BlogPost;
use App\Models\CmsInquiry;
use App\Models\CmsProperty;
use App\Models\CmsService;
use Illuminate\Support\Facades\Schema;

class UniversalCmsSeedService
{
    public static function ensureSeeded(): void
    {
        try {
            if (Schema::hasTable('blog_posts') && BlogPost::count() === 0) {
                $featured = BlogPost::create([
                    'title' => 'The Paradigm Shift: How AI-Driven Platforms Are Replacing Monolithic Frameworks',
                    'slug' => 'paradigm-shift-ai-driven-platforms',
                    'category' => 'Software Architecture',
                    'author' => 'Tech Review Board',
                    'read_time' => '6 min read',
                    'read_minutes' => 6,
                    'image' => 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=1200&q=80',
                    'excerpt' => 'An in-depth analysis on why plugin bloat is fading and how zero-overhead modular code injection is redefining web development standards worldwide.',
                    'content' => "Modern digital platforms are undergoing a generational architectural shift. Rather than installing dozens of heavy, tightly coupled plugins that degrade database latency and introduce security vulnerabilities, engineering teams are moving toward clean modular engines paired with AI-assisted live synthesis.\n\nBy separating core runtime execution from optional domain archetypes, a single codebase can dynamically adapt between editorial publishing, corporate consulting portals, real estate directories, or commercial hubs with zero code duplication.",
                    'views' => 4520,
                    'is_featured' => true,
                    'status' => 'Published',
                    'published_at' => now(),
                ]);

                BlogPost::create([
                    'title' => 'Next-Generation Multi-Tenant Database Optimization',
                    'slug' => 'multi-tenant-database-optimization',
                    'category' => 'Deep Tech',
                    'author' => 'Rezaul Karim',
                    'read_time' => '4 min read',
                    'read_minutes' => 4,
                    'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=800&q=80',
                    'excerpt' => 'Techniques for partitioning 68+ relational database tables without triggering row lock deadlocks under intense concurrent load.',
                    'content' => "Scaling multi-tenant architectures requires careful query planning, covering indexes, and strict avoidance of N+1 relational lookups.\n\nBy combining Eloquent eager loading with atomic InnoDB transactions and read-through caching, high-traffic applications consistently reduce average endpoint response times by over 65 percent without adding hardware.",
                    'views' => 2890,
                    'is_featured' => false,
                    'status' => 'Published',
                    'published_at' => now()->subDays(2),
                ]);

                BlogPost::create([
                    'title' => 'Zero-Trust Authentication in Modern Web Ecosystems',
                    'slug' => 'zero-trust-authentication-modern-web',
                    'category' => 'Cyber Security',
                    'author' => 'Security Guild',
                    'read_time' => '5 min read',
                    'read_minutes' => 5,
                    'image' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=800&q=80',
                    'excerpt' => 'Defending against privilege escalations, webhook replay exploits, and unauthorized session hijackings in distributed setups.',
                    'content' => "Multi-guard authentication isolates administrative privileges from public customer sessions so toggling public registration never impacts governance workflows.\n\nPaired with CSRF verification, Bcrypt hashing, and parameterized ORM queries, teams enforce OWASP Top 10 compliance across every endpoint.",
                    'views' => 3120,
                    'is_featured' => false,
                    'status' => 'Published',
                    'published_at' => now()->subDays(4),
                ]);

                BlogPost::create([
                    'title' => 'Automating Last-Mile Couriers with Bi-Directional Webhooks',
                    'slug' => 'automating-last-mile-couriers-webhooks',
                    'category' => 'Logistics Tech',
                    'author' => 'Logistics Lab',
                    'read_time' => '7 min read',
                    'read_minutes' => 7,
                    'image' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=800&q=80',
                    'excerpt' => 'A field report on integrating Steadfast, Pathao, RedX and regional couriers into single-click operational pipelines.',
                    'content' => "Manual data copy-pasting between fulfillment desks and courier portals introduces costly operational bottlenecks.\n\nUsing idempotent webhook receivers paired with asynchronous REST clients eliminates human error while synchronizing live tracking updates automatically.",
                    'views' => 1940,
                    'is_featured' => false,
                    'status' => 'Published',
                    'published_at' => now()->subDays(6),
                ]);

                if (Schema::hasTable('blog_comments') && BlogComment::count() === 0) {
                    BlogComment::create([
                        'blog_post_id' => $featured->id,
                        'author_name' => 'Tanvir Ahmed',
                        'author_email' => 'tanvir@devstudio.io',
                        'comment' => 'Great breakdown of modular isolation! Zero-ZIP theme synthesis really changes deployment speed.',
                        'status' => 'Approved',
                    ]);
                }
            }

            if (Schema::hasTable('cms_services') && CmsService::count() === 0) {
                CmsService::create([
                    'title' => 'Cloud Systems & Architecture',
                    'slug' => 'cloud-systems-architecture',
                    'icon' => 'fas fa-layer-group',
                    'badge' => 'Core Engineering',
                    'summary' => 'High-concurrency microservices, multi-region container orchestration, and real-time database optimization.',
                    'description' => 'End-to-end cloud infrastructure provisioning, Kubernetes scaling, and database query optimization for enterprise workloads.',
                    'status' => 'Active',
                    'sort_order' => 1,
                ]);
                CmsService::create([
                    'title' => 'AI & Process Automation',
                    'slug' => 'ai-process-automation',
                    'icon' => 'fas fa-brain',
                    'badge' => 'AI Studio',
                    'summary' => 'Custom LLM integration, automated document synthesis, algorithmic customer support workflows, and predictive analytics.',
                    'description' => 'Deploy Model Context Protocol (MCP) tools and intelligent automation agents directly inside your operational pipeline.',
                    'status' => 'Active',
                    'sort_order' => 2,
                ]);
                CmsService::create([
                    'title' => 'Cybersecurity & Defense-in-Depth',
                    'slug' => 'cybersecurity-defense-in-depth',
                    'icon' => 'fas fa-shield-alt',
                    'badge' => 'Security',
                    'summary' => 'Zero-trust architecture, automated vulnerability auditing, compliance preparation, and cryptographic verification.',
                    'description' => 'Comprehensive OWASP Top 10 hardening, role-based access control audits, and automated threat monitoring.',
                    'status' => 'Active',
                    'sort_order' => 3,
                ]);
            }

            if (Schema::hasTable('cms_properties') && CmsProperty::count() === 0) {
                CmsProperty::create([
                    'title' => 'The Fitzwilliam Georgian Manor',
                    'slug' => 'the-fitzwilliam-georgian-manor',
                    'location' => 'Shrewsbury Road, Dublin 4',
                    'price' => 1295000,
                    'type' => 'Luxury Villa',
                    'beds' => 5,
                    'baths' => 4,
                    'sqft' => 4850,
                    'specs' => '5 Beds • 4 Baths • 4,850 sq ft',
                    'image' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=800&q=80',
                    'description' => 'Impeccably restored Georgian architecture with south-facing landscaped gardens and smart-home automation.',
                    'status' => 'Available',
                    'views' => 1420,
                ]);
                CmsProperty::create([
                    'title' => 'Coastal Horizon Contemporary Villa',
                    'slug' => 'coastal-horizon-contemporary-villa',
                    'location' => 'Killiney Bay, Dublin',
                    'price' => 2450000,
                    'type' => 'Waterfront Estate',
                    'beds' => 6,
                    'baths' => 6,
                    'sqft' => 6200,
                    'specs' => '6 Beds • 6 Baths • 6,200 sq ft',
                    'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80',
                    'description' => 'Panoramic ocean-view glass walls, heated infinity pool, private cinema room, and subterranean wine cellar.',
                    'status' => 'Under Offer',
                    'views' => 2890,
                ]);
                CmsProperty::create([
                    'title' => 'The Silicon Docks Duplex Penthouse',
                    'slug' => 'the-silicon-docks-duplex-penthouse',
                    'location' => 'Grand Canal Dock, Dublin 2',
                    'price' => 3850000,
                    'type' => 'Penthouse Suite',
                    'beds' => 4,
                    'baths' => 5,
                    'sqft' => 5100,
                    'specs' => '4 Beds • 5 Baths • 5,100 sq ft',
                    'image' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=800&q=80',
                    'description' => '360-degree city skyline terrace, private elevator foyer, Italian marble finishings, and biometric security.',
                    'status' => 'Available',
                    'views' => 3760,
                ]);
            }

            if (Schema::hasTable('cms_inquiries') && CmsInquiry::count() === 0) {
                CmsInquiry::create([
                    'archetype' => 'custom',
                    'name' => 'Liam O\'Connor',
                    'email' => 'liam.oconnor@techcorp.ie',
                    'phone' => '+353 87 234 5678',
                    'subject' => 'Private Viewing Tour Request',
                    'reference_title' => 'The Fitzwilliam Georgian Manor ($1,295,000)',
                    'message' => 'Interested in scheduling a private tour this Friday afternoon.',
                    'status' => 'New',
                ]);
                CmsInquiry::create([
                    'archetype' => 'business',
                    'name' => 'Sarah Jenkins',
                    'email' => 'sarah.j@cloudscale.io',
                    'phone' => '+44 20 7946 0821',
                    'subject' => 'Enterprise Platform Development',
                    'reference_title' => 'Cloud Systems & Architecture',
                    'message' => 'Looking to migrate our regional storefront into a modular multi-archetype architecture.',
                    'status' => 'New',
                ]);
                CmsInquiry::create([
                    'archetype' => 'blog',
                    'name' => 'Farhan Sadik',
                    'email' => 'farhan@techjournal.bd',
                    'phone' => '+880 1711 000000',
                    'subject' => 'Guest Editorial Submission',
                    'reference_title' => 'Software Architecture',
                    'message' => 'Would love to contribute a technical deep-dive on Laravel MCP servers.',
                    'status' => 'New',
                ]);
            }
        } catch (\Throwable $e) {
            // Do not crash if running migrations or install step
        }
    }
}
