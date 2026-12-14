@extends('admins.layouts.master')
@section('title', 'Dashboard')

@section('content')
@php
    $adminUser = auth('admin')->user();
    $adminName = trim(($adminUser->first_name ?? '') . ' ' . ($adminUser->last_name ?? '')) ?: 'Admin';

    $kpiCards = [
        ['label' => 'Products',   'count' => $stats['products'],   'icon' => 'box',          'accent' => '#2563eb', 'bg' => '#eff6ff', 'url' => route('admin.product.index')],
        ['label' => 'Industries', 'count' => $stats['industries'], 'icon' => 'layers',       'accent' => '#0891b2', 'bg' => '#ecfeff', 'url' => route('admin.industries.index')],
        ['label' => 'Solutions',  'count' => $stats['solutions'],  'icon' => 'check-square', 'accent' => '#7c3aed', 'bg' => '#f5f3ff', 'url' => route('admin.solutions.index')],
        ['label' => 'Services',   'count' => $stats['services'],   'icon' => 'server',       'accent' => '#059669', 'bg' => '#ecfdf5', 'url' => route('admin.service.index')],
        ['label' => 'Brands',     'count' => $stats['brands'],     'icon' => 'award',        'accent' => '#d97706', 'bg' => '#fffbeb', 'url' => route('admin.brand.index')],
        ['label' => 'Inquiries',  'count' => $stats['inquiries'],  'icon' => 'mail',         'accent' => '#dc2626', 'bg' => '#fef2f2', 'url' => route('admin.contactUs.index')],
    ];

    $quickLinks = [
        ['label' => 'Hero Sliders',     'icon' => 'sliders',   'url' => route('admin.slider.index')],
        ['label' => 'Why Choose Us',    'icon' => 'star',      'url' => route('admin.why-it-matter.index')],
        ['label' => 'Partners',         'icon' => 'users',     'url' => route('admin.partner.index')],
        ['label' => 'Gallery',          'icon' => 'image',     'url' => route('admin.gallery.index')],
        ['label' => 'About Us',         'icon' => 'info',      'url' => route('admin.aboutUs.index')],
        ['label' => 'Our Business',     'icon' => 'briefcase', 'url' => route('admin.ourBusiness.index')],
        ['label' => 'Page Banners',     'icon' => 'layout',    'url' => route('admin.banner.index')],
        ['label' => 'Site Settings',    'icon' => 'settings',  'url' => route('admin.siteInfo.index')],
    ];
@endphp

