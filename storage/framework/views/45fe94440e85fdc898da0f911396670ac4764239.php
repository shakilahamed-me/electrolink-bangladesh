<?php $__env->startSection('title', $categoryInfo->meta_title ?? $categoryInfo->name); ?>
<?php $__env->startSection('description', $categoryInfo->meta_description); ?>
<?php $__env->startSection('keyword', $categoryInfo->meta_keywords); ?>
<?php $__env->startSection('image', $categoryInfo->image); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>

<?php $__env->startSection('content'); ?>
    <main>
        <!--====== Start Page Banner ======-->
       <section class="page-banner bg_cover"
            style="background-image: url(<?php echo e($categoryInfo->image ? asset($categoryInfo->image) : asset('frontend/images/innerpage/bg/page-banner.jpg')); ?>);">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="page-content text-center">
                            <h1><?php echo e($categoryInfo->name); ?></h1>
                            <ul>
                                <li>
                                    <a href="<?php echo e(route('home')); ?>">Home</a>
                                </li>
                                <li><?php echo e($categoryInfo->name); ?></li>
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
                    <?php $__currentLoopData = $categoriesToDisplay; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
                    <?php if($categoriesToDisplay->count() == 0): ?>
                        <div class="col-12 text-center">
                            <p>No categories found.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if(count($categoriesToDisplay) > 9): ?>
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

        <?php if($categoryInfo->faqs->count() > 0): ?>
            <section class="modern-faq-section py-20 bg-light">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-10">
                            <div class="section-header text-center mb-5" data-aos="fade-up">
                                <div class="section-subtitle">
                                    <i class="fas fa-question-circle"></i> Got Questions?
                                </div>
                                <h2 class="section-main-title">Frequently Asked Questions</h2>
                                <p class="section-description">Find answers to common questions about <?php echo e($categoryInfo->name); ?></p>
                            </div>

                            <div class="faq-accordion" data-aos="fade-up" data-aos-duration="800">
                                <?php $__currentLoopData = $categoryInfo->faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/main_category_view.blade.php ENDPATH**/ ?>