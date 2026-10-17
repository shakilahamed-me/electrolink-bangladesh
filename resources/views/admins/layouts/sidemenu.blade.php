@php
    $menus = App\Models\Module::with([
        'childrens' => function ($query) {
            $query->where('status', 'Active')->whereNull('deleted_at');
        },
    ])
        ->whereNull('deleted_at')
        ->where('status', 'Active')
        ->whereNull('parent_id')
        ->orderBy('sorting', 'asc')
        ->select('id', 'name', 'icon', 'route', 'permission_name')
        ->get();

@endphp
<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow menu-dark" data-scroll-to-active="true">
    <div class="navbar-header">
        <ul class="nav navbar-nav flex-row">
            <li class="nav-item m-auto"><a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                    <span class="brand-logo">
                        <img src="{{ $siteInfo->logo }}" alt="{{ $siteInfo->name ?? null }}">
                    </span>
                </a></li>
        </ul>
    </div>
    <div class="shadow-bottom"></div>
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
            <li class="nav-item ">
                <a class="d-flex align-items-center" href="{{ route('admin.dashboard') }}">
                    <i data-feather='home'></i>
                    <span class="menu-title text-truncate">Dashboard</span>
                </a>
            </li>
            <li class="nav-item {{ Route::is('admin.gallery.*') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('admin.gallery.index') }}">
                    <i data-feather='image'></i>
                    <span class="menu-title text-truncate">Gallery</span>
                </a>
            </li>
            @foreach ($menus as $key => $menu)
                @php
                    $hasChild = $menu->childrens->count() > 0;
                @endphp

                @php
                    $isParentActive = false;
                    if ($hasChild) {
                        $isParentActive = isChildMenuActive($menu->childrens);
                    } else {
                        $isParentActive = (getActiveMenuClass($menu->route) === 'active');
                    }
                @endphp

                <li class="nav-item @if ($hasChild && $isParentActive) sidebar-group-active open @elseif(!$hasChild && $isParentActive) active @endif">
                    <a class="d-flex align-items-center"
                        href="@php echo (!$hasChild && !is_null($menu->route)) ? route($menu->route):'#' @endphp">
                        @if (!is_null($menu->icon))
                            <i data-feather="{{ $menu->icon }}"></i>
                        @endif
                        <span class="menu-title text-truncate"
                            data-i18n="{{ $menu->name }}">{{ $menu->name }}</span>
                    </a>
                    @if ($hasChild)
                        <ul class="menu-content">
                            @foreach ($menu->childrens as $key => $childMenu)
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
                        </ul>
                    @endif
                </li>
            @endforeach

        </ul>
    </div>
</div>
