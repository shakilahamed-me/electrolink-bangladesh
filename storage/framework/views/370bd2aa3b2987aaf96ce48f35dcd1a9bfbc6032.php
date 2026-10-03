<?php $__env->startSection('title', 'Products | Unique Prime Engineering Solutions'); ?>
<?php $__env->startSection('description', 'Explore our wide range of products at Unique Prime Engineering Solutions.'); ?>
<?php $__env->startSection('keyword', 'Test products, Electrical Tools, Civil tools, Mechanical equipment'); ?>
<?php $__env->startSection('image', asset('frontend/images/innerpage/bg/page-banner.jpg')); ?>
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
                            <h1><?php echo e($banner->title ?? 'Our Products'); ?></h1>
                            <ul>
                                <li>
                                    <a href="<?php echo e(route('home')); ?>">Home</a>
                                </li>
                                <li><?php echo e($banner->title ?? 'Our Products'); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Page Banner ======-->

        <section class="agricko-service-sec pt-80 pb-100">
            <div class="container">
                <div class="row justify-content-center" id="load-more-container">
                    <?php $__currentLoopData = $categoryList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-xl-4 col-md-6 col-sm-12 load-more-item" <?php if($index >= 9): ?> style="display: none;" <?php endif; ?>>
                            <!--=== Agricko Service Item ===-->
                            <div class="agricko-service-item mb-40" data-aos="fade-up" data-aos-duration="1000">
                                <div class="modern-card">
                                    <div class="thumbnail-wrap">
                                        <a href="<?php echo e(url($category->slug)); ?>">
                                            <img src="<?php echo e($category->image ? asset($category->image) : asset('frontend/images/no-image.jpg')); ?>" alt="<?php echo e($category->name); ?>">
                                        </a>
                                    </div>
                                    <div class="card-content">
                                        <h4 class="card-title"><a href="<?php echo e(url($category->slug)); ?>"><?php echo e($category->name); ?></a></h4>
                                        <a href="<?php echo e(url($category->slug)); ?>" class="view-more-btn">View More <i class="far fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <?php if(count($categoryList) > 9): ?>
                    <div class="row modern-load-more-container mt-30">
                        <div class="col-lg-12 text-center">
                            <button id="load-more-btn" class="modern-load-more-btn">
                                Load More <i class="fas fa-arrow-down"></i>
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>
        </section>

        <?php if(isset($brands) && $brands->count() > 0): ?>
        <!--====== Start Brands Section ======-->
        <section class="partners-section pt-80 pb-80 bg-light">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <!--=== Section Title ===-->
                        <div class="section-title text-center mb-50" data-aos="fade-up" data-aos-duration="1000">
                            <span class="sub-title"><i class="flaticon-leaves"></i>Our Brands</span>
                            <h2>Explore Top Quality Brands</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="partners-slider-wrapper" data-aos="fade-up" data-aos-duration="1200">
                            <div class="partners-slider">
                                <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="partner-item">
                                        <a href="<?php echo e(route('brand.details', $brand->slug)); ?>" class="partner-logo-box text-center">
                                            <img src="<?php echo e(asset($brand->logo)); ?>" alt="<?php echo e($brand->name); ?>">
                                        </a>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Explore Brands Button -->
                <div class="row mt-5">
                    <div class="col-lg-12 text-center">
                        <a href="<?php echo e(route('brands')); ?>" class="modern-load-more-btn" style="text-decoration: none;">
                            Explore Brands <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Brands Section ======-->
        <?php endif; ?>
         <?php if(isset($faqs) && $faqs->count() > 0): ?>
            <section class="modern-faq-section py-20 bg-light">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-10">
                            <div class="section-header text-center mb-5" data-aos="fade-up">
                                <div class="section-subtitle">
                                    <i class="fas fa-question-circle"></i> Got Questions?
                                </div>
                                <h2 class="section-main-title">Frequently Asked Questions</h2>
                                <p class="section-description">Find answers to common questions about our wide range of agricultural products.</p>
                            </div>

                            <div class="faq-accordion" data-aos="fade-up" data-aos-duration="800">
                                <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
        <?php endif; ?>
    </main>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Load More Logic
            const loadMoreBtn = document.getElementById('load-more-btn');
            if(loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function() {
                    const hiddenItems = Array.from(document.querySelectorAll('.load-more-item')).filter(item => item.style.display === 'none');
                    const nextBatch = hiddenItems.slice(0, 9);
                    
                    nextBatch.forEach(item => {
                        item.style.display = 'block';
                    });
                    
                    if (hiddenItems.length <= 9) {
                        this.parentElement.parentElement.style.display = 'none';
                    }
                });
            }

            // FAQ Logic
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
            $('.partners-slider').slick({
                infinite: true,
                slidesToShow: 6,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 3000,
                arrows: false,
                dots: false,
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
                        breakpoint: 576,
                        settings: {
                            slidesToShow: 2
                        }
                    }
                ]
            });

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
        max-width: 100%;
        max-height: 80px;
        object-fit: contain;
        filter: grayscale(100%);
        opacity: 0.7;
        transition: all 0.3s ease;
    }
    .partner-logo-box:hover img {
        filter: grayscale(0%);
        opacity: 1;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('schema'); ?>
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "Line up",
  "description": "Explore our wide range of products at Unique Prime Engineering Solutions.",
  "url": "<?php echo e(url()->current()); ?>",
  "isPartOf": {
    "@type": "WebSite",
    "name": "Unique Prime Engineering Solutions",
    "url": "<?php echo e(url('/')); ?>"
  },
  "mainEntity": {
    "@type": "ItemList",
    "itemListOrder": "https://schema.org/ItemListOrderAscending",
    "numberOfItems": <?php echo e($categoryList->count()); ?>,
    "itemListElement": [
      <?php $__currentLoopData = $categoryList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      {
        "@type": "ListItem",
        "position": <?php echo e($index + 1); ?>,
        "url": "<?php echo e(url($category->slug)); ?>",
        "name": "<?php echo e($category->name); ?>"
      }<?php if(!$loop->last): ?>,<?php endif; ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    ]
  }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/products.blade.php ENDPATH**/ ?>