<div class="db-shell">
    {{-- Header Welcome Card --}}
    <div class="db-hero">
        <div>
            <div class="db-hero-kicker">
                <i data-feather="calendar" style="width:13px;height:13px;"></i>
                <span>{{ now()->format('l, d M Y') }}</span>
            </div>
            <h3 class="db-hero-title">Welcome back, {{ $adminName }}</h3>
            <p class="db-hero-sub">Manage your products, solutions, website pages, and customer inquiries from one clean place.</p>
        </div>
        <div class="db-hero-actions">
            <a href="{{ route('admin.product.create') }}" class="btn btn-primary db-btn">
                <i data-feather="plus" style="width:15px;height:15px;"></i> Add Product
            </a>
            <a href="{{ route('admin.contactUs.index') }}" class="btn btn-outline-secondary db-btn">
                <i data-feather="mail" style="width:15px;height:15px;"></i> Inquiries
            </a>
        </div>
    </div>

    {{-- KPI Summary Grid --}}
    <div class="row db-row">
        @foreach ($kpiCards as $card)
            <div class="col-6 col-md-4 col-xl-2 db-col">
                <a href="{{ $card['url'] }}" class="db-kpi">
                    <div class="db-kpi-top">
                        <span class="db-kpi-icon" style="background: {{ $card['bg'] }}; color: {{ $card['accent'] }};">
                            <i data-feather="{{ $card['icon'] }}"></i>
                        </span>
                        <i data-feather="arrow-up-right" class="db-kpi-arrow"></i>
                    </div>
                    <div class="db-kpi-num">{{ number_format($card['count']) }}</div>
                    <div class="db-kpi-label">{{ $card['label'] }}</div>
                </a>
            </div>
        @endforeach
    </div>

    {{-- Quick Links Strip --}}
    <div class="db-panel mb-3">
        <div class="db-quick-wrap">
            <span class="db-quick-title">Quick Access</span>
            <div class="db-quick-list">
                @foreach ($quickLinks as $item)
                    <a href="{{ $item['url'] }}" class="db-quick-chip">
                        <i data-feather="{{ $item['icon'] }}" style="width:14px;height:14px;"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Recent Activity Grid --}}
    <div class="row db-row">
        {{-- Recent Products --}}
        <div class="col-lg-7 db-col">
            <div class="db-panel h-100">
                <div class="db-panel-head">
                    <div>
                        <h5 class="db-panel-title">Recent Products</h5>
                        <span class="db-panel-sub">Latest added catalog items</span>
                    </div>
                    <a href="{{ route('admin.product.index') }}" class="db-panel-link">View all</a>
                </div>
                <div class="table-responsive">
                    <table class="db-clean-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentProducts as $product)
                                <tr>
                                    <td>
                                        <div class="db-prod-cell">
                                            <img src="{{ $product->thumbnail ?: imageNotFound() }}"
                                                 alt="{{ $product->name }}"
                                                 class="db-prod-thumb"
                                                 onerror="this.onerror=null;this.src='{{ imageNotFound() }}';">
                                            <span class="db-prod-name">{{ Str::limit($product->name, 36) }}</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">{{ Str::limit($product->categoryName ?: '—', 22) }}</td>
                                    <td>
                                        <span class="db-pill {{ $product->status === 'Active' ? 'is-active' : 'is-inactive' }}">
                                            {{ $product->status ?? 'Active' }}
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('admin.product.edit', $product->id) }}" class="db-icon-btn" title="Edit">
                                            <i data-feather="edit-2" style="width:14px;height:14px;"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="db-empty">No products added yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Recent Inquiries --}}
        <div class="col-lg-5 db-col">
            <div class="db-panel h-100">
                <div class="db-panel-head">
                    <div>
                        <h5 class="db-panel-title">Recent Inquiries</h5>
                        <span class="db-panel-sub">Latest contact form submissions</span>
                    </div>
                    <a href="{{ route('admin.contactUs.index') }}" class="db-panel-link">View all</a>
                </div>
                <div class="db-inquiry-list">
                    @forelse ($recentInquiries as $inquiry)
                        <div class="db-inquiry-item">
                            <div class="db-inquiry-avatar">
                                {{ strtoupper(substr($inquiry->contact_name ?? 'U', 0, 1)) }}
                            </div>
                            <div class="db-inquiry-body">
                                <div class="db-inquiry-top">
                                    <span class="db-inquiry-name">{{ Str::limit($inquiry->contact_name ?? 'Unknown', 24) }}</span>
                                    <span class="db-inquiry-date">{{ $inquiry->created_at?->format('d M') ?? '' }}</span>
                                </div>
                                <div class="db-inquiry-meta">
                                    {{ Str::limit($inquiry->contact_subject ?: ($inquiry->contact_email ?? '-'), 38) }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="db-empty">No inquiries received yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
.db-shell {
    padding: 4px 4px 16px;
}

/* Hero Card */
.db-hero {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    background: #ffffff;
    border: 1px solid #e6ebf1;
    border-left: 4px solid var(--brand-primary, #F28E2C);
    border-radius: 0;
    padding: 20px 24px;
    margin-bottom: 18px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
}
.db-hero-kicker {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 500;
    color: #64748b;
    margin-bottom: 6px;
}
.db-hero-title {
    font-size: 20px;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 4px;
}
.db-hero-sub {
    font-size: 13px;
    color: #64748b;
    margin: 0;
}
.db-hero-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.db-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border-radius: 0 !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    padding: 9px 16px !important;
}

/* Grid helpers */
.db-row {
    margin-left: -8px;
    margin-right: -8px;
}
.db-col {
    padding-left: 8px;
    padding-right: 8px;
    margin-bottom: 16px;
}

/* KPI Cards */
.db-kpi {
    display: block;
    background: #ffffff;
    border: 1px solid #e6ebf1;
    border-radius: 0;
    padding: 16px;
    text-decoration: none !important;
    box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03);
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
    height: 100%;
}
.db-kpi:hover {
    transform: translateY(-2px);
    border-color: #cbd5e1;
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
}
.db-kpi-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
}
.db-kpi-icon {
    width: 38px;
    height: 38px;
    border-radius: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.db-kpi-icon svg {
    width: 18px;
    height: 18px;
}
.db-kpi-arrow {
    width: 15px;
    height: 15px;
    color: #94a3b8;
    transition: transform 0.18s ease, color 0.18s ease;
}
.db-kpi:hover .db-kpi-arrow {
    color: #334155;
    transform: translate(2px, -2px);
}
.db-kpi-num {
    font-size: 24px;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.1;
    margin-bottom: 4px;
}
.db-kpi-label {
    font-size: 12px;
    font-weight: 500;
    color: #64748b;
}

/* Panels */
.db-panel {
    background: #ffffff;
    border: 1px solid #e6ebf1;
    border-radius: 0;
    box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03);
    overflow: hidden;
}
.db-panel-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 15px 18px;
    border-bottom: 1px solid #f1f5f9;
}
.db-panel-title {
    font-size: 15px;
    font-weight: 600;
    color: #0f172a;
    margin: 0;
}
.db-panel-sub {
    font-size: 12px;
    color: #94a3b8;
}
.db-panel-link {
    font-size: 12px;
    font-weight: 600;
    color: var(--brand-primary, #F28E2C);
    text-decoration: none;
}
.db-panel-link:hover {
    color: #1d4ed8;
    text-decoration: underline;
}

/* Quick Access */
.db-quick-wrap {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 12px 18px;
    flex-wrap: wrap;
}
.db-quick-title {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #64748b;
    white-space: nowrap;
}
.db-quick-list {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}
.db-quick-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 0;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #334155 !important;
    font-size: 12px;
    font-weight: 500;
    text-decoration: none !important;
    transition: background-color 0.15s ease, border-color 0.15s ease;
}
.db-quick-chip:hover {
    background: #eff6ff;
    border-color: #bfdbfe;
    color: #1e40af !important;
}

