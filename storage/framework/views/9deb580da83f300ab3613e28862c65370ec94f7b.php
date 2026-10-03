

<?php $__env->startSection('title', 'Unique Prime Engineering Solutions'); ?>
<?php $__env->startSection('description', 'Unique Prime Engineering Solutions delivers reliable electrical services, innovative power solutions, and sustainable technologies to enhance industrial performance.'); ?>
<?php $__env->startSection('keyword',
'Unique Prime Engineering, electrical engineering solutions, power plant solutions, industrial automation, energy efficiency, engineering services Bangladesh, electrical maintenance, smart power solutions, sustainable engineering, technical support'); ?>
<?php $__env->startSection('image', $siteInfo->logo ?? ''); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>


<?php $__env->startSection('content'); ?>

    <main><!--====== Start Hero Section ======-->
        <?php echo $__env->make('website.sections.slider', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <!--====== End Hero Section ======-->


        <!--====== Start About Section ======-->
        <section class="agricko-about-sec pt-100">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6 col-lg-8">
                        <!--=== Agricko Image Box ===-->
                        <div class="agricko-image-box mb-5 mb-xl-0">
                            <div class="agricko-image image-one" data-aos="fade-up" data-aos-duration="1000">
                                <img src="<?php echo e(asset('frontend/images/aboutunique.jpg')); ?>" class="about_image" alt="Unique Prime Engineering Solutions"
>
                            </div>

                            <!--=== Experience / Highlight Box ===-->
                            <div class="experience-box" data-aos="fade-up" data-aos-duration="1400">
                                <i class="flaticon-leaves-1"></i>
                                <h4>Future-Ready <span>Unique Prime Engineering Solutions</span></h4>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-6 col-lg-8">
                        <!--=== Agricko Content Box ===-->
                        <div class="agricko-content-box">
                            <!--=== Section-Title ===-->
                            <div class="section-title mb-20" data-aos="fade-up" data-aos-duration="1000">
                                <span class="sub-title">
                                    <i class="flaticon-leaves"></i>About Us
                                </span>
                                <h2>Smart Engineering Solutions</h2>
                            </div>

                            <p class="mb-30" data-aos="fade-up" data-aos-duration="1200">
                                Unique Prime Engineering provides innovative and reliable electrical engineering solutions for modern industries. We focus on quality, safety, and sustainability to ensure efficient project execution and long-term performance.

                            </p>

                            <div class="iconic-box-list mb-40">
                                <div class="agricko-left-iconic-box" data-aos="fade-up" data-aos-duration="1400">
                                    <div class="icon">
                                        <i class="flaticon-check"></i>
                                    </div>
                                    <div class="content">
                                        <h4>Client Support</h4>
                                        <p>We ensure responsive, reliable assistance to meet client needs with efficiency and care.
                                        </p>
                                    </div>
                                </div>

                                <div class="agricko-left-iconic-box" data-aos="fade-up" data-aos-duration="1800">
                                    <div class="icon">
                                        <i class="flaticon-idea"></i>
                                    </div>
                                    <div class="content">
                                        <h4>Innovation</h4>
                                        <p>We embrace advanced technologies and creative solutions to drive smarter engineering outcomes.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!--=== Agricko Button Box ===-->
                            <div class="agricko-button-wrap" data-aos="fade-up" data-aos-duration="2000">
                                <div class="agricko-button">
                                    <a href="<?php echo e(route('aboutUs')); ?>" class="theme-btn style-one">Learn More</a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End About Section ======-->

        <!--====== Start Activities Section ======-->
        <section class="agricko-service-sec pt-50 pb-50">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <!--=== Section Title ===-->
                        <div class="section-title text-center mb-50" data-aos="fade-up" data-aos-duration="1000">
                            <span class="sub-title"><i class="flaticon-leaves"></i>Activities</span>
                            <h2>Explore Our Activities</h2>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <?php $__currentLoopData = $activitesList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-xl-4 col-md-6 col-sm-12">
                            <!--=== Agricko Activity Item ===-->
                            <div class="agricko-service-item mb-40" data-aos="fade-up"
                                data-aos-duration="<?php echo e(1000 + $loop->index * 200); ?>">

                                <div class="modern-card">
                                    <div class="thumbnail-wrap">
                                        <a href="<?php echo e(url($activity->slug)); ?>">
                                             <img src="<?php echo e($activity->image ? asset($activity->image) : asset('frontend/images/no-image.jpg')); ?>" alt="<?php echo e($activity->title); ?>">
                                        </a>
                                    </div>
                                    <div class="card-content">
                                        <h4 class="card-title">
                                            <a href="<?php echo e(url($activity->slug)); ?>">
                                                <?php echo e($activity->title); ?>

                                            </a>
                                        </h4>
                                        <a href="<?php echo e(url($activity->slug)); ?>" class="view-more-btn">View More <i class="far fa-arrow-right"></i></a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                 <div class="row justify-content-center mt-30">
                    <div class="col-lg-12 text-center">
                        <a href="<?php echo e(route('activities')); ?>" class="theme-btn style-one">View All Activities</a>
                    </div>
                </div>

            </div>
        </section>
        <!--====== End Activities Section ======-->




        <!--====== Start Choose Section ======-->
        <section class="agricko-choose-sec pt-100 pb-50" style="background-color: #000c0b;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-7">
                        <div class="section-title text-center text-white mb-50" data-aos="fade-up"
                            data-aos-duration="1000">
                            <span class="sub-title" style="border-color: rgba(255,255,255,0.2); background-color: rgba(255,255,255,0.1); color: #fff;">
                                <i class="flaticon-leaves" style="color: #C7DB52;"></i>Why It Matters
                            </span>
                            <h2 style="color: #fff;">Our Commitment to Sustainable Solutions</h2>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <?php $__currentLoopData = $matterList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $matter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-xl-3 col-md-6 col-sm-12">
                        <div class="agricko-choose-item mb-40" data-aos="fade-up" data-aos-duration="<?php echo e(1000 + $loop->index * 200); ?>">
                            <div class="icon" style="background-color: #08b4e5; width: 80px; height: 80px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 25px;">
                                <img src="<?php echo e(asset($matter->image)); ?>" alt="choose icon" style="max-width: 50px;">
                            </div>
                            <div class="content">
                                <h4 style="color: #fff; font-size: 20px; margin-bottom: 15px;"><?php echo e($matter->title); ?></h4>
                                <div style="color: rgba(255, 255, 255, 0.8); font-size: 15px; line-height: 1.6;">
                                    <?php echo $matter->description; ?>

                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
        <!--====== End Choose Section ======-->
        
        <!--====== Start Partners Section ======-->
        <section class="partners-section pt-80 pb-80 bg-light">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <!--=== Section Title ===-->
                        <div class="section-title text-center mb-50" data-aos="fade-up" data-aos-duration="1000">
                            <span class="sub-title"><i class="flaticon-leaves"></i>Our Partners</span>
                            <h2>Our Partners</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="partners-slider-wrapper" data-aos="fade-up" data-aos-duration="1200">
                            <div class="partners-slider">
                                <?php $__currentLoopData = $partnerList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $partner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="partner-item">
                                        <a href="<?php echo e($partner->link ?? '#'); ?>" target="_blank" class="partner-logo-box">
                                            <img src="<?php echo e($partner->logo); ?>" alt="<?php echo e($partner->name); ?>">
                                        </a>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Partners Section ======-->

        <!--====== Start FAQ Section ======-->
        <section class="modern-faq-section" style="padding-top: 40px; padding-bottom: 40px;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="section-header text-center mb-5" data-aos="fade-up">
                            <div class="section-subtitle">
                                <i class="fas fa-question-circle"></i> Got Questions?
                            </div>
                            <h2 class="section-main-title">Frequently Asked Questions</h2>
                            <p class="section-description">Find answers to common questions about our sustainable solutions.</p>
                        </div>

                        <div class="faq-accordion" data-aos="fade-up" data-aos-duration="800">
                            <?php $__currentLoopData = $faqList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="faq-accordion-item <?php echo e($index === 0 ? 'active' : ''); ?>">
                                    <div class="faq-question-wrapper">
                                        <button class="faq-question-btn" type="button">
                                            <span class="question-number"><?php echo e(str_pad($index + 1, 2, '0', STR_PAD_LEFT)); ?></span>
                                            <span class="question-text"><?php echo e($faq->question); ?></span>
                                            <span class="question-icon">
                                                <i class="fas fa-plus"></i>
                                            </span>
                                        </button>
                                    </div>
                                    <div class="faq-answer-wrapper" style="display: <?php echo e($index === 0 ? 'block' : 'none'); ?>">
                                        <div class="faq-answer-content">
                                            <?php echo $faq->answer; ?>

                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End FAQ Section ======-->
    </main>

<?php $__env->stopSection(); ?>
<?php $__env->startPush('schema'); ?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "<?php echo e($siteInfo->name); ?>",
  "url": "<?php echo e(url()->current()); ?>",
  "logo": "<?php echo e($siteInfo->logo ?? ''); ?>",
  "description": "Unique Prime Engineering Solutions delivers reliable electrical services, innovative power solutions, and sustainable technologies to enhance industrial performance.",
  "sameAs": [
    "<?php echo e($siteInfo->facebook ?? ''); ?>",
    "<?php echo e($siteInfo->linkedin ?? ''); ?>"
  ],
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "<?php echo e($siteInfo->phone ?? ''); ?>",
    "contactType": "Customer Support",
    "availableLanguage": ["English", "Bengali"]
  }
}
</script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('js'); ?>
<script>
    $(document).ready(function(){
        $('.partners-slider').slick({
            dots: false,
            arrows: false,
            infinite: true,
            speed: 4000,
            autoplay: true,
            autoplaySpeed: 0,
            cssEase: 'linear',
            slidesToShow: 6,
            slidesToScroll: 1,
            pauseOnHover: true,
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 5
                    }
                },
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 4
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 2
                    }
                }
            ]
        });
        
        // FAQ Accordion Logic
        const faqItems = document.querySelectorAll('.faq-accordion-item');
        faqItems.forEach(item => {
            const questionBtn = item.querySelector('.faq-question-btn');
            const answerWrapper = item.querySelector('.faq-answer-wrapper');
            const icon = item.querySelector('.question-icon i');

            questionBtn.addEventListener('click', function() {
                // Close all other items
                faqItems.forEach(otherItem => {
                    if (otherItem !== item && otherItem.classList.contains('active')) {
                        otherItem.classList.remove('active');
                        otherItem.querySelector('.faq-answer-wrapper').style.display = 'none';
                        otherItem.querySelector('.question-icon i').classList.remove('fa-minus');
                        otherItem.querySelector('.question-icon i').classList.add('fa-plus');
                    }
                });

                // Toggle current item
                item.classList.toggle('active');
                
                if (item.classList.contains('active')) {
                    answerWrapper.style.display = 'block';
                    icon.classList.remove('fa-plus');
                    icon.classList.add('fa-minus');
                } else {
                    answerWrapper.style.display = 'none';
                    icon.classList.remove('fa-minus');
                    icon.classList.add('fa-plus');
                }
            });
        });

        // Refresh AOS after a short delay to ensure slick layout is ready
        setTimeout(function() {
            if (typeof AOS !== 'undefined') {
                AOS.refresh();
            }
        }, 1000);
    });
</script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('style'); ?>
<style>
    .partners-section {
        border-top: 1px solid #ebebeb;
        background-color: #f9fbf7 !important;
    }
    .partner-item {
        padding: 15px;
    }
    .partner-logo-box {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 120px;
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 20px;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .partner-logo-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        border-color: #72a536;
    }
    .partner-logo-box img {
        max-height: 70px;
        max-width: 100%;
        width: auto;
        filter: grayscale(100%);
        transition: all 0.3s ease;
        opacity: 0.7;
    }
    .partner-logo-box:hover img {
        filter: grayscale(0%);
        opacity: 1;
    }
    .partners-slider .slick-track {
        display: flex;
        align-items: center;
    }
</style>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\user\Downloads\app\resources\views/website/pages/home.blade.php ENDPATH**/ ?>