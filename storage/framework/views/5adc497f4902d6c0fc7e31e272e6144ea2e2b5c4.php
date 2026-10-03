<style>
    .extra-width {
        min-width: 220px !important;
    }

    .header-navbar.floating-nav {
        margin-top: 5px;
    }

    .navbar-user .user-name {
        display: block;
        font-weight: 600;
    }

    .navbar-user .user-status {
        font-size: 0.8rem;
        color: #ccc;
    }

    .dropdown-user {
        padding: 10px 8px;
    }

    /* ✅ White nav link */
    .nav-link {
        color: #000 !important;
    }

    /* ✅ White moon icon */
    .nav-link-style svg {
        width: 26px !important;
        height: 26px !important;
    }

    /* ✅ Hover effect with background */
    .nav-link-style:hover {
        background-color: rgba(20, 16, 16, 0.1);
        border-radius: 6px;
        transition: background-color 0.3s ease;
    }
</style>


<nav class="header-navbar navbar navbar-expand-lg floating-nav navbar-dark navbar-shadow py-0">
    <div class="container-fluid d-flex align-items-center justify-content-between px-2">

        <!-- Left Side: Toggle Menu (Mobile) -->
        <div class="d-flex align-items-center">
            <ul class="nav navbar-nav">
                <li class="nav-item">
                    <a class="nav-link menu-toggle" href="javascript:void(0);">
                        <i class="ficon" data-feather="menu"></i>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Right Side: Theme Toggle + Profile -->
        <ul class="nav navbar-nav align-items-center ml-auto">

            <!-- Dark/Light Theme Toggle -->
            <li class="nav-item d-none d-lg-block">
                <a class="nav-link nav-link-style" id="theme_btn" title="Toggle Theme">
                    <i class="ficon" data-feather="moon"></i>
                </a>
            </li>

            <!-- Admin Dropdown -->
            <li class="nav-item dropdown dropdown-user bg-light ml-1">
                <?php
                    $admin = Auth::guard('admin')->user();
                ?>

                <a class="nav-link dropdown-toggle d-flex align-items-center" id="dropdown-user" href="#"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                    <div class="avatar mr-1">
                        <img class="round"
                            src="<?php echo e($admin->photo ? asset($admin->photo) : asset('default-avatar.png')); ?>"
                            alt="admin-avatar" height="40" width="40">
                    </div>

                    <div class="navbar-user d-none d-sm-block">
                        <span class="user-name"><?php echo e($admin->first_name); ?> <?php echo e($admin->last_name); ?></span>
                        <span class="user-status">Admin</span>
                    </div>
                </a>

                <div class="dropdown-menu dropdown-menu-right extra-width shadow" aria-labelledby="dropdown-user">
                    <a class="dropdown-item" href="<?php echo e(route('admin.profile.details')); ?>">
                        <i class="mr-50" data-feather='user'></i> Profile
                    </a>

                    <a class="dropdown-item btn_modal" href="javascript:void(0);">
                        <i class="mr-50" data-feather='lock'></i> Change Password
                    </a>

                    <a class="dropdown-item" href="<?php echo e(route('admin.logout')); ?>">
                        <i class="mr-50" data-feather="power"></i> Logout
                    </a>
                </div>
            </li>
        </ul>

    </div>
</nav>


<?php /**PATH /home/uniqtahg/public_html/resources/views/admins/layouts/navbar.blade.php ENDPATH**/ ?>