@extends('layouts.admin')

@section('admin-title', 'Plugins')

@section('admin-content')
<style>
    /* WordPress Genuine Admin Interface Styling */
    .wp-plugins-wrap {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif !important;
        color: #3c434a !important;
        font-size: 13px !important;
        line-height: 1.4em !important;
        background: transparent;
    }

    .wp-header-row {
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .wp-heading-inline {
        font-size: 23px !important;
        font-weight: 400 !important;
        margin: 0 !important;
        padding: 0 !important;
        line-height: 1.3 !important;
        color: #1d2327 !important;
        display: inline-block;
    }

    .wp-page-title-action {
        display: inline-block;
        padding: 4px 10px !important;
        text-decoration: none !important;
        border: 1px solid #2271b1 !important;
        border-radius: 3px !important;
        background: #f6f7f7 !important;
        color: #2271b1 !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        line-height: normal !important;
        cursor: pointer;
        transition: all 0.15s;
    }
    .wp-page-title-action:hover {
        background: #2271b1 !important;
        color: #ffffff !important;
        border-color: #2271b1 !important;
    }

    /* Subsubsub Filter Tabs */
    .wp-subsubsub {
        list-style: none !important;
        margin: 10px 0 12px 0 !important;
        padding: 0 !important;
        font-size: 13px !important;
        color: #646970 !important;
        display: flex !important;
        align-items: center !important;
        flex-wrap: wrap !important;
    }
    .wp-subsubsub li {
        display: inline-block !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    .wp-subsubsub a {
        text-decoration: none !important;
        color: #2271b1 !important;
        padding: 2px 4px !important;
    }
    .wp-subsubsub a:hover {
        color: #135e96 !important;
    }
    .wp-subsubsub a.current {
        font-weight: 600 !important;
        color: #000000 !important;
    }
    .wp-subsubsub .count {
        color: #50575e !important;
        font-weight: 400 !important;
    }
    .wp-subsubsub .separator {
        color: #c3c4c7;
        margin: 0 4px;
    }

    /* WP Notice Box */
    .wp-notice {
        background: #ffffff !important;
        border: 1px solid #c3c4c7 !important;
        border-left-width: 4px !important;
        box-shadow: 0 1px 1px rgba(0,0,0,.04) !important;
        margin: 12px 0 16px 0 !important;
        padding: 10px 14px !important;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .wp-notice-success {
        border-left-color: #00a32a !important;
    }
    .wp-notice-error {
        border-left-color: #d63638 !important;
    }

    /* Tablenav Action Bars */
    .wp-tablenav {
        clear: both;
        margin: 10px 0 !important;
        display: flex !important;
        flex-wrap: wrap !important;
        justify-content: space-between !important;
        align-items: center !important;
        gap: 10px !important;
    }
    .wp-tablenav .actions {
        display: flex !important;
        align-items: center !important;
        gap: 6px !important;
    }

    .wp-select {
        border: 1px solid #8c8f94 !important;
        border-radius: 4px !important;
        padding: 2px 24px 2px 8px !important;
        min-height: 32px !important;
        background-color: #ffffff !important;
        color: #2c3338 !important;
        font-size: 13px !important;
        cursor: pointer;
    }
    .wp-select:focus {
        border-color: #2271b1 !important;
        outline: 2px solid #2271b1 !important;
    }

    .wp-search-input {
        border: 1px solid #8c8f94 !important;
        border-radius: 4px !important;
        padding: 4px 8px !important;
        min-height: 32px !important;
        background-color: #ffffff !important;
        color: #2c3338 !important;
        font-size: 13px !important;
        width: 240px !important;
    }
    .wp-search-input:focus {
        border-color: #2271b1 !important;
        outline: 2px solid #2271b1 !important;
    }

    .wp-btn {
        display: inline-block !important;
        text-decoration: none !important;
        font-size: 13px !important;
        min-height: 32px !important;
        padding: 0 12px !important;
        cursor: pointer !important;
        border: 1px solid #2271b1 !important;
        border-radius: 3px !important;
        background: #f6f7f7 !important;
        color: #2271b1 !important;
        font-weight: 500 !important;
        line-height: 30px !important;
        transition: all 0.15s;
    }
    .wp-btn:hover {
        background: #f0f0f1 !important;
        border-color: #0a4b78 !important;
        color: #0a4b78 !important;
    }
    .wp-btn-primary {
        background: #2271b1 !important;
        border-color: #2271b1 !important;
        color: #ffffff !important;
    }
    .wp-btn-primary:hover {
        background: #135e96 !important;
        border-color: #135e96 !important;
        color: #ffffff !important;
    }

    /* WP List Table */
    .wp-table {
        border: 1px solid #c3c4c7 !important;
        box-shadow: 0 1px 1px rgba(0,0,0,.04) !important;
        background: #ffffff !important;
        width: 100% !important;
        border-spacing: 0 !important;
        border-collapse: separate !important;
        margin-top: 4px !important;
    }
    .wp-table thead th, .wp-table tfoot th {
        color: #2c3338 !important;
        font-weight: 600 !important;
        font-size: 13px !important;
        padding: 10px 12px !important;
        border-bottom: 1px solid #c3c4c7 !important;
        background: #f6f7f7 !important;
        text-align: left !important;
    }
    .wp-table tfoot th {
        border-top: 1px solid #c3c4c7 !important;
        border-bottom: none !important;
    }
    .wp-table td, .wp-table th.check-col {
        padding: 14px 12px !important;
        vertical-align: top !important;
        border-bottom: 1px solid #c3c4c7 !important;
        font-size: 13px !important;
        line-height: 1.5 !important;
    }
    .wp-table tr:last-child td, .wp-table tr:last-child th {
        border-bottom: none !important;
    }

    /* Active vs Inactive vs Uninstalled row highlights */
    .wp-table tr.row-active td, .wp-table tr.row-active th {
        background-color: #f0f6fc !important;
    }
    .wp-table tr.row-active th.check-col {
        border-left: 4px solid #2271b1 !important;
    }
    .wp-table tr.row-inactive td, .wp-table tr.row-inactive th {
        background-color: #ffffff !important;
    }
    .wp-table tr.row-inactive th.check-col {
        border-left: 4px solid transparent !important;
    }
    .wp-table tr.row-uninstalled td, .wp-table tr.row-uninstalled th {
        background-color: #fffdf5 !important;
    }
    .wp-table tr.row-uninstalled th.check-col {
        border-left: 4px solid #dba617 !important;
    }

    .check-col {
        width: 32px !important;
        padding-left: 10px !important;
        padding-right: 0 !important;
        text-align: center !important;
    }
    .check-col input[type="checkbox"] {
        width: 16px !important;
        height: 16px !important;
        cursor: pointer;
        margin: 0 !important;
    }

    /* Plugin Title Column & Row Actions */
    .plugin-name-title {
        font-size: 14px !important;
        font-weight: 600 !important;
        color: #1d2327 !important;
        margin-bottom: 4px !important;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .plugin-name-title i {
        color: #2271b1;
        font-size: 14px;
        width: 16px;
    }
    .wp-row-actions {
        font-size: 13px !important;
        color: #a7aaad !important;
        margin-top: 4px !important;
    }
    .wp-row-actions a {
        text-decoration: none !important;
        color: #2271b1 !important;
    }
    .wp-row-actions a:hover {
        color: #135e96 !important;
        text-decoration: underline !important;
    }
    .wp-row-actions .activate a, .wp-row-actions .install a {
        color: #007017 !important;
        font-weight: 600 !important;
    }
    .wp-row-actions .deactivate a {
        color: #b32d2e !important;
    }
    .wp-row-actions .delete a {
        color: #b32d2e !important;
    }

    /* Description Column */
    .plugin-desc-text {
        color: #3c434a !important;
        margin-bottom: 8px !important;
        font-size: 13px !important;
    }
    .plugin-meta-info {
        color: #646970 !important;
        font-size: 12px !important;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }
    .plugin-meta-info a {
        color: #2271b1 !important;
        text-decoration: none !important;
    }
    .plugin-meta-info a:hover {
        color: #135e96 !important;
        text-decoration: underline !important;
    }

    /* Upload Collapsible Box */
    .wp-upload-box {
        background: #ffffff !important;
        border: 1px solid #c3c4c7 !important;
        box-shadow: 0 1px 1px rgba(0,0,0,.04) !important;
        padding: 24px 28px !important;
        margin: 12px 0 18px 0 !important;
        display: none;
    }
    .wp-upload-box.is-open {
        display: block !important;
    }
    .wp-upload-box h3 {
        font-size: 16px !important;
        font-weight: 600 !important;
        color: #1d2327 !important;
        margin: 0 0 6px 0 !important;
    }
    .wp-upload-box p {
        font-size: 13px !important;
        color: #646970 !important;
        margin-bottom: 16px !important;
    }
    .wp-upload-inputs {
        display: flex !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 12px !important;
    }
</style>

<div class="wp-plugins-wrap p-2">

    <!-- Flash Notices -->
    @if(session('success'))
        <div class="wp-notice wp-notice-success">
            <div><strong>Success:</strong> {{ session('success') }}</div>
            <button type="button" class="btn-close btn-sm" onclick="this.parentElement.remove()"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="wp-notice wp-notice-error">
            <div><strong>Error:</strong> {{ session('error') }}</div>
            <button type="button" class="btn-close btn-sm" onclick="this.parentElement.remove()"></button>
        </div>
    @endif

    <!-- Header & Action Buttons -->
    <div class="wp-header-row justify-content-between flex-wrap">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <h1 class="wp-heading-inline">Installed Plugins</h1>
            <a href="{{ route('admin.plugins.add') }}" class="wp-page-title-action" style="background: #2271b1 !important; color: #ffffff !important; border-color: #2271b1 !important;">
                <i class="fas fa-plus me-1"></i> Add Plugin
            </a>
            <button type="button" class="wp-page-title-action" onclick="toggleWpUpload()">
                <i class="fas fa-upload me-1"></i> Upload Plugin (.zip)
            </button>
            <button type="button" class="wp-page-title-action text-dark border-secondary" onclick="restoreDefaultsPrompt()">
                <i class="fas fa-sync-alt me-1 text-primary"></i> Restore Default Features
            </button>
        </div>
        <div class="text-muted small">
            Managed via Modular Architecture &bull; Rshop CMS Engine
        </div>
    </div>

    <!-- CMS Feature Switchboard Banner -->
    <div class="card border-0 rounded-3 mb-3 p-3 shadow-sm" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: #ffffff;">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h6 class="fw-bold mb-1 text-white d-flex align-items-center gap-2">
                    <i class="fas fa-sliders text-warning"></i> CMS Feature Switchboard
                </h6>
                <p class="small mb-0 text-white-50" style="font-size: 0.82rem;">
                    Activate or deactivate any feature based on your requirements &mdash; toggle E-Commerce (Cart/Checkout), Multi-Vendor Seller System, Coupons, Flash Deals, and more with 1 click.
                </p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1.5 rounded-pill fw-semibold">
                    <i class="fas fa-check-circle me-1"></i> {{ $stats['active'] }} Features Active
                </span>
                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-1.5 rounded-pill fw-semibold">
                    {{ $stats['disabled'] }} Inactive
                </span>
            </div>
        </div>
    </div>

    <!-- Collapsible Upload Box (WordPress Add New Plugin) -->
    <div class="wp-upload-box" id="wpUploadBox">
        <h3>Add Plugins via ZIP file</h3>
        <p>If you have an add-on or module in a <code>.zip</code> format, you may install or update it by uploading it here.</p>
        <form action="{{ route('admin.plugins.upload') }}" method="POST" enctype="multipart/form-data" class="wp-upload-inputs" id="wpUploadForm">
            @csrf
            <input type="file" name="plugin_zip" id="pluginZipInput" class="form-control form-control-sm" accept=".zip" required style="width: auto; max-width: 320px;">
            <button type="submit" class="wp-btn wp-btn-primary" id="btnInstallSubmit">Install Now</button>
            <button type="button" class="wp-btn" onclick="toggleWpUpload()">Cancel</button>
        </form>
    </div>

    <!-- Filter Links -->
    <ul class="wp-subsubsub">
        <li>
            <a href="javascript:void(0)" class="current" onclick="filterWpList('all', this)">
                All <span class="count">({{ $stats['total'] }})</span>
            </a>
            <span class="separator">|</span>
        </li>
        <li>
            <a href="javascript:void(0)" onclick="filterWpList('active', this)">
                Active <span class="count">({{ $stats['active'] }})</span>
            </a>
            <span class="separator">|</span>
        </li>
        <li>
            <a href="javascript:void(0)" onclick="filterWpList('inactive', this)">
                Inactive <span class="count">({{ $stats['disabled'] }})</span>
            </a>
            <span class="separator">|</span>
        </li>
        <li>
            <a href="{{ route('admin.plugins.add') }}" class="fw-semibold">
                <i class="fas fa-store me-1"></i> Browse Add Plugin Library <span class="count">({{ $stats['catalog_total'] ?? $stats['total'] }}@if(!empty($stats['uninstalled'])), {{ $stats['uninstalled'] }} Uninstalled @endif)</span>
            </a>
        </li>
    </ul>

    <!-- Top Tablenav (Bulk Actions + Search) -->
    <form action="{{ route('admin.plugins.bulk-action') }}" method="POST" id="wpBulkForm">
        @csrf
        <div class="wp-tablenav">
            <div class="actions">
                <select name="action" id="bulk-action-top" class="wp-select">
                    <option value="-1">Bulk actions</option>
                    <option value="activate">Activate</option>
                    <option value="deactivate">Deactivate</option>
                    <option value="delete">Delete / Remove</option>
                </select>
                <button type="submit" class="wp-btn">Apply</button>
            </div>

            <div class="actions">
                <input type="search" id="wpSearchInput" class="wp-search-input" placeholder="Search Features & Plugins..." onkeyup="searchWpList()">
            </div>
        </div>

        <!-- WordPress List Table -->
        <table class="wp-table" id="wpPluginsTable">
            <thead>
                <tr>
                    <th class="check-col">
                        <input type="checkbox" id="cb-all-1" onclick="toggleCheckAll(this)">
                    </th>
                    <th style="width: 320px;">Plugin / Feature</th>
                    <th>Description</th>
                </tr>
            </thead>

            <tbody id="wpPluginsList">
                @forelse($pluginList as $plugin)
                    @php
                        $rowStatus = !$plugin['is_installed'] ? 'uninstalled' : ($plugin['is_enabled'] ? 'active' : 'inactive');
                    @endphp
                    <tr class="plugin-entry-row row-{{ $rowStatus }}"
                        id="plugin-row-{{ $plugin['name'] }}"
                        data-status="{{ $rowStatus }}"
                        data-search="{{ strtolower($plugin['title'] . ' ' . $plugin['name'] . ' ' . $plugin['description'] . ' ' . $plugin['category'] . ' ' . $plugin['author']) }}">
                        
                        <th class="check-col">
                            @if($plugin['is_installed'])
                                <input type="checkbox" name="modules[]" value="{{ $plugin['name'] }}" class="wp-item-checkbox">
                            @else
                                <span class="text-muted" style="font-size: 10px;">&bull;</span>
                            @endif
                        </th>

                        <td>
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <div class="plugin-name-title mb-0">
                                    <i class="{{ $plugin['icon'] ?? 'fas fa-plug' }}"></i>
                                    <span>{{ $plugin['title'] }}</span>
                                    @if(in_array($plugin['name'], ['Ecommerce', 'EcommerceCore'], true))
                                        <span class="badge bg-primary text-white ms-2" style="font-size: 10px; font-weight: 700; letter-spacing: 0.5px;"><i class="fas fa-crown me-1"></i> MASTER ENGINE</span>
                                    @endif
                                </div>
                                @if($plugin['is_installed'])
                                <div class="form-check form-switch m-0 ms-2" title="{{ $plugin['is_enabled'] ? 'Click to Deactivate' : 'Click to Activate' }}">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                           id="switch-{{ $plugin['name'] }}"
                                           {{ $plugin['is_enabled'] ? 'checked' : '' }}
                                           onchange="handleSwitchToggle('{{ $plugin['name'] }}', this)"
                                           style="cursor: pointer; width: 2.2em; height: 1.15em;">
                                </div>
                                @endif
                            </div>

                            <div class="wp-row-actions">
                                @if(!$plugin['is_installed'])
                                    <span class="install">
                                        <a href="javascript:void(0)" onclick="installSinglePlugin('{{ $plugin['name'] }}')">
                                            <i class="fas fa-plus-circle me-1"></i> Add / Reinstall Feature
                                        </a>
                                    </span>
                                @elseif($plugin['is_enabled'])
                                    @if(in_array($plugin['name'], ['Ecommerce', 'EcommerceCore'], true))
                                        <span class="deactivate">
                                            <a href="javascript:void(0)" onclick="promptDeactivateEcommerce('{{ $plugin['name'] }}')" class="text-danger fw-semibold">Deactivate</a>
                                        </span>
                                        | <span class="export">
                                            <a href="{{ route('admin.products.export') }}" class="text-success fw-bold">
                                                <i class="fas fa-file-download me-1"></i> 1-Click Export Products (.CSV)
                                            </a>
                                        </span>
                                    @else
                                        <span class="deactivate">
                                            <a href="javascript:void(0)" onclick="toggleSinglePlugin('{{ $plugin['name'] }}')">Deactivate</a>
                                        </span>
                                    @endif
                                    @if($plugin['settings_route'])
                                        | <span class="settings"><a href="{{ $plugin['settings_route'] }}">Settings</a></span>
                                    @endif
                                @else
                                    <span class="activate">
                                        <a href="javascript:void(0)" onclick="toggleSinglePlugin('{{ $plugin['name'] }}')">Activate</a>
                                    </span>
                                    @if(in_array($plugin['name'], ['Ecommerce', 'EcommerceCore'], true))
                                        | <span class="export">
                                            <a href="{{ route('admin.products.export') }}" class="text-primary fw-semibold">
                                                <i class="fas fa-file-download me-1"></i> Export Products (.CSV)
                                            </a>
                                        </span>
                                    @endif
                                    | <span class="delete">
                                        <a href="javascript:void(0)" onclick="deletePluginPrompt('{{ $plugin['name'] }}')">Uninstall / Delete</a>
                                    </span>
                                    @if($plugin['settings_route'])
                                        | <span class="settings"><a href="{{ $plugin['settings_route'] }}">Settings</a></span>
                                    @endif
                                @endif
                            </div>
                        </td>

                        <td>
                            <div class="plugin-desc-text">
                                {{ $plugin['description'] }}
                            </div>
                            <div class="plugin-meta-info">
                                <span class="badge bg-light text-dark border px-2 py-0.5 rounded" style="font-size: 11px;">
                                    {{ $plugin['category'] }}
                                </span>
                                
                                @if(!$plugin['is_installed'])
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-0.5 rounded" style="font-size: 11px;">
                                        Not Installed
                                    </span>
                                @elseif($plugin['is_enabled'])
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5 rounded" style="font-size: 11px;">
                                        <i class="fas fa-check-circle me-1"></i> Active
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-0.5 rounded" style="font-size: 11px;">
                                        <i class="fas fa-pause-circle me-1"></i> Inactive
                                    </span>
                                @endif

                                <span>&bull; Version {{ $plugin['version'] }}</span>
                                <span>&bull; By 
                                    @if($plugin['author_url'])
                                        <a href="{{ $plugin['author_url'] }}" target="_blank">{{ $plugin['author'] }}</a>
                                    @else
                                        {{ $plugin['author'] }}
                                    @endif
                                </span>
                                <span>&bull; Module: <code>{{ $plugin['name'] }}</code></span>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-4 text-muted">
                            No plugins found.
                        </td>
                    </tr>
                @endforelse
            </tbody>

            <tfoot>
                <tr>
                    <th class="check-col">
                        <input type="checkbox" id="cb-all-2" onclick="toggleCheckAll(this)">
                    </th>
                    <th>Plugin / Feature</th>
                    <th>Description</th>
                </tr>
            </tfoot>
        </table>

        <!-- Bottom Tablenav -->
        <div class="wp-tablenav mt-2 mb-4">
            <div class="actions">
                <select name="action2" id="bulk-action-bottom" class="wp-select">
                    <option value="-1">Bulk actions</option>
                    <option value="activate">Activate</option>
                    <option value="deactivate">Deactivate</option>
                    <option value="delete">Delete / Remove</option>
                </select>
                <button type="submit" class="wp-btn">Apply</button>
            </div>
            <div class="text-muted small">
                {{ $stats['total'] }} items &bull; {{ $stats['active'] }} Active
            </div>
        </div>
    </form>

    <!-- Hidden form for deleting single plugin -->
    <form id="singleDeleteForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <!-- Hidden form for installing single plugin -->
    <form id="singleInstallForm" method="POST" style="display: none;">
        @csrf
    </form>

    <!-- Hidden form for restoring all defaults -->
    <form id="restoreDefaultsForm" action="{{ route('admin.plugins.restore') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <!-- Modal: Deactivate Ecommerce & 1-Click Product Backup -->
    <div class="modal fade" id="ecommerceDeactivateModal" tabindex="-1" aria-labelledby="ecommerceDeactivateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header bg-danger text-white py-3 px-4">
                    <h5 class="modal-title fw-bold" id="ecommerceDeactivateModalLabel">
                        <i class="fas fa-exclamation-triangle me-2 text-warning"></i> Deactivate E-Commerce & Backup Products
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-warning border-0 d-flex gap-3 align-items-start rounded-3 p-3 mb-4" style="background: #fff8e6; color: #8a5b00;">
                        <i class="fas fa-info-circle fa-2x mt-1 text-warning"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Warning: Deactivating Master E-Commerce Engine</h6>
                            <p class="mb-2 small">
                                When you deactivate <strong>E-Commerce</strong>, all store capabilities will be turned off across your website. The platform will automatically convert into a <strong>non-commerce CMS</strong> (corporate, services, portfolio, blog).
                            </p>
                            <ul class="mb-0 small ps-3">
                                <li>Storefront products, cart, checkout & buy buttons will be hidden</li>
                                <li>Admin Store & Products menu (Orders, Coupons, Delivery, Sellers) will be suspended</li>
                                <li>Your database products and orders will remain 100% intact and safe</li>
                            </ul>
                        </div>
                    </div>

                    <!-- 1-Click Product Backup Card -->
                    <div class="card border border-2 border-primary-subtle bg-light rounded-3 p-4 mb-3 shadow-sm text-center">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-circle mx-auto mb-3" style="width: 54px; height: 54px;">
                            <i class="fas fa-download fa-lg"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-1">Recommended: Download Products CSV Backup in 1-Click</h5>
                        <p class="text-muted small mb-3">
                            Download a complete backup spreadsheet of all your products right now. If you ever re-activate E-Commerce later or launch another shop with this CMS, you can restore all products in 1-click via Admin &gt; Products &gt; Import CSV.
                        </p>
                        <div class="d-flex justify-content-center">
                            <a href="{{ route('admin.products.export') }}" class="btn btn-success btn-lg px-4 py-2.5 fw-bold shadow-sm" id="btnDownloadBackupModal" onclick="markBackupDownloaded()">
                                <i class="fas fa-file-csv me-2"></i> Download Products Backup (.CSV)
                            </a>
                        </div>
                        <div id="backupDownloadedNotice" class="text-success small fw-semibold mt-2 d-none">
                            <i class="fas fa-check-circle me-1"></i> Product backup CSV downloaded successfully! You may now proceed to deactivate.
                        </div>
                    </div>

                    <p class="text-muted small text-center mb-0">
                        You can re-activate the E-Commerce plugin anytime in 1-click to restore all store features.
                    </p>
                </div>
                <div class="modal-footer bg-light px-4 py-3 d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Keep E-Commerce Active
                    </button>
                    <button type="button" class="btn btn-outline-danger fw-bold px-4" id="btnConfirmDeactivateEcommerce" onclick="executeDeactivateEcommerce()">
                        <i class="fas fa-power-off me-1"></i> Proceed to Deactivate E-Commerce
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    function toggleWpUpload() {
        const box = document.getElementById('wpUploadBox');
        if (box.classList.contains('is-open')) {
            box.classList.remove('is-open');
        } else {
            box.classList.add('is-open');
            box.scrollIntoView({ behavior: 'smooth' });
        }
    }

    document.getElementById('wpUploadForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('btnInstallSubmit');
        btn.textContent = 'Installing...';
        btn.disabled = true;
    });

    function toggleCheckAll(master) {
        document.querySelectorAll('.wp-item-checkbox').forEach(cb => cb.checked = master.checked);
        document.getElementById('cb-all-1').checked = master.checked;
        document.getElementById('cb-all-2').checked = master.checked;
    }

    function filterWpList(status, elem) {
        document.querySelectorAll('.wp-subsubsub a').forEach(a => a.classList.remove('current'));
        elem.classList.add('current');

        const rows = document.querySelectorAll('.plugin-entry-row');
        rows.forEach(r => {
            if (status === 'all' || r.getAttribute('data-status') === status) {
                r.style.display = '';
            } else {
                r.style.display = 'none';
            }
        });
    }

    function searchWpList() {
        const term = document.getElementById('wpSearchInput').value.toLowerCase().trim();
        const rows = document.querySelectorAll('.plugin-entry-row');

        rows.forEach(r => {
            const data = r.getAttribute('data-search');
            if (data.includes(term)) {
                r.style.display = '';
            } else {
                r.style.display = 'none';
            }
        });
    }

    let pendingEcommerceModuleName = 'Ecommerce';

    function handleSwitchToggle(moduleName, checkbox) {
        if (moduleName === 'Ecommerce' || moduleName === 'EcommerceCore') {
            if (!checkbox.checked) {
                // Intercept deactivation of Ecommerce master plugin
                checkbox.checked = true; // maintain visually checked until confirmed
                promptDeactivateEcommerce(moduleName);
                return;
            }
        }
        toggleSinglePlugin(moduleName);
    }

    function promptDeactivateEcommerce(moduleName) {
        pendingEcommerceModuleName = moduleName || 'Ecommerce';
        const modalEl = document.getElementById('ecommerceDeactivateModal');
        if (modalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        } else {
            if (confirm('Deactivating E-Commerce will turn off all store features (Products, Cart, Checkout, Multi-Vendor). Do you want to download a product backup first?')) {
                window.location.href = '{{ route("admin.products.export") }}';
            }
            if (confirm('Proceed to deactivate E-Commerce now?')) {
                toggleSinglePlugin(pendingEcommerceModuleName);
            }
        }
    }

    function markBackupDownloaded() {
        const notice = document.getElementById('backupDownloadedNotice');
        if (notice) {
            notice.classList.remove('d-none');
        }
    }

    function executeDeactivateEcommerce() {
        const btn = document.getElementById('btnConfirmDeactivateEcommerce');
        if (btn) {
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Deactivating...';
            btn.disabled = true;
        }
        toggleSinglePlugin(pendingEcommerceModuleName);
    }

    function toggleSinglePlugin(moduleName) {
        fetch('{{ url("admin/plugins/toggle") }}/' + encodeURIComponent(moduleName), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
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
        })
        .catch(err => {
            console.error(err);
            alert('An error occurred.');
        });
    }

    function installSinglePlugin(moduleName) {
        const form = document.getElementById('singleInstallForm');
        form.action = '{{ url("admin/plugins/install") }}/' + encodeURIComponent(moduleName);
        form.submit();
    }

    function deletePluginPrompt(moduleName) {
        if (moduleName === 'Ecommerce' || moduleName === 'EcommerceCore') {
            if (confirm('Deleting E-Commerce will uninstall the master commerce engine and disable all store features. We strongly advise downloading your product backup first.\n\nClick OK to download products backup (.CSV) now, or Cancel to continue.')) {
                window.location.href = '{{ route("admin.products.export") }}';
            }
        }
        if (confirm('Uninstall "' + moduleName + '" from Installed Plugins?\n\nNote: It will remain safely available in the Add Plugin directory so you can search and reinstall it anytime.')) {
            const form = document.getElementById('singleDeleteForm');
            form.action = '{{ url("admin/plugins") }}/' + encodeURIComponent(moduleName);
            form.submit();
        }
    }

    function restoreDefaultsPrompt() {
        if (confirm('Verify and restore all built-in platform feature modules? Any uninstalled modules will be reinstalled and activated.')) {
            document.getElementById('restoreDefaultsForm').submit();
        }
    }

    document.getElementById('wpBulkForm')?.addEventListener('submit', function(e) {
        const action = document.getElementById('bulk-action-top').value;
        const checked = Array.from(document.querySelectorAll('.wp-item-checkbox:checked')).map(cb => cb.value);

        if (checked.length === 0 || action === '-1') return;

        if (action === 'deactivate' || action === 'delete') {
            const hasEcommerce = checked.includes('Ecommerce') || checked.includes('EcommerceCore');
            if (hasEcommerce) {
                if (confirm('You selected E-Commerce for ' + action + '. This will suspend all store features (Products, Cart, Multi-Vendor, etc.).\n\nWould you like to download your 1-click Products CSV Backup first?')) {
                    window.open('{{ route("admin.products.export") }}', '_blank');
                }
            }
        }
    });

    document.getElementById('bulk-action-bottom')?.addEventListener('change', function() {
        document.getElementById('bulk-action-top').value = this.value;
    });
    document.getElementById('bulk-action-top')?.addEventListener('change', function() {
        document.getElementById('bulk-action-bottom').value = this.value;
    });
</script>
@endsection
