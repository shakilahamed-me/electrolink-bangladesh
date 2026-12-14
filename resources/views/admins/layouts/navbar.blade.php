<nav class="header-navbar navbar navbar-expand-lg floating-nav navbar-light navbar-shadow py-0">
    <div class="container-fluid d-flex align-items-center justify-content-between px-2">
        <!-- Left: Sidebar Toggle, Page Title & Optional Search Bar -->
        <div class="d-flex align-items-center flex-wrap" id="navbar-left-area" style="gap: 14px; flex: 1; min-width: 0;">
            <ul class="nav navbar-nav d-xl-none">
                <li class="nav-item">
                    <a class="nav-link menu-toggle" href="javascript:void(0);">
                        <i class="ficon" data-feather="menu"></i>
                    </a>
                </li>
            </ul>
            <span class="navbar-page-title d-none d-sm-inline-block">@yield('title', 'Dashboard')</span>
            @hasSection('navbar_search')
                <div class="navbar-search-slot d-flex align-items-center">
                    @yield('navbar_search')
                </div>
            @endif
        </div>

        <!-- Right: Visit Website + Admin Profile -->
        <ul class="nav navbar-nav align-items-center ml-auto">
            <li class="nav-item mr-1">
                <a class="btn btn-sm btn-outline-primary navbar-site-btn" href="{{ route('home') }}" target="_blank" rel="noopener">
                    <i data-feather="external-link" style="width:13px;height:13px;"></i>
                    <span class="d-none d-sm-inline ml-25">Visit Site</span>
                </a>
            </li>

            <li class="nav-item dropdown dropdown-user">
                @php
                    $admin = Auth::guard('admin')->user();
                @endphp

                <a class="nav-link dropdown-toggle dropdown-user-link d-flex align-items-center" id="dropdown-user" href="#"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <div class="user-nav d-none d-sm-flex flex-column text-right mr-1">
                        <span class="user-name font-weight-bolder">{{ $admin->first_name }} {{ $admin->last_name }}</span>
                        <span class="user-status">Administrator</span>
                    </div>
                    <span class="avatar">
                        <img class="round"
                            src="{{ $admin->photo ?: imageNotFound() }}"
                            onerror="this.onerror=null;this.src='{{ imageNotFound() }}';"
                            alt="admin-avatar" height="38" width="38">
                        <span class="avatar-status-online"></span>
                    </span>
                </a>

                <div class="dropdown-menu dropdown-menu-right extra-width" aria-labelledby="dropdown-user">
                    <a class="dropdown-item" href="{{ route('admin.profile.details') }}">
                        <i class="mr-50" data-feather="user"></i> Profile
                    </a>
                    <a class="dropdown-item btn_modal" href="{{ route('admin.profile.password.form') }}">
                        <i class="mr-50" data-feather="lock"></i> Change Password
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-danger" href="{{ route('admin.logout') }}">
                        <i class="mr-50" data-feather="power"></i> Logout
                    </a>
                </div>
            </li>
        </ul>
    </div>
</nav>
