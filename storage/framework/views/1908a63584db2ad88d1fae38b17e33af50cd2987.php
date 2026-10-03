<section class="agricko-hero">
    <div class="hero-slider">

        <?php $__currentLoopData = $sliderList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $sliderInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <div class="single-slider">
                <div class="image-layer bg_cover"
                    style="background-image: url(<?php echo e(asset($sliderInfo->slider)); ?>);">
                </div>

                <div class="container-fluid">
                    <div class="row justify-content-center">
                        <div class="col-lg-7">

                            <div class="hero-content text-center">
                                <span class="tag-line" data-aos="fade-up" data-aos-duration="1000">
                                    <i class="flaticon-leaves"></i>
                                    <?php echo e($sliderInfo->tagline); ?>

                                </span>


                                <?php if($key == 0): ?>
                                    <h1 data-aos="fade-up" data-aos-duration="1200">
                                        <?php echo e($sliderInfo->title); ?>

                                    </h1>
                                <?php else: ?>
                                    <h2 data-aos="fade-up" data-aos-duration="1200">
                                        <?php echo e($sliderInfo->title); ?>

                                    </h2>
                                <?php endif; ?>

                                <?php if($sliderInfo->caption): ?>
                                    <p data-aos="fade-up" data-aos-duration="1300" style="color: white; font-size: 18px; margin-bottom: 30px; text-align:center; margin-left: auto; margin-right: auto;">
                                        <?php echo e($sliderInfo->caption); ?>

                                    </p>
                                <?php endif; ?>

                                <div class="hero-button" data-aos="fade-up" data-aos-duration="1400">
                                    <a href="<?php echo e($sliderInfo->button_url); ?>" target="<?php echo e($sliderInfo->url_type); ?>"
                                        class="theme-btn style-one">
                                       <?php echo e($sliderInfo->button_text); ?>

                                    </a><a href="<?php echo e($sliderInfo->button_url2); ?>" target="<?php echo e($sliderInfo->url_type); ?>"
                                        class="theme-btn style-one">
                                        <?php echo e($sliderInfo->button_text2); ?>

                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>
</section>
<?php /**PATH C:\Users\user\Downloads\app\resources\views/website/sections/slider.blade.php ENDPATH**/ ?>