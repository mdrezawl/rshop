@extends('layouts.admin')

@section('admin-title', 'Add Plugins')

@section('admin-content')
<style>
    .wp-plugins-wrap {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif !important;
        color: #3c434a !important;
        font-size: 13px !important;
    }

    .wp-header-row {
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .wp-heading-inline {
        font-size: 23px !important;
        font-weight: 400 !important;
        margin: 0 !important;
        color: #1d2327 !important;
    }

    .wp-page-title-action {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px !important;
        text-decoration: none !important;
        border: 1px solid #2271b1 !important;
        border-radius: 3px !important;
        background: #f6f7f7 !important;
        color: #2271b1 !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        cursor: pointer;
        transition: all 0.15s;
    }
    .wp-page-title-action:hover {
        background: #2271b1 !important;
        color: #ffffff !important;
    }

    /* WordPress Filter Toolbar */
    .wp-filter-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin: 14px 0 20px 0;
        padding: 0 16px;
        background: #ffffff;
        border: 1px solid #c3c4c7;
        box-shadow: 0 1px 1px rgba(0, 0, 0, .04);
    }

    .wp-filter-links {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-wrap: wrap;
        gap: 18px;
    }

    .wp-filter-links li a {
        display: inline-block;
        padding: 14px 0;
        border-bottom: 4px solid transparent;
        text-decoration: none;
        color: #646970;
        font-size: 13px;
        cursor: pointer;
    }

    .wp-filter-links li a:hover {
        color: #2271b1;
    }

    .wp-filter-links li a.current {
        color: #1d2327;
        font-weight: 600;
        border-bottom-color: #2271b1;
    }

    .wp-filter-search {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 0;
    }

    .wp-search-input {
        border: 1px solid #8c8f94;
        border-radius: 4px;
        padding: 5px 10px;
        font-size: 13px;
        width: 260px;
        color: #2c3338;
        background: #fff;
    }
    .wp-search-input:focus {
        border-color: #2271b1;
        outline: 2px solid #2271b1;
    }

    /* WordPress Plugin Directory Card Grid */
    .wp-plugin-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
        gap: 16px;
    }

    .wp-plugin-card {
        background: #ffffff;
        border: 1px solid #c3c4c7;
        box-shadow: 0 1px 2px rgba(0,0,0,0.04);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .wp-plugin-card:hover {
        border-color: #8c8f94;
        box-shadow: 0 3px 8px rgba(0,0,0,0.06);
    }

    .wp-plugin-card-top {
        padding: 20px;
        display: flex;
        gap: 16px;
        align-items: flex-start;
        position: relative;
    }

    .wp-plugin-icon {
        width: 64px;
        height: 64px;
        flex-shrink: 0;
        border-radius: 10px;
        background: linear-gradient(135deg, #f0f6fc 0%, #dbeafe 100%);
        border: 1px solid #bfdbfe;
        color: #2271b1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
    }

    .wp-plugin-details {
        flex: 1;
        min-width: 0;
    }

    .wp-plugin-header-split {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 6px;
    }

    .wp-plugin-title {
        font-size: 16px;
        font-weight: 600;
        color: #2271b1;
        margin: 0;
        line-height: 1.3;
    }

    .wp-plugin-actions {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 6px;
        flex-shrink: 0;
    }

    .wp-btn-install {
        background: #f6f7f7;
        border: 1px solid #2271b1;
        color: #2271b1;
        border-radius: 3px;
        padding: 4px 12px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.15s;
    }
    .wp-btn-install:hover {
        background: #2271b1;
        color: #ffffff;
    }

    .wp-btn-activate {
        background: #2271b1;
        border: 1px solid #2271b1;
        color: #ffffff;
        border-radius: 3px;
        padding: 4px 12px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
    }
    .wp-btn-activate:hover {
        background: #135e96;
    }

    .wp-btn-active-badge {
        background: #edfaef;
        border: 1px solid #00a32a;
        color: #007017;
        border-radius: 3px;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .wp-plugin-desc {
        color: #3c434a;
        font-size: 13px;
        line-height: 1.5;
        margin-bottom: 10px;
    }

    .wp-plugin-author {
        font-size: 12px;
        color: #646970;
    }

    .wp-plugin-card-bottom {
        background: #f6f7f7;
        border-top: 1px solid #dcdcde;
        padding: 10px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 12px;
        color: #50575e;
    }

    .wp-upload-box {
        background: #ffffff !important;
        border: 1px solid #c3c4c7 !important;
        box-shadow: 0 1px 1px rgba(0,0,0,.04) !important;
        padding: 20px 24px !important;
        margin: 12px 0 18px 0 !important;
        display: none;
    }
    .wp-upload-box.is-open {
        display: block !important;
    }
</style>

<div class="wp-plugins-wrap p-2">

    @if(session('success'))
        <div class="alert alert-success border-start border-4 border-success bg-white shadow-sm d-flex justify-content-between align-items-center mb-3">
            <div><strong>Success:</strong> {{ session('success') }}</div>
            <button type="button" class="btn-close btn-sm" onclick="this.parentElement.remove()"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-start border-4 border-danger bg-white shadow-sm d-flex justify-content-between align-items-center mb-3">
            <div><strong>Error:</strong> {{ session('error') }}</div>
            <button type="button" class="btn-close btn-sm" onclick="this.parentElement.remove()"></button>
        </div>
    @endif

    <!-- Header -->
    <div class="wp-header-row">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <h1 class="wp-heading-inline">Add Plugins</h1>
            <button type="button" class="wp-page-title-action" onclick="toggleUploadBox()">
                <i class="fas fa-upload"></i> Upload Plugin (.zip)
            </button>
            <a href="{{ route('admin.plugins.index') }}" class="wp-page-title-action text-dark border-secondary">
                <i class="fas fa-arrow-left"></i> Installed Plugins ({{ $stats['installed'] }})
            </a>
        </div>
        <div class="text-muted small">
            <i class="fas fa-shield-alt text-primary me-1"></i> Permanent Plugin Repository &bull; Uninstalled plugins remain here for 1-click reinstall
        </div>
    </div>

    <!-- Collapsible Upload ZIP Box -->
    <div class="wp-upload-box" id="wpUploadBox">
        <h5 class="fw-bold mb-1" style="font-size: 15px;">Upload &amp; Install Plugin (.zip)</h5>
        <p class="text-muted small mb-3">Upload a plugin archive containing a valid <code>module.json</code>. Uploaded plugins are permanently added to your Add Plugin library even if later uninstalled.</p>
        <form action="{{ route('admin.plugins.upload') }}" method="POST" enctype="multipart/form-data" class="d-flex align-items-center flex-wrap gap-2">
            @csrf
            <input type="file" name="plugin_zip" class="form-control form-control-sm" accept=".zip" required style="max-width: 340px;">
            <button type="submit" class="btn btn-primary btn-sm px-3 fw-semibold">Install Now</button>
            <button type="button" class="btn btn-light btn-sm border" onclick="toggleUploadBox()">Cancel</button>
        </form>
    </div>

    <!-- WordPress Filter & Search Bar -->
    <div class="wp-filter-bar">
        <ul class="wp-filter-links">
            <li><a href="javascript:void(0)" class="current" onclick="filterDirectory('all', this)">All Available ({{ $stats['total'] }})</a></li>
            <li><a href="javascript:void(0)" onclick="filterDirectory('featured', this)">Featured ({{ $stats['featured'] }})</a></li>
            <li><a href="javascript:void(0)" onclick="filterDirectory('installed', this)">Installed ({{ $stats['installed'] }})</a></li>
            <li><a href="javascript:void(0)" onclick="filterDirectory('available', this)">Not Installed ({{ $stats['available'] }})</a></li>
        </ul>

        <div class="wp-filter-search">
            <select id="categoryFilter" class="form-select form-select-sm" style="width: 185px;" onchange="applyDirectoryFilters()">
                <option value="all">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ strtolower($cat) }}">{{ $cat }}</option>
                @endforeach
            </select>
            <div class="position-relative">
                <input type="search" id="directorySearchInput" class="wp-search-input" value="{{ $initialQuery }}"
                       placeholder="Search plugins..." oninput="applyDirectoryFilters()">
            </div>
        </div>
    </div>

    <!-- Directory Grid (No Delete-from-Directory button allowed!) -->
    <div class="wp-plugin-grid" id="wpPluginGrid">
        @foreach($catalog as $plugin)
            @php
                $installState = $plugin['is_installed'] ? ($plugin['is_enabled'] ? 'active' : 'inactive') : 'not_installed';
            @endphp
            <div class="wp-plugin-card"
                 id="dir-card-{{ $plugin['name'] }}"
                 data-featured="{{ $plugin['is_featured'] ? '1' : '0' }}"
                 data-installed="{{ $plugin['is_installed'] ? '1' : '0' }}"
                 data-category="{{ strtolower($plugin['category']) }}"
                 data-search="{{ strtolower($plugin['title'] . ' ' . $plugin['name'] . ' ' . $plugin['description'] . ' ' . $plugin['category'] . ' ' . $plugin['author']) }}">
                
                <div class="wp-plugin-card-top">
                    <div class="wp-plugin-icon">
                        <i class="{{ $plugin['icon'] }}"></i>
                    </div>
                    <div class="wp-plugin-details">
                        <div class="wp-plugin-header-split">
                            <h3 class="wp-plugin-title">
                                {{ $plugin['title'] }}
                                @if(in_array($plugin['name'], ['Ecommerce', 'EcommerceCore'], true))
                                    <span class="badge bg-primary text-white ms-1" style="font-size: 9px; vertical-align: middle;">MASTER</span>
                                @endif
                            </h3>

                            <div class="wp-plugin-actions" id="card-actions-{{ $plugin['name'] }}">
                                @if(!$plugin['is_installed'])
                                    <button type="button" class="wp-btn-install" onclick="dirInstallPlugin('{{ $plugin['name'] }}', this)">
                                        <i class="fas fa-download me-1"></i> Install Now
                                    </button>
                                @elseif($plugin['is_enabled'])
                                    <span class="wp-btn-active-badge">
                                        <i class="fas fa-check me-1"></i> Active
                                    </span>
                                    <div class="d-flex gap-2 align-items-center" style="font-size: 11.5px;">
                                        <a href="javascript:void(0)" class="text-secondary text-decoration-none" onclick="dirTogglePlugin('{{ $plugin['name'] }}')">Deactivate</a>
                                        <span class="text-muted">&bull;</span>
                                        <a href="javascript:void(0)" class="text-danger text-decoration-none" onclick="dirUninstallPlugin('{{ $plugin['name'] }}')">Uninstall</a>
                                    </div>
                                @else
                                    <button type="button" class="wp-btn-activate" onclick="dirTogglePlugin('{{ $plugin['name'] }}')">
                                        Activate
                                    </button>
                                    <a href="javascript:void(0)" class="text-danger text-decoration-none" style="font-size: 11.5px;" onclick="dirUninstallPlugin('{{ $plugin['name'] }}')">Uninstall</a>
                                @endif
                            </div>
                        </div>

                        <p class="wp-plugin-desc">{{ \Illuminate\Support\Str::limit($plugin['description'], 150) }}</p>

                        <div class="wp-plugin-author">
                            By <strong>{{ $plugin['author'] }}</strong> &bull; Module: <code>{{ $plugin['name'] }}</code>
                        </div>
                    </div>
                </div>

                <div class="wp-plugin-card-bottom">
                    <div>
                        <span class="badge bg-white text-dark border fw-normal">{{ $plugin['category'] }}</span>
                        <span class="ms-1 text-muted">v{{ $plugin['version'] }}</span>
                    </div>
                    <div class="text-muted">
                        <i class="fas fa-check-circle text-success me-1"></i> Compatible with Rshop CMS
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div id="noSearchResults" class="text-center py-5 bg-white border mt-3 d-none">
        <i class="fas fa-search fa-2x text-muted mb-2"></i>
        <h6 class="fw-bold text-dark">No plugins match your search</h6>
        <p class="text-muted small mb-0">Try another keyword or switch filter tabs above.</p>
    </div>

</div>

<script>
    let currentTabFilter = 'all';

    function toggleUploadBox() {
        document.getElementById('wpUploadBox').classList.toggle('is-open');
    }

    function filterDirectory(tab, el) {
        currentTabFilter = tab;
        document.querySelectorAll('.wp-filter-links a').forEach(a => a.classList.remove('current'));
        el.classList.add('current');
        applyDirectoryFilters();
    }

    function applyDirectoryFilters() {
        const q = (document.getElementById('directorySearchInput').value || '').toLowerCase().trim();
        const cat = (document.getElementById('categoryFilter').value || 'all').toLowerCase();
        const cards = document.querySelectorAll('.wp-plugin-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const isFeatured = card.dataset.featured === '1';
            const isInstalled = card.dataset.installed === '1';
            const cardCat = card.dataset.category || '';
            const searchStr = card.dataset.search || '';

            let matchTab = true;
            if (currentTabFilter === 'featured') matchTab = isFeatured;
            else if (currentTabFilter === 'installed') matchTab = isInstalled;
            else if (currentTabFilter === 'available') matchTab = !isInstalled;

            const matchCat = (cat === 'all' || cardCat === cat);
            const matchSearch = (!q || searchStr.includes(q));

            if (matchTab && matchCat && matchSearch) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        document.getElementById('noSearchResults').classList.toggle('d-none', visibleCount > 0);
    }

    function dirInstallPlugin(moduleName, btn) {
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Installing...';
        }
        fetch('{{ url("admin/plugins/install") }}/' + encodeURIComponent(moduleName), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Install failed.');
                location.reload();
            }
        })
        .catch(() => location.reload());
    }

    function dirTogglePlugin(moduleName) {
        fetch('{{ url("admin/plugins/toggle") }}/' + encodeURIComponent(moduleName), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Action failed.');
            }
        });
    }

    function dirUninstallPlugin(moduleName) {
        if (moduleName === 'Ecommerce' || moduleName === 'EcommerceCore') {
            if (confirm('Uninstalling E-Commerce suspends all store features. Click OK to download a 1-Click Product CSV Backup first, or Cancel to skip backup.')) {
                window.open('{{ route("admin.products.export") }}', '_blank');
            }
        }
        if (!confirm('Uninstall "' + moduleName + '" from your site? It will be removed from Installed Plugins, but will stay available here in Add Plugins to reinstall anytime.')) {
            return;
        }
        fetch('{{ url("admin/plugins/uninstall") }}/' + encodeURIComponent(moduleName), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Uninstall failed.');
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        if (document.getElementById('directorySearchInput').value.trim() !== '') {
            applyDirectoryFilters();
        }
    });
</script>
@endsection
