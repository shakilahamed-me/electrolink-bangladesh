<!DOCTYPE html>
<html lang="en">

<head>
    <!--====== Required meta tags ======-->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!--====== Title ======-->
    <meta name="title" content="<?php echo $__env->yieldContent('title'); ?>">
    <meta name="description" content="<?php echo $__env->yieldContent('description'); ?>">
    <meta name="keywords" content="<?php echo $__env->yieldContent('keyword'); ?>">
    <meta name="author" content="<?php echo e(env('APP_NAME')); ?>">
    <meta name="copyright" content="Copyright © <?php echo e(date('Y') . ' ' . env('APP_NAME')); ?>">
    <meta name="application-name" content="<?php echo e(env('APP_NAME')); ?>">

    <!-- Open Graph - Facebook -->
    <meta property="og:title" content="<?php echo $__env->yieldContent('title'); ?>">
    <meta property="og:type" content="website">
    <meta property="og:image" content="<?php echo $__env->yieldContent('image'); ?>">
    <meta property="og:url" content="<?php echo $__env->yieldContent('url'); ?>">
    <meta property="og:description" content="<?php echo $__env->yieldContent('description'); ?>">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $__env->yieldContent('title'); ?>">
    <meta name="twitter:description" content="<?php echo $__env->yieldContent('description'); ?>">
    <meta name="twitter:image" content="<?php echo $__env->yieldContent('image'); ?>">

    <!-- Canonical (only one, dynamic) -->
    <link rel="canonical" href="<?php echo $__env->yieldContent('canonical'); ?>">

    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title'); ?></title>

    <meta name="robots" content="index, follow">
    <meta name="format-detection" content="telephone=no">
    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href="<?php echo e(asset($siteInfo->favicon)); ?>" type="image/png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo e(asset($siteInfo->favicon)); ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo e(asset($siteInfo->favicon)); ?>">
    <link rel="apple-touch-icon" href="<?php echo e(asset($siteInfo->logo)); ?>">
    
   <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-JQ8EB4HJPJ"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-JQ8EB4HJPJ');
</script>
    <!--====== Google Fonts ======-->
    <?php echo $__env->make('website.layouts.partials.style', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->yieldPushContent('style'); ?>
    
    
</head>

<body>

    <!--====== Search From ======-->
    <div class="modal fade search-modal" id="search-modal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form onsubmit="return false;">
                    <div class="form-group">
                        <input type="text" class="form_control" id="globalSearch" placeholder="Search anything..."
                            onkeydown="handleGlobalSearch(event)">
                        <label><i class="fa fa-search"></i></label>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--====== Search From ======-->
    <!--====== Start Overlay ======-->
    <div class="offcanvas__overlay"></div>
    <!--======  Start Header Area  ======-->
    <?php echo $__env->make('website.layouts.partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!--======  End Header Area  ======-->

    <?php echo $__env->yieldContent('content'); ?>
    <!--====== Start Footer ======-->
    <?php echo $__env->make('website.layouts.partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!--====== End Footer ======-->
    <!--====== Back To Top  ======-->
    <div class="back-to-top"><i class="far fa-arrow-up"></i></div>
    <!--====== Jquery js ======-->
    <?php echo $__env->make('website.layouts.partials.script', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->yieldPushContent('schema'); ?>
    <?php echo $__env->yieldPushContent('js'); ?>

    <script>
        function handleGlobalSearch(e) {
            if (e.key === 'Enter') {
                e.preventDefault();

                let q = e.target.value.trim();

                if (q.length < 2) {
                    alert('Please enter at least 2 characters');
                    return;
                }
                window.location.href = "<?php echo e(route('global.search')); ?>?q=" + encodeURIComponent(q);
            }
        }
    </script>
    
    <!-- WhatsApp Floating Button -->
<a href="https://wa.me/8801986333311" target="_blank" class="whatsapp-float">
    <img src="https://cdn.simpleicons.org/whatsapp/ffffff" 
         alt="WhatsApp Chat" class="whatsapp-icon">
</a>

<style>
.whatsapp-float {
    position: fixed;
    width: 60px;
    height: 60px;
    bottom: 20px;
    right: 100px;
    background-color: #25D366;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: 2px 2px 10px rgba(0,0,0,0.3);
    z-index: 999;
}

.whatsapp-icon {
    width: 32px;
    height: 32px;
}
</style>

</body>

</html>
<?php /**PATH C:\Users\user\Downloads\app\resources\views/website/layouts/master.blade.php ENDPATH**/ ?>