@php
    $menus = App\Models\Module::with([
        'childrens' => function ($query) {
            $query->where('status', 'Active')->whereNull('deleted_at')->orderBy('sorting', 'asc');
        },
    ])
        ->whereNull('deleted_at')
        ->where('status', 'Active')
        ->whereNull('parent_id')
        ->orderBy('sorting', 'asc')
        ->select('id', 'name', 'icon', 'route', 'permission_name')
        ->get();

    $sections = [
        'Home Page' => [
            'routes' => ['admin.slider.index', 'admin.why-it-matter.index', 'admin.partner.index', 'admin.homeFaq.index'],
            'names' => [],
            'include_gallery' => true,
        ],
        'About Page' => [
            'routes' => ['admin.aboutUs.index'],
            'names' => [],
        ],
        'Products Page' => [
            'routes' => ['admin.brand.index'],
            'names' => ['Products'],
        ],
        'Industries & Solutions' => [
            'routes' => [],
            'names' => ['Industries', 'Solutions'],
        ],
        'Blog & Services' => [
            'routes' => ['admin.blog.index', 'admin.service.index', 'admin.faq.index'],
            'names' => [],
        ],
        'Other Pages & Inquiries' => [
            'routes' => ['admin.banner.index', 'admin.legal_pages.index', 'admin.contactUs.index'],
            'names' => [],
        ],
        'Site & Access Settings' => [
            'routes' => ['admin.siteInfo.index', 'admin.admin.index', 'admin.role.index'],
            'names' => [],
        ],
    ];

    $assignedIds = [];
