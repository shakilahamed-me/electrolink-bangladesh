<?php
    $parentCategories = App\Models\Category::whereNull('deleted_at')
        ->where('status', 'Active')
        ->where('type', 'Main')
        ->orderBy('sorting', 'asc')
        ->get();

    $focusAreas = App\Models\Service::whereNull('deleted_at')
        ->where('status', 'Active')
        ->orderBy('sorting', 'asc')
        ->get();

    $activitesList = App\Models\Blog::whereNull('deleted_at')
        ->where('status', 'Active')
        ->where('type', 'Blog')
        ->orderBy('created_at', 'desc')
        ->get();

    $projectList = App\Models\Blog::whereNull('deleted_at')
        ->where('status', 'Active')
        ->where('type', 'Projects')
        ->orderBy('created_at', 'desc')
        ->get();

?>


<header class="header-area header-one transparent-header">
    <div class="container">
        <!--====  Header Navigation  ===-->
        <div class="header-navigation">
            <!--====  Header Nav Inner  ===-->
            <div class="nav-inner-menu">
                <!--====  Primary Menu  ===-->
                <div class="primary-menu">
                    <!--====  Site Branding  ===-->
                    <div class="site-branding">
                        <a href="<?php echo e(route('home')); ?>" class="brand-logo"><img src="<?php echo e(asset($siteInfo->logo)); ?>"
                                alt="<?php echo e($siteInfo->name); ?>">
                            
                        </a>
                    </div>
                    <!--=== Theme Main Menu ===-->
                    <div class="theme-nav-menu">
                        <!-- Theme Menu Top -->
                        <div class="theme-menu-top d-flex justify-content-between d-block d-xl-none mb-4">
                            <div class="site-branding text-center">
                                <a href="<?php echo e(route('home')); ?>" class="brand-logo"><img src="<?php echo e(asset($siteInfo->logo)); ?>"
                                        alt="<?php echo e($siteInfo->name); ?>"></a>
                            </div>
                        </div>
                        <!--=== Main Menu ===-->
                        <nav class="main-menu">
                            <ul>
                                <li class="menu-item"><a href="<?php echo e(route('aboutUs')); ?>">About</a></li>

                                
                                <?php
                                    $productModule = App\Models\Category::where('module', 'Product')->where('type', 'Main')->whereNull('deleted_at')->where('status', 'Active')->with(['subCategories.childCategories'])->orderBy('sorting', 'asc')->get();
                                ?>
                                <li class="menu-item has-mega-menu">
                                    <a href="<?php echo e(route('products')); ?>">Products <i class="far fa-angle-down ms-1" style="font-size:12px;"></i></a>
                                    <div class="mega-menu">
                                        <div class="row w-100 m-0">
                                            <?php $__currentLoopData = $productModule; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $main): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="col-lg-3 col-md-4 mega-menu-item">
                                                    <div class="mega-menu-title-wrap">
                                                        <a href="<?php echo e(url($main->slug)); ?>" class="mega-menu-title"><?php echo e($main->name); ?></a>
                                                        <?php if($main->subCategories->count() > 0): ?>
                                                            <div class="mega-menu-toggle"><i class="fas fa-chevron-down"></i></div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if($main->subCategories->count() > 0): ?>
                                                    <ul class="mega-menu-list">
                                                        <?php $__currentLoopData = $main->subCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <li>
                                                                <a href="<?php echo e(url($sub->slug)); ?>" class="sub-cat-link"><?php echo e($sub->name); ?></a>
                                                                <?php if($sub->childCategories->count() > 0): ?>
                                                                    <ul class="mega-child-list">
                                                                        <?php $__currentLoopData = $sub->childCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                            <li><a href="<?php echo e(url($child->slug)); ?>" class="child-cat-link"><?php echo e($child->name); ?></a></li>
                                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                    </ul>
                                                                <?php endif; ?>
                                                            </li>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </ul>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                </li>

                                
                                <?php
                                    $industryModule = App\Models\Category::where('module', 'Industry')->where('type', 'Main')->whereNull('deleted_at')->where('status', 'Active')->with(['industries' => function($q) { $q->whereNull('deleted_at')->where('status', 'Active'); }])->orderBy('sorting', 'asc')->get();
                                ?>
                                <li class="menu-item has-mega-menu">
                                    <a href="<?php echo e(route('industries')); ?>">Industries <i class="far fa-angle-down ms-1" style="font-size:12px;"></i></a>
                                    <div class="mega-menu">
                                        <div class="row w-100 m-0">
                                            <?php $__currentLoopData = $industryModule; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $main): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="col-lg-3 col-md-4 mega-menu-item">
                                                    <div class="mega-menu-title-wrap">
                                                        <a href="<?php echo e(url($main->slug)); ?>" class="mega-menu-title"><?php echo e($main->name); ?></a>
                                                        <?php if($main->industries->count() > 0): ?>
                                                            <div class="mega-menu-toggle"><i class="fas fa-chevron-down"></i></div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if($main->industries->count() > 0): ?>
                                                    <ul class="mega-menu-list">
                                                        <?php $__currentLoopData = $main->industries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $industry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <li>
                                                                <a href="<?php echo e(url($industry->slug)); ?>" class="sub-cat-link"><?php echo e($industry->title); ?></a>
                                                            </li>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </ul>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                </li>

                                
                                <?php
                                    $solutionModule = App\Models\Category::where('module', 'Solution')->where('type', 'Main')->whereNull('deleted_at')->where('status', 'Active')->with(['solutions' => function($q) { $q->whereNull('deleted_at')->where('status', 'Active'); }])->orderBy('sorting', 'asc')->get();
                                ?>
                                <li class="menu-item has-mega-menu">
                                    <a href="<?php echo e(route('solutions')); ?>">Solutions <i class="far fa-angle-down ms-1" style="font-size:12px;"></i></a>
                                    <div class="mega-menu">
                                        <div class="row w-100 m-0">
                                            <?php $__currentLoopData = $solutionModule; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $main): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="col-lg-3 col-md-4 mega-menu-item">
                                                    <div class="mega-menu-title-wrap">
                                                        <a href="<?php echo e(url($main->slug)); ?>" class="mega-menu-title"><?php echo e($main->name); ?></a>
                                                        <?php if($main->solutions->count() > 0): ?>
                                                            <div class="mega-menu-toggle"><i class="fas fa-chevron-down"></i></div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if($main->solutions->count() > 0): ?>
                                                    <ul class="mega-menu-list">
                                                        <?php $__currentLoopData = $main->solutions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $solution): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <li>
                                                                <a href="<?php echo e(url($solution->slug)); ?>" class="sub-cat-link"><?php echo e($solution->title); ?></a>
                                                            </li>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </ul>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                </li>

                                
                                <?php
                                    $resourceModule = App\Models\Category::where('module', 'Resource')->where('type', 'Main')->whereNull('deleted_at')->where('status', 'Active')->with(['blogs' => function($q) { $q->whereNull('deleted_at')->where('status', 'Active')->where('type', 'Blog'); }])->orderBy('sorting', 'asc')->get();
                                ?>
                                <li class="menu-item has-mega-menu">
                                    <a href="<?php echo e(route('resources')); ?>">Resources <i class="far fa-angle-down ms-1" style="font-size:12px;"></i></a>
                                    <?php if($resourceModule->count() > 0): ?>
                                    <div class="mega-menu">
                                        <div class="row w-100 m-0">
                                            <?php $__currentLoopData = $resourceModule; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $main): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="col-lg-3 col-md-4 mega-menu-item">
                                                    <div class="mega-menu-title-wrap">
                                                        <a href="<?php echo e(url($main->slug)); ?>" class="mega-menu-title"><?php echo e($main->name); ?></a>
                                                        <?php if($main->blogs->count() > 0): ?>
                                                            <div class="mega-menu-toggle"><i class="fas fa-chevron-down"></i></div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if($main->blogs->count() > 0): ?>
                                                    <ul class="mega-menu-list">
                                                        <?php $__currentLoopData = $main->blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <li>
                                                                <a href="<?php echo e(url($blog->slug)); ?>" class="sub-cat-link"><?php echo e($blog->title); ?></a>
                                                            </li>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </ul>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </li>

                                <li class="menu-item"><a href="<?php echo e(route('ourBusiness')); ?>">Our Business</a></li>
                            </ul>
                        </nav> <!--=== Theme Nav Button ===-->

                        <!--=== Theme Menu Bottom ===-->
                        <div class="theme-menu-bottom mt-5 d-block d-xl-none">
                            <h5>Follow Us</h5>
                            <ul class="social-link">
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                <li><a href="#"><i class="fab fa-youtube"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <!--=== Header Nav Right ===-->
                    <div class="nav-right-item">
                        <div class="nav-action">

                            <?php if(isset($siteInfo->portfolio_url) && !empty($siteInfo->portfolio_url)): ?>
                                <a href="<?php echo e($siteInfo->portfolio_url); ?>" target="_blank" class="theme-btn style-one d-none d-md-inline-block ms-3" style="padding: 10px 25px; line-height: 24px; font-size: 14px;">Portfolio</a>
                            <?php endif; ?>

                        </div>
                        <div class="navbar-toggler">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>



<?php $__env->startPush('js'); ?>
<script>
    $(document).ready(function() {
        // Mega Menu Toggle Subcategories Logic (Event Delegation)
        $(document).on('click', '.mega-menu-title-wrap', function(e) {
            // Prevent if it's already being handled by children links
            if ($(e.target).closest('a').hasClass('mega-menu-title')) return;
            
            var $wrap = $(this);
            var $item = $wrap.closest('.mega-menu-item');
            
            $item.toggleClass('active');
            $item.find('.mega-menu-list').stop().slideToggle(300);
            $wrap.find('.mega-menu-toggle').toggleClass('active');
            
            e.stopPropagation();
        });

        // Dedicated click handler for the toggle box itself
        $(document).on('click', '.mega-menu-toggle', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).closest('.mega-menu-title-wrap').trigger('click');
        });

        // Ensure title links are still clickable for navigation
        $(document).on('click', '.mega-menu-title', function(e) {
            e.stopPropagation();
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\Users\user\Downloads\app\resources\views/website/layouts/partials/header.blade.php ENDPATH**/ ?>