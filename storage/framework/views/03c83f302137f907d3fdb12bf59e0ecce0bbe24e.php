<?php $__env->startSection('title', $whoWeAre->meta_title ?? 'About Regenerative Agrotech Limited'); ?>
<?php $__env->startSection('description', $whoWeAre->meta_description ?? 'Learn about Regenerative Agrotech Limited, our vision, mission, and commitment to sustainable, regenerative agriculture, renewable energy, and rural development in Bangladesh.'); ?>
<?php $__env->startSection('keyword', $whoWeAre->meta_keywords ?? 'about regenerative agrotech limited, sustainable agriculture, regenerative farming, renewable energy, rural development'); ?>
<?php $__env->startSection('image', imageNotFound()); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>

<?php $__env->startSection('content'); ?>

    <main><!--====== Start Page Banner ======-->

        <section class="page-banner bg_cover"
            style="background-image: url(<?php echo e($banner && $banner->banner ? asset($banner->banner) : asset('frontend/images/innerpage/bg/page-banner.jpg')); ?>);">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="page-content text-center">
                            <h1><?php echo e($whoWeAre->title ?? ($banner->title ?? 'About us')); ?></h1>
                            <ul>
                                <li>
                                    <a href="<?php echo e(route('home')); ?>">Home</a>
                                </li>
                                <li><?php echo e($whoWeAre->title ?? ($banner->title ?? 'About us')); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Page Banner ======-->
        
        <!--====== Start Who We Are Section ======-->
        <section class="about-details-section pt-100 pb-100">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="about-img-box mb-50" data-aos="fade-right" data-aos-duration="1000">
                            <img src="<?php echo e((isset($whoWeAre->image) && $whoWeAre->image) ? asset($whoWeAre->image) : asset('frontend/images/about.jpg')); ?>" alt="Who We Are" class="img-fluid rounded-4 shadow-lg">
                            <div class="experience-box">
                                <div class="shape-icon">
                                    <i class="flaticon-leaves"></i>
                                </div>
                                <h3 class="title">Trust & Excellence</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-content-box mb-50" data-aos="fade-left" data-aos-duration="1000">
                            <div class="section-title mb-25">
                                <span class="sub-title"><i class="flaticon-leaves"></i><?php echo e($whoWeAre->sub_title ?? 'Get to know us'); ?></span>
                                <h2><?php echo e($whoWeAre->title ?? 'Who We Are?'); ?></h2>
                            </div>
                            <div class="cms-content">
                                <?php if($whoWeAre && $whoWeAre->description): ?>
                                    <?php echo $whoWeAre->description; ?>

                                <?php else: ?>
                                    <p>Regenerative Agrotech Limited is a forward-looking agricultural organization in Bangladesh, dedicated to building a sustainable and regenerative agro ecosystem. Our integrated approach combines regenerative crop farming, renewable energy, livestock development, and modern agricultural technology to create a self-sustaining model that supports food security, environmental protection, and rural prosperity.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Who We Are Section ======-->

        <!--====== Start Mission Section ======-->
        <section class="about-details-section pt-100 pb-100 bg-light">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 order-lg-2">
                        <div class="about-img-box mb-50" data-aos="fade-left" data-aos-duration="1000">
                            <img src="<?php echo e((isset($mission->image) && $mission->image) ? asset($mission->image) : asset('frontend/images/innerpage/bg/page-banner.jpg')); ?>" alt="Our Mission" class="img-fluid rounded-4 shadow-lg">
                        </div>
                    </div>
                    <div class="col-lg-6 order-lg-1">
                        <div class="about-content-box mb-50" data-aos="fade-right" data-aos-duration="1000">
                            <div class="section-title mb-25">
                                <span class="sub-title"><i class="flaticon-leaves"></i><?php echo e($mission->sub_title ?? 'Our Purpose'); ?></span>
                                <h2><?php echo e($mission->title ?? 'Our Mission'); ?></h2>
                            </div>
                            <div class="cms-content">
                                <?php if($mission && $mission->description): ?>
                                    <?php echo $mission->description; ?>

                                <?php else: ?>
                                    <p>Our mission is to revolutionize the agricultural landscape by implementing regenerative practices that restore soil health, enhance biodiversity, and provide high-quality organic produce. We aim to empower rural communities through technology and sustainable energy solutions.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Mission Section ======-->

        <!--====== Start Vision Section ======-->
        <section class="about-details-section pt-100 pb-100">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="about-img-box mb-50" data-aos="fade-right" data-aos-duration="1000">
                            <img src="<?php echo e((isset($vision->image) && $vision->image) ? asset($vision->image) : asset('frontend/images/vision.jpg')); ?>" alt="Our Vision" class="img-fluid rounded-4 shadow-lg">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-content-box mb-50" data-aos="fade-left" data-aos-duration="1000">
                            <div class="section-title mb-25">
                                <span class="sub-title"><i class="flaticon-leaves"></i><?php echo e($vision->sub_title ?? 'Our Goal'); ?></span>
                                <h2><?php echo e($vision->title ?? 'Our Vision'); ?></h2>
                            </div>
                            <div class="cms-content">
                                <?php if($vision && $vision->description): ?>
                                    <?php echo $vision->description; ?>

                                <?php else: ?>
                                    <p>To be the leading pioneer in regenerative agriculture in South Asia, setting a global benchmark for sustainable farming, environmental stewardship, and social impact in the agricultural sector.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Vision Section ======-->
        
        <!--====== Start Values Section ======-->
        <section class="about-details-section pt-100 pb-100 bg-light">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 order-lg-2">
                        <div class="about-img-box mb-50" data-aos="fade-left" data-aos-duration="1000">
                            <img src="<?php echo e((isset($values->image) && $values->image) ? asset($values->image) : asset('frontend/images/about.jpg')); ?>" alt="Our Core Values" class="img-fluid rounded-4 shadow-lg">
                        </div>
                    </div>
                    <div class="col-lg-6 order-lg-1">
                        <div class="about-content-box mb-50" data-aos="fade-right" data-aos-duration="1000">
                            <div class="section-title mb-25">
                                <span class="sub-title"><i class="flaticon-leaves"></i><?php echo e($values->sub_title ?? 'What we believe in'); ?></span>
                                <h2><?php echo e($values->title ?? 'Our Core Values'); ?></h2>
                            </div>
                            <div class="cms-content">
                                <?php if($values && $values->description): ?>
                                    <?php echo $values->description; ?>

                                <?php else: ?>
                                    <p>Our core values define who we are and guide every decision we make. We are committed to integrity, sustainability, innovation, and community empowerment in everything we do.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Values Section ======-->

    </main>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('style'); ?>