@endphp
<style>
    .main-menu.menu-dark {
        background: var(--brand-dark, #14171A) !important;
    }
    .main-menu.menu-dark .navigation {
        background: transparent !important;
    }
    .main-menu .navbar-header {
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        margin-bottom: 0.4rem;
    }
    .main-menu .navigation .navigation-header {
        margin: 1rem 1rem 0.3rem !important;
        padding: 0.55rem 0.65rem 0.25rem !important;
        font-size: 0.7rem !important;
        font-weight: 700 !important;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: rgba(203, 213, 225, 0.55) !important;
        border-top: 1px solid rgba(255, 255, 255, 0.07);
    }
    .main-menu .navigation .navigation-header:first-of-type {
        margin-top: 0.65rem !important;
        border-top: none;
    }
    .main-menu.menu-dark .navigation > li > a {
        margin: 2px 12px !important;
        padding: 8px 12px !important;
        font-size: 13.5px !important;
        border-radius: 0 !important;
        color: #cbd5e1 !important;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .main-menu.menu-dark .navigation > li > a svg {
        width: 17px !important;
        height: 17px !important;
    }
    .main-menu.menu-dark .navigation > li > a:hover {
        background: rgba(255, 255, 255, 0.07) !important;
        color: #ffffff !important;
    }
    .main-menu.menu-dark .navigation > li.active > a {
        background: var(--brand-primary, #F28E2C) !important;
        box-shadow: none !important;
        color: var(--brand-dark, #14171A) !important;
        font-weight: 600 !important;
    }
    .main-menu.menu-dark .navigation > li.active > a svg {
        color: var(--brand-dark, #14171A) !important;
    }
    .main-menu.menu-dark .navigation > li ul li > a {
        margin: 1px 12px !important;
        font-size: 12.5px !important;
        border-radius: 0 !important;
        color: #cbd5e1 !important;
    }
    .main-menu.menu-dark .navigation > li ul .active > a {
        background: var(--brand-primary, #F28E2C) !important;
        color: var(--brand-dark, #14171A) !important;
        font-weight: 600 !important;
        box-shadow: none !important;
    }
    .main-menu .shadow-bottom {
        display: none !important;
        background: transparent !important;
    }
</style>
<div class="main-menu menu-fixed menu-accordion menu-shadow menu-dark" data-scroll-to-active="true">
    <div class="navbar-header">
        <ul class="nav navbar-nav flex-row">
            <li class="nav-item m-auto"><a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                    <span class="brand-logo">
                        @if(!empty($siteInfo?->logo))
                            <img src="{{ asset($siteInfo->logo) }}" alt="{{ $siteInfo->name ?? config('app.name') }}">
                        @else
                            <span style="color:#fff;font-weight:700;font-size:15px;">{{ config('app.name') }}</span>
                        @endif
                    </span>
                </a></li>
        </ul>
    </div>
    <div class="shadow-bottom"></div>
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
            <li class="nav-item {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('admin.dashboard') }}">
                    <i data-feather='home'></i>
                    <span class="menu-title text-truncate">Dashboard</span>
                </a>
            </li>

            @foreach ($sections as $sectionTitle => $criteria)
                @php
                    $sectionMenus = $menus->filter(function ($m) use ($criteria) {
                        return in_array($m->route, $criteria['routes'], true)
                            || in_array($m->name, $criteria['names'], true);
                    });
                    foreach ($sectionMenus as $sm) {
                        $assignedIds[] = $sm->id;
                    }
                    $hasGallery = !empty($criteria['include_gallery']);
                @endphp

                @if ($sectionMenus->count() > 0 || $hasGallery)
                    <li class="navigation-header">
                        <span>{{ $sectionTitle }}</span>
                        <i data-feather="more-horizontal"></i>
                    </li>

                    @foreach ($sectionMenus as $menu)
                        @if ($hasGallery && $menu->route === 'admin.why-it-matter.index')
                            <li class="nav-item {{ Route::is('admin.aboutUs.*') && request('type') === 'Home About' ? 'active' : '' }}">
                                <a class="d-flex align-items-center" href="{{ route('admin.aboutUs.index', ['type' => 'Home About']) }}">
                                    <i data-feather='file-text'></i>
                                    <span class="menu-title text-truncate">Home About</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Route::is('admin.home-industries.*') ? 'active' : '' }}">
                                <a class="d-flex align-items-center" href="{{ route('admin.home-industries.index') }}">
                                    <i data-feather="layers"></i>
                                    <span class="menu-title text-truncate">Home Industries</span>
                                </a>
                            </li>
                        @endif
                        @php
                            $hasChild = $menu->childrens->count() > 0;
                            if (!$hasChild && !is_null($menu->route) && !\Illuminate\Support\Facades\Route::has($menu->route)) {
                                continue;
                            }
                            $isAboutUsLink = $menu->route === 'admin.aboutUs.index';
                            $isParentActive = $hasChild
                                ? (isChildMenuActive($menu->childrens)
                                    || ($menu->name === 'Industries' && Route::is('admin.industry.category.sub.*'))
                                    || ($menu->name === 'Solutions' && Route::is('admin.solution.category.sub.*')))
                                : ($isAboutUsLink
                                    ? (Route::is('admin.aboutUs.*') && request('type') !== 'Home About')
                                    : (getActiveMenuClass($menu->route) === 'active'));
                        @endphp
                        <li class="nav-item @if ($hasChild && $isParentActive) sidebar-group-active open @elseif(!$hasChild && $isParentActive) active @endif">
                            <a class="d-flex align-items-center"
                                href="{{ (!$hasChild && !is_null($menu->route)) ? route($menu->route) : '#' }}">
                                @if (!is_null($menu->icon))
                                    <i data-feather="{{ $menu->icon }}"></i>
                                @endif
                                <span class="menu-title text-truncate"
                                    data-i18n="{{ $menu->name }}">{{ $menu->name }}</span>
                            </a>
                            @if ($hasChild)
                                <ul class="menu-content">
                                    @foreach ($menu->childrens as $childMenu)
                                        @continue(!is_null($childMenu->route) && !\Illuminate\Support\Facades\Route::has($childMenu->route))
                                        <li class="{{ getActiveMenuClass($childMenu->route) }}">
                                            <a class="d-flex align-items-center"
                                                href="{{ !is_null($childMenu->route) ? route($childMenu->route) : '#' }}">
                                                @if (!is_null($childMenu->icon))
                                                    <i data-feather="{{ $childMenu->icon }}"></i>
                                                @endif
                                                <span class="menu-item text-truncate"
                                                    data-i18n="{{ $childMenu->name }}">{{ $childMenu->name }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                    @if ($menu->name === 'Industries')
                                        <li class="{{ Route::is('admin.industry.category.sub.*') ? 'active' : '' }}">
                                            <a class="d-flex align-items-center" href="{{ route('admin.industry.category.sub.index') }}">
                                                <i data-feather="circle"></i>
                                                <span class="menu-item text-truncate">Sub Category</span>
                                            </a>
                                        </li>
                                    @elseif ($menu->name === 'Solutions')
                                        <li class="{{ Route::is('admin.solution.category.sub.*') ? 'active' : '' }}">
                                            <a class="d-flex align-items-center" href="{{ route('admin.solution.category.sub.index') }}">
                                                <i data-feather="circle"></i>
                                                <span class="menu-item text-truncate">Sub Category</span>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            @endif
                        </li>
                        @if ($hasGallery && $menu->route === 'admin.why-it-matter.index')
                            <li class="nav-item {{ Route::is('admin.home-stats.*') ? 'active' : '' }}">
                                <a class="d-flex align-items-center" href="{{ route('admin.home-stats.index') }}">
                                    <i data-feather="bar-chart-2"></i>
                                    <span class="menu-title text-truncate">Home Statistics</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Route::is('admin.gallery.*') ? 'active' : '' }}">
                                <a class="d-flex align-items-center" href="{{ route('admin.gallery.index') }}">
                                    <i data-feather='image'></i>
                                    <span class="menu-title text-truncate">Portfolio / Gallery</span>
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @php
                $extraMenus = $menus->whereNotIn('id', $assignedIds);
            @endphp
            @if ($extraMenus->count() > 0)
                <li class="navigation-header">
                    <span>Other Modules</span>
                    <i data-feather="more-horizontal"></i>
                </li>
                @foreach ($extraMenus as $menu)
                    @php
                        $hasChild = $menu->childrens->count() > 0;
                        if (!$hasChild && !is_null($menu->route) && !\Illuminate\Support\Facades\Route::has($menu->route)) {
                            continue;
                        }
                        $isParentActive = $hasChild
                            ? isChildMenuActive($menu->childrens)
                            : (getActiveMenuClass($menu->route) === 'active');
                    @endphp
                    <li class="nav-item @if ($hasChild && $isParentActive) sidebar-group-active open @elseif(!$hasChild && $isParentActive) active @endif">
                        <a class="d-flex align-items-center"
                            href="{{ (!$hasChild && !is_null($menu->route)) ? route($menu->route) : '#' }}">
                            @if (!is_null($menu->icon))
                                <i data-feather="{{ $menu->icon }}"></i>
                            @endif
                            <span class="menu-title text-truncate">{{ $menu->name }}</span>
                        </a>
                        @if ($hasChild)
                            <ul class="menu-content">
                                @foreach ($menu->childrens as $childMenu)
                                    <li class="{{ getActiveMenuClass($childMenu->route) }}">
                                        <a class="d-flex align-items-center"
                                            href="{{ !is_null($childMenu->route) ? route($childMenu->route) : '#' }}">
                                            @if (!is_null($childMenu->icon))
                                                <i data-feather="{{ $childMenu->icon }}"></i>
                                            @endif
                                            <span class="menu-item text-truncate">{{ $childMenu->name }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            @endif
        </ul>
    </div>
</div>
