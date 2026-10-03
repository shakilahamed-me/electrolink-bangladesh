
<!--====== Start Page Banner ======-->
<section class="page-banner bg_cover"
    style="background-image: url(<?php echo e($pageBanner['banner'] ?? asset('frontend/images/innerpage/bg/page-banner.jpg')); ?>);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Page Content -->
                <div class="page-content text-center">
                    <h1><?php echo e($pageBanner['title'] ?? getBreadcrumbTitle()); ?></h1>
                    <ul>
                        <li>
                            <a href="<?php echo e(route('home')); ?>">
                                <i class="far fa-home"></i> Home
                            </a>
                        </li>
                        <li>
                            <?php echo e($pageBanner['title'] ?? getBreadcrumbTitle()); ?>

                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!--====== End Page Banner ======-->
<?php /**PATH /home/uniqtahg/public_html/resources/views/website/partials/banner.blade.php ENDPATH**/ ?>