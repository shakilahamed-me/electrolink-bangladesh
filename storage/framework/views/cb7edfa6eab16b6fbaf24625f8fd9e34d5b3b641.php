<?php $__env->startSection('title', $dataInfo->meta_title ?? 'Our Business | Unique Prime Engineerng Solutions'); ?>
<?php $__env->startSection('description', $dataInfo->meta_description ?? 'Discover our integrated business model engineering solutions, renewable energy, livestock development, and sustainable electrical engineering solutions.'); ?>
<?php $__env->startSection('keyword', $dataInfo->meta_keywords ?? 'engineering solutions business, sustainable engineering solutions, renewable energy'); ?>
<?php $__env->startSection('image', (isset($dataInfo->image) && $dataInfo->image) ? asset($dataInfo->image) : asset('frontend/images/about.jpg')); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>

<?php $__env->startSection('content'); ?>

    <main>
        <!--====== Start Page Banner ======-->
        <section class="page-banner bg_cover"
            style="background-image: url(<?php echo e($banner && $banner->banner ? asset($banner->banner) : asset('frontend/images/innerpage/bg/page-banner.jpg')); ?>);">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="page-content text-center">
                            <h1><?php echo e($dataInfo->title ?? ($banner->title ?? 'Our Business')); ?></h1>
                            <ul>
                                <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                                <li><?php echo e($dataInfo->title ?? ($banner->title ?? 'Our Business')); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Page Banner ======-->

        <!--====== Start Business Intro Section ======-->
        <section class="business-intro-section pt-100 pb-100">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="business-intro-img mb-50" data-aos="fade-right" data-aos-duration="1000">
                            <img src="<?php echo e((isset($dataInfo->image) && $dataInfo->image) ? asset($dataInfo->image) : asset('frontend/images/about.jpg')); ?>" alt="Our Business" class="img-fluid rounded-4 shadow-lg">
                            <div class="experience-tag">
                                <span>100% Sustainable</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="business-intro-content mb-50" data-aos="fade-left" data-aos-duration="1000">
                            <div class="section-title mb-25">
                                <span class="sub-title"><i class="flaticon-leaves"></i> Integrated Ecosystem</span>
                                <h2><?php echo e($dataInfo->sub_title ?? 'Building Bangladesh\'s Electrical Engineering Soltuions'); ?></h2>
                            </div>
                            <div class="cms-content">
                                <?php if($dataInfo && $dataInfo->description): ?>
                                    <?php echo $dataInfo->description; ?>

                                <?php else: ?>
                                    <p>We're pioneering a holistic approach that combines engineering solutions, renewable energy, livestock development, and agroforestry to create a self-sustaining business model that benefits both people and planet.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Business Intro Section ======-->

        <!--====== Start Business Pillars Section (Z-Pattern) ======-->
        <section class="business-pillars-section pt-100 pb-50 bg-light">
            <div class="container">
                <div class="row justify-content-center mb-60">
                    <div class="col-lg-8">
                        <div class="section-title text-center" data-aos="fade-up" data-aos-duration="1000">
                            <span class="sub-title"><i class="flaticon-leaves"></i> Our Business Pillars</span>
                            <h2>Four Integrated Verticals Working in Harmony</h2>
                        </div>
                    </div>
                </div>

                <!-- Pillar 1 -->
                <div class="row align-items-center mb-100">
                    <div class="col-lg-6 order-lg-2">
                        <div class="pillar-img mb-50" data-aos="fade-left" data-aos-duration="1000">
                            <img src="<?php echo e((isset($pillar1->image) && $pillar1->image) ? asset($pillar1->image) : asset('frontend/images/about.jpg')); ?>" alt="Pillar 1" class="img-fluid rounded-4 shadow">
                        </div>
                    </div>
                    <div class="col-lg-6 order-lg-1">
                        <div class="pillar-content mb-50" data-aos="fade-right" data-aos-duration="1000">
                            <div class="pillar-header">
                                <span class="pillar-num">01</span>
                                <h3><?php echo e($pillar1->title ?? 'Regenerative Crop Farming'); ?></h3>
                            </div>
                            <div class="cms-content">
                                <?php if($pillar1 && $pillar1->description): ?>
                                    <?php echo $pillar1->description; ?>

                                <?php else: ?>
                                    <p>Restoring soil health and biodiversity through chemical-free cultivation, crop rotation, and carbon sequestration practices.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pillar 2 -->
                <div class="row align-items-center mb-100">
                    <div class="col-lg-6">
                        <div class="pillar-img mb-50" data-aos="fade-right" data-aos-duration="1000">
                            <img src="<?php echo e((isset($pillar2->image) && $pillar2->image) ? asset($pillar2->image) : asset('frontend/images/vision.jpg')); ?>" alt="Pillar 2" class="img-fluid rounded-4 shadow">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="pillar-content mb-50" data-aos="fade-left" data-aos-duration="1000">
                            <div class="pillar-header">
                                <span class="pillar-num">02</span>
                                <h3><?php echo e($pillar2->title ?? 'Solar Grazing & Renewable Energy'); ?></h3>
                            </div>
                            <div class="cms-content">
                                <?php if($pillar2 && $pillar2->description): ?>
                                    <?php echo $pillar2->description; ?>

                                <?php else: ?>
                                    <p>Dual-use land systems combining solar energy production with livestock grazing for maximum productivity.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pillar 3 -->
                <div class="row align-items-center mb-100">
                    <div class="col-lg-6 order-lg-2">
                        <div class="pillar-img mb-50" data-aos="fade-left" data-aos-duration="1000">
                            <img src="<?php echo e((isset($pillar3->image) && $pillar3->image) ? asset($pillar3->image) : asset('frontend/images/about.png')); ?>" alt="Pillar 3" class="img-fluid rounded-4 shadow">
                        </div>
                    </div>
                    <div class="col-lg-6 order-lg-1">
                        <div class="pillar-content mb-50" data-aos="fade-right" data-aos-duration="1000">
                            <div class="pillar-header">
                                <span class="pillar-num">03</span>
                                <h3><?php echo e($pillar3->title ?? 'Livestock Development'); ?></h3>
                            </div>
                            <div class="cms-content">
                                <?php if($pillar3 && $pillar3->description): ?>
                                    <?php echo $pillar3->description; ?>

                                <?php else: ?>
                                    <p>Sustainable animal husbandry integrating.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pillar 4 -->
                <div class="row align-items-center mb-50">
                    <div class="col-lg-6">
                        <div class="pillar-img mb-50" data-aos="fade-right" data-aos-duration="1000">
                            <img src="<?php echo e((isset($pillar4->image) && $pillar4->image) ? asset($pillar4->image) : asset('frontend/images/vision.jpg')); ?>" alt="Pillar 4" class="img-fluid rounded-4 shadow">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="pillar-content mb-50" data-aos="fade-left" data-aos-duration="1000">
                            <div class="pillar-header">
                                <span class="pillar-num">04</span>
                                <h3><?php echo e($pillar4->title ?? 'Agroforestry & Tree Plantation'); ?></h3>
                            </div>
                            <div class="cms-content">
                                <?php if($pillar4 && $pillar4->description): ?>
                                    <?php echo $pillar4->description; ?>

                                <?php else: ?>
                                    <p>Integrating native trees and shrubs to enhance biodiversity, improve soil quality, and create additional income streams.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Business Pillars Section ======-->

        <!--====== Start Impact Section ======-->
        <section class="impact-stats-section pt-100 pb-100 bg_cover" style="background-image: url(<?php echo e(asset('frontend/images/home-one/bg/intro-bg.jpg')); ?>);">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-card" data-aos="zoom-in" data-aos-duration="1000">
                            <div class="icon"><i class="flaticon-farm"></i></div>
                            <h2 class="counter">500</h2><span class="plus">+</span>
                            <p>Acres Managed</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-card" data-aos="zoom-in" data-aos-duration="1200">
                            <div class="icon"><i class="flaticon-solar-panel"></i></div>
                            <h2 class="counter">100</h2><span class="plus">kW</span>
                            <p>Solar Capacity</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-card" data-aos="zoom-in" data-aos-duration="1400">
                            <div class="icon"><i class="flaticon-farmer"></i></div>
                            <h2 class="counter">50</h2><span class="plus">+</span>
                            <p>Farmers Supported</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-card" data-aos="zoom-in" data-aos-duration="1600">
                            <div class="icon"><i class="flaticon-growth"></i></div>
                            <h2 class="counter">1000</h2><span class="plus">+</span>
                            <p>Tons CO₂ Captured</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Impact Section ======-->

        <!--====== Start Why Partner Section ======-->
        <section class="why-partner-section pt-100 pb-100">
            <div class="container">
                <div class="row justify-content-center mb-60">
                    <div class="col-lg-8">
                        <div class="section-title text-center" data-aos="fade-up" data-aos-duration="1000">
                            <span class="sub-title"><i class="flaticon-leaves"></i> Why Partner With Us</span>
                            <h2>The Engineering Advantage</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <?php
                        $advantages = [
                            ['icon' => 'flaticon-idea', 'title' => 'Innovation First', 'desc' => 'Cutting-edge technologies for maximum efficiency.'],
                            ['icon' => 'flaticon-ecosystem', 'title' => 'Holistic Integration', 'desc' => 'Synergies between verticals create resource efficiency.'],
                            ['icon' => 'flaticon-quality', 'title' => 'Quality Assured', 'desc' => 'Premium organic products benefitting people and planet.'],
                            ['icon' => 'flaticon-community', 'title' => 'Community Focused', 'desc' => 'Training and employment for local farmers.'],
                        ];
                    ?>
                    <?php $__currentLoopData = $advantages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $adv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-lg-3 col-md-6 mb-30">
                            <div class="adv-card text-center" data-aos="fade-up" data-aos-duration="1000">
                                <div class="adv-icon"><i class="<?php echo e($adv['icon']); ?>"></i></div>
                                <h4><?php echo e($adv['title']); ?></h4>
                                <p><?php echo e($adv['desc']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
        <!--====== End Why Partner Section ======-->

        <!--====== Start CTA Section ======-->
        <section class="business-cta pt-80 pb-80" style="background: var(--primary-color, #72a536);">
            <div class="container text-center">
                <div class="cta-content text-white" data-aos="zoom-in" data-aos-duration="1000">
                    <h2 class="text-white mb-20">Ready to build a sustainable future together?</h2>
                    <p class="text-white mb-40">Whether you're interested in our products, partnerships, or learning about Unqie Prime, we're here to help.</p>
                    <a href="<?php echo e(route('contactUs')); ?>" class="main-btn btn-white">Get In Touch</a>
                </div>
            </div>
        </section>

    </main>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('style'); ?>
<style>
    .bg-light { background-color: #f9fbf7 !important; }
    
    .business-intro-img {
        position: relative;
    }
    .business-intro-img img {
        height: 450px;
        width: 100%;
        object-fit: cover;
    }
    .experience-tag {
        position: absolute;
        bottom: 30px;
        right: 30px;
        background: #08b4e5;
        color: #fff;
        padding: 15px 25px;
        border-radius: 10px;
        font-weight: 700;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .pillar-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 20px;
    }
    .pillar-num {
        font-size: 48px;
        font-weight: 900;
        color: rgba(114, 165, 54, 0.2);
        line-height: 1;
    }
    .pillar-header h3 {
        font-size: 28px;
        font-weight: 700;
        margin: 0;
        color: #1a1a1a;
    }
    .pillar-img img {
        width: 100%;
        height: 350px;
        object-fit: cover;
    }
    
    .impact-stats-section {
        position: relative;
        padding: 80px 0;
    }
    .impact-stats-section::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.8);
    }
    .stat-card {
        position: relative;
        text-align: center;
        color: #fff;
        z-index: 1;
    }
    .stat-card .icon i {
        font-size: 50px;
        color: #72a536;
        margin-bottom: 20px;
    }
    .stat-card h2 {
        display: inline-block;
        font-size: 45px;
        font-weight: 800;
        color: #fff;
        margin: 0;
    }
    .stat-card .plus {
        font-size: 25px;
        font-weight: 700;
        color: #72a536;
        margin-left: 5px;
    }
    .stat-card p {
        font-size: 16px;
        color: rgba(255,255,255,0.8);
        margin-top: 10px;
    }
    
    .adv-card {
        background: #fff;
        padding: 40px 30px;
        border-radius: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        height: 100%;
    }
    .adv-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.1);
    }
    .adv-icon {
        width: 70px;
        height: 70px;
        background: #f0f7e8;
        color: #72a536;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        font-size: 30px;
    }
    .adv-card h4 {
        margin-bottom: 15px;
        font-weight: 700;
        color: #1a1a1a;
    }
    .adv-card p {
        margin: 0;
        color: #666;
        line-height: 1.6;
    }
    
    .cms-content {
        font-size: 16px;
        line-height: 1.8;
        color: #666;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('js'); ?>
<script>
    $(document).ready(function() {
        $('.counter').each(function() {
            var $this = $(this);
            var countTo = parseInt($this.text());
            $({ countNum: 0 }).animate({
                countNum: countTo
            }, {
                duration: 2000,
                easing: 'swing',
                step: function() {
                    $this.text(Math.floor(this.countNum));
                },
                complete: function() {
                    $this.text(this.countNum);
                }
            });
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/our_business.blade.php ENDPATH**/ ?>