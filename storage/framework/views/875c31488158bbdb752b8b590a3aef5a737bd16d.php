<?php $__env->startSection('title', $brand->meta_title ?? $brand->name); ?>
<?php $__env->startSection('description', $brand->meta_description); ?>
<?php $__env->startSection('keyword', $brand->meta_keywords); ?>
<?php $__env->startSection('image', asset($brand->logo)); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>

<?php $__env->startSection('content'); ?>
    <main>
        <!--====== Start Page Banner ======-->
        <section class="page-banner bg_cover"
            style="background-image: url(<?php echo e(asset('frontend/images/innerpage/bg/page-banner.jpg')); ?>);">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="page-content text-center">
                            <h1><?php echo e($brand->name); ?></h1>
                            <ul>
                                <li>
                                    <a href="<?php echo e(route('home')); ?>">Home</a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('brands')); ?>">Brands</a>
                                </li>
                                <li>Brand Details</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Page Banner ======-->

        <section class="brand-details-sec pt-80 pb-100">
            <div class="container">
                <div class="brand-hero-card mb-50" data-aos="fade-up">
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center">
                            <div class="brand-hero-logo">
                                <img src="<?php echo e(asset($brand->logo)); ?>" alt="<?php echo e($brand->name); ?>">
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="brand-hero-info">
                                <h2 class="brand-hero-name"><?php echo e($brand->name); ?></h2>
                                <?php if($brand->subtitle): ?>
                                    <p class="brand-hero-subtitle"><?php echo e($brand->subtitle); ?></p>
                                <?php endif; ?>
                                <div class="brand-hero-meta">
                                    <span class="brand-meta-item">
                                        <i class="fas fa-box-open"></i> <?php echo e($products->count()); ?> Products
                                    </span>
                                    <?php if(isset($faqs) && $faqs->count() > 0): ?>
                                        <span class="brand-meta-item">
                                            <i class="fas fa-question-circle"></i> <?php echo e($faqs->count()); ?> FAQs
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="section-title mb-40" data-aos="fade-up">
                    <h3><i class="fas fa-box-open" style="color: #72a536;"></i> Products by <?php echo e($brand->name); ?></h3>
                </div>

                <div class="row justify-content-center" id="load-more-container">
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-xl-4 col-md-6 col-sm-12 load-more-item" <?php if($index >= 9): ?> style="display: none;" <?php endif; ?>>
                            <!--=== modern-card ===-->
                            <div class="agricko-service-item mb-40" data-aos="fade-up" data-aos-duration="1000">
                                <div class="modern-card">
                                    <div class="thumbnail-wrap">
                                        <a href="<?php echo e(url($product->slug)); ?>">
                                            <img src="<?php echo e(asset($product->thumbnail)); ?>" alt="<?php echo e($product->name); ?>">
                                        </a>
                                    </div>
                                    <div class="card-content">
                                        <h4 class="card-title text-center"><a href="<?php echo e(url($product->slug)); ?>"><?php echo e($product->name); ?></a></h4>
                                        <a href="<?php echo e(url($product->slug)); ?>" class="view-more-btn">View More <i class="far fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($products->count() == 0): ?>
                        <div class="col-12 text-center">
                            <p>No products found for this brand.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if(count($products) > 9): ?>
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
                                <p class="section-description">Find answers to common questions about <?php echo e($brand->name); ?>.</p>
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
                    const hiddenItems = document.querySelectorAll('.load-more-item[style*="display: none"]');
                    hiddenItems.forEach(item => {
                        item.style.display = 'block';
                    });
                    this.parentElement.parentElement.style.display = 'none'; // Hide the load more button row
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
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/brand_details.blade.php ENDPATH**/ ?>