<style>
    .about-details-section {
        overflow: hidden;
    }
    .bg-light {
        background-color: #f9fbf7 !important;
    }
    .about-img-box {
        position: relative;
    }
    .about-img-box img {
        width: 100%;
        height: 400px;
        object-fit: cover;
    }
    .experience-box {
        position: absolute;
        bottom: 30px;
        right: 30px;
        background: #08b4e5;
        padding: 20px 30px;
        border-radius: 10px;
        color: #fff;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .experience-box .shape-icon {
        font-size: 30px;
        line-height: 1;
    }
    .experience-box .title {
        font-size: 18px;
        margin: 0;
        color: #fff;
        font-weight: 600;
    }
    
    .section-title h2 {
        font-size: 36px;
        font-weight: 700;
        margin-top: 10px;
        color: #1a1a1a;
    }
    
    /* CMS Content Styling */
    .cms-content {
        font-size: 16px;
        line-height: 1.8;
        color: #666;
    }
    .cms-content p {
        margin-bottom: 20px;
    }
    .cms-content h3 {
        color: #1a1a1a;
        font-weight: 700;
        margin-bottom: 20px;
        margin-top: 30px;
        font-size: 24px;
    }
    
    @media (max-width: 991px) {
        .about-img-box img {
            height: 300px;
        }
        .section-title h2 {
            font-size: 30px;
        }
    }
</style>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\user\Downloads\app\resources\views/website/pages/about_us.blade.php ENDPATH**/ ?>