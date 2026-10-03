<?php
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

?>
<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow menu-dark" data-scroll-to-active="true">
    <div class="navbar-header">
        <ul class="nav navbar-nav flex-row">
            <li class="nav-item m-auto"><a class="navbar-brand" href="<?php echo e(route('admin.dashboard')); ?>">
                    <span class="brand-logo">
                        <img src="<?php echo e($siteInfo->logo); ?>" alt="<?php echo e($siteInfo->name ?? null); ?>">
                    </span>
                </a></li>
        </ul>
    </div>
    <div class="shadow-bottom"></div>
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
            <li class="nav-item ">
                <a class="d-flex align-items-center" href="<?php echo e(route('admin.dashboard')); ?>">
                    <i data-feather='home'></i>
                    <span class="menu-title text-truncate">Dashboard</span>
                </a>

            </li>
            <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $hasChild = $menu->childrens->count() > 0;
                ?>

                <li class="nav-item <?php if($hasChild): ?> getActiveMenuClass($menu->route) <?php endif; ?>">
                    <a class="d-flex align-items-center"
                        href="<?php echo (!$hasChild && !is_null($menu->route)) ? route($menu->route):'#' ?>">
                        <?php if(!is_null($menu->icon)): ?>
                            <i data-feather="<?php echo e($menu->icon); ?>"></i>
                        <?php endif; ?>
                        <span class="menu-title text-truncate"
                            data-i18n="<?php echo e($menu->name); ?>"><?php echo e($menu->name); ?></span>
                    </a>
                    <?php if($hasChild): ?>
                        <ul class="menu-content">
                            <?php $__currentLoopData = $menu->childrens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $childMenu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="<?php echo e(getActiveMenuClass($childMenu->route)); ?>">
                                    <a class="d-flex align-items-center"
                                        href="<?php echo e(!is_null($childMenu->route) ? route($childMenu->route) : '#'); ?>">
                                        <?php if(!is_null($childMenu->icon)): ?>
                                            <i data-feather="<?php echo e($childMenu->icon); ?>"></i>
                                        <?php endif; ?>
                                        <span class="menu-item text-truncate"
                                            data-i18n="<?php echo e($childMenu->name); ?>"><?php echo e($childMenu->name); ?></span>
                                    </a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </ul>
    </div>
</div>
<?php /**PATH /home/uniqtahg/public_html/resources/views/admins/layouts/sidemenu.blade.php ENDPATH**/ ?>