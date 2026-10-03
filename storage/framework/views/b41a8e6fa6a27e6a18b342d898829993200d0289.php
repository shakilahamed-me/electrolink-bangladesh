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

        <!--====== Start Industries Grid Section ======-->
        <section class="agricko-service-sec pt-80 pb-100">
            <div class="container">
                <div class="row justify-content-center">
                    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-xl-4 col-md-6 col-sm-12">
                            <!--=== Agricko Service Item ===-->
                            <div class="agricko-service-item mb-40" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="<?php echo e($index * 100); ?>">
                                <div class="modern-card">
                                    <div class="thumbnail-wrap">
                                        <a href="<?php echo e(url($item->slug)); ?>">
                                             <img src="<?php echo e(industryImage($item->image)); ?>" alt="<?php echo e($item->title); ?>">
                                        </a>
                                    </div>
                                    <div class="card-content">
                                        <h4 class="card-title">
                                            <a href="<?php echo e(url($item->slug)); ?>">
                                                <?php echo e($item->title); ?>

                                            </a>
                                        </h4>
                                        <a href="<?php echo e(url($item->slug)); ?>" class="view-more-btn">View Details <i class="far fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <?php if($items->count() == 0): ?>
                        <div class="col-12 text-center mt-5">
                            <h3>No Industries Found</h3>
                            <p>We couldn't find any industries in this category at the moment.</p>
                            <a href="<?php echo e(route('home')); ?>" class="theme-btn style-one mt-3">Back to Home</a>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if($items->hasPages()): ?>
                    <div class="row mt-5">
                        <div class="col-12">
                            <div class="modern-pagination-wrapper">
                                <?php echo e($items->links()); ?>

                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>
        <!--====== End Industries Grid Section ======-->
    </main>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Enhanced FAQ Accordion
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

            // Smooth scroll for category links
            document.querySelectorAll('.main-category-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    const arrow = this.querySelector('.category-arrow');
                    if (arrow) {
                        const subMenu = this.parentElement.querySelector('.sub-category-navigation');
                        if (subMenu && !e.ctrlKey && !e.metaKey) {
                            e.preventDefault();
                            subMenu.classList.toggle('show');
                            arrow.querySelector('i').classList.toggle('fa-chevron-down');
                            arrow.querySelector('i').classList.toggle('fa-chevron-up');
                        }
                    }
                });
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/industry_wise_items.blade.php ENDPATH**/ ?>