/* Clean Table */
.db-clean-table {
    width: 100%;
    border-collapse: collapse;
}
.db-clean-table thead th {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
    background: #f8fafc;
    padding: 10px 18px;
    border-bottom: 1px solid #f1f5f9;
}
.db-clean-table tbody td {
    padding: 11px 18px;
    font-size: 13px;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}
.db-clean-table tbody tr:last-child td {
    border-bottom: none;
}
.db-clean-table tbody tr:hover td {
    background: #f8fafc;
}
.db-prod-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}
.db-prod-thumb {
    width: 36px;
    height: 36px;
    border-radius: 0;
    object-fit: cover;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    flex-shrink: 0;
}
.db-prod-name {
    font-weight: 500;
    color: #0f172a;
}
.db-pill {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 0;
    font-size: 11px;
    font-weight: 600;
}
.db-pill.is-active {
    background: #ecfdf5;
    color: #047857;
}
.db-pill.is-inactive {
    background: #f1f5f9;
    color: #64748b;
}
.db-icon-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 0;
    color: #475569 !important;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    transition: all 0.15s ease;
}
.db-icon-btn:hover {
    background: #2563eb;
    border-color: #2563eb;
    color: #ffffff !important;
}

/* Inquiries */
.db-inquiry-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 18px;
    border-bottom: 1px solid #f1f5f9;
}
.db-inquiry-item:last-child {
    border-bottom: none;
}
.db-inquiry-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #eff6ff;
    color: #1d4ed8;
    font-size: 13px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.db-inquiry-body {
    flex: 1;
    min-width: 0;
}
.db-inquiry-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}
.db-inquiry-name {
    font-size: 13px;
    font-weight: 600;
    color: #0f172a;
}
.db-inquiry-date {
    font-size: 11px;
    color: #94a3b8;
    white-space: nowrap;
}
.db-inquiry-meta {
    font-size: 12px;
    color: #64748b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.db-empty {
    text-align: center;
    padding: 28px 16px;
    color: #94a3b8;
    font-size: 13px;
}
</style>
@endpush
