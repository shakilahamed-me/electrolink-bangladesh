<link
    href="https://fonts.googleapis.com/css2?family=Handlee&amp;family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&amp;display=swap"
    rel="stylesheet">
<!--====== Flaticon css ======-->
<link rel="stylesheet" href="<?php echo e(asset('frontend/fonts/flaticon/flaticon_agricko.css')); ?>">
<!--====== FontAwesome css ======-->
<link rel="stylesheet" href="<?php echo e(asset('frontend/fonts/fontawesome/css/all.min.css')); ?>">
<!--====== Bootstrap css ======-->
<link rel="stylesheet" href="<?php echo e(asset('frontend/css/plugins/bootstrap.min.css')); ?>">
<!--====== Slick-popup css ======-->
<link rel="stylesheet" href="<?php echo e(asset('frontend/css/plugins/slick.css')); ?>">
<!--====== Magnific-popup css ======-->
<link rel="stylesheet" href="<?php echo e(asset('frontend/css/plugins/magnific-popup.css')); ?>">
<!--====== Nice Select CSS ======-->
<link rel="stylesheet" href="<?php echo e(asset('frontend/css/plugins/nice-select.css')); ?>">
<!--====== AOS Animation ======-->
<link rel="stylesheet" href="<?php echo e(asset('frontend/css/plugins/aos.css')); ?>">
 <link rel="stylesheet" href="<?php echo e(asset('frontend/css/pages/home-two.css')); ?>">
 <link rel="stylesheet" href="<?php echo e(asset('frontend/css/pages/innerpage.css')); ?>">
<!--====== Spacing CSS  ======-->
<link rel="stylesheet" href="<?php echo e(asset('frontend/css/spacings.css')); ?>">
<!--====== Common Style css ======-->
<link rel="stylesheet" href="<?php echo e(asset('frontend/css/common-style.css')); ?>">
<!--====== Style css ======-->
<?php if(request()->routeIs('home')): ?>
<link rel="stylesheet" href="<?php echo e(asset('frontend/css/pages/home-one.css')); ?>">
<?php endif; ?>
<?php if(!request()->routeIs('home')): ?>
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/pages/innerpage.css')); ?>">
<?php endif; ?>
<link rel="stylesheet" href="<?php echo e(asset('frontend/css/custom.css')); ?>">

<link href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet" />
<?php /**PATH C:\Users\user\Downloads\app\resources\views/website/layouts/partials/style.blade.php ENDPATH**/ ?>