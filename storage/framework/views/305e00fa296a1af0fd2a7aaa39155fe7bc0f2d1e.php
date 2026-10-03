<?php $__env->startSection('title', $categoryInfo->meta_title ?? $categoryInfo->name); ?>
<?php $__env->startSection('description', $categoryInfo->meta_description); ?>
<?php $__env->startSection('keyword', $categoryInfo->meta_keywords); ?>
<?php $__env->startSection('image', $categoryInfo->image); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>

<?php $__env->startSection('content'); ?>
    <main class="products-listing-page">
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

        <!--====== Start Products Grid Section ======-->
        <section class="items-grid-section py-20">
            <div class="container">
                <div class="row g-4">
                    
                    <div class="col-lg-3 col-md-12">
                        <div class="modern-sidebar-widget" data-aos="fade-right" data-aos-duration="600">
                            <div class="widget-header">
                                <i class="fas fa-layer-group"></i>
                                <h4 class="widget-title">Browse Categories</h4>
                            </div>
                            <div class="category-navigation">
                                <?php $__currentLoopData = $mainCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $mainCat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="category-item-wrapper <?php echo e($index >= 10 ? 'sidebar-hidden extra-item' : ''); ?>" 
                                         <?php if($index >= 10): ?> style="display: none;" <?php endif; ?>>
                                        <a href="<?php echo e(url($mainCat->slug)); ?>" 
                                           class="main-category-link <?php echo e($categoryInfo->id == $mainCat->id ? 'active' : ''); ?>">
                                            <span class="category-icon">
                                                <i class="far fa-folder"></i>
                                            </span>
                                            <span class="category-name"><?php echo e($mainCat->name); ?></span>
                                            <?php
                                                $subCats = $subCategories->where('parent_id', $mainCat->id);
                                            ?>
                                            <?php if($subCats->count() > 0): ?>
                                                <span class="category-arrow sidebar-toggle-btn">
                                                    <i class="fas fa-chevron-down"></i>
                                                </span>
                                            <?php endif; ?>
                                        </a>
                                        <?php if($subCats->count() > 0): ?>
                                            <ul class="sub-category-navigation">
                                                <?php $__currentLoopData = $subCats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subCat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <li>
                                                        <a href="<?php echo e(url($subCat->slug)); ?>" 
                                                           class="sub-category-link <?php echo e($categoryInfo->id == $subCat->id ? 'active' : ''); ?>">
                                                            <span class="sub-icon">→</span>
                                                            <span><?php echo e($subCat->name); ?></span>
                                                        </a>
                                                    </li>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </ul>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                
                                <?php if($mainCategories->count() > 10): ?>
                                    <button id="sidebar-see-more" class="sidebar-load-more-btn">
                                        <span>Load More</span>
                                        <i class="fas fa-arrow-down"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    
                    <div class="col-lg-9 col-md-12">
                        <?php if($items->count() > 0): ?>
                            <div class="items-header mb-4" data-aos="fade-down" data-aos-duration="600">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="items-count">
                                        <span class="count-badge"><?php echo e($items->total()); ?></span> 
                                        <span class="count-text">Products Available</span>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="row g-4">
                            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <div class="premium-item-card" 
                                         data-aos="fade-up" 
                                         data-aos-duration="800" 
                                         data-aos-delay="<?php echo e($index * 100); ?>">
                                        <div class="card-image-wrapper">
                                            <a href="<?php echo e(url($product->slug)); ?>" class="image-link">
                                                <img src="<?php echo e(productImage($product->thumbnail)); ?>" 
                                                     alt="<?php echo e($product->name); ?>" 
                                                     class="card-image">
                                                <div class="image-overlay">
                                                    <span class="view-icon">
                                                        <i class="fas fa-eye"></i>
                                                    </span>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="card-body-content">
                                            <h4 class="item-title">
                                                <a href="<?php echo e(url($product->slug)); ?>"><?php echo e($product->name); ?></a>
                                            </h4>
                                            <div class="card-action-buttons">
                                                <a href="<?php echo e(url($product->slug)); ?>" class="btn-view-details">
                                                    <span>View Details</span>
                                                    <i class="fas fa-arrow-right"></i>
                                                </a>
                                                <?php if($siteInfo->whatsapp_number): ?>
                                                    <a href="https://wa.me/<?php echo e($siteInfo->whatsapp_number); ?>?text=Hi, I'm interested in <?php echo e(urlencode($product->name)); ?>" 
                                                       target="_blank" 
                                                       class="btn-whatsapp"
                                                       title="Contact via WhatsApp">
                                                        <i class="fab fa-whatsapp"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <?php if($items->count() == 0): ?>
                                <div class="col-12">
                                    <div class="empty-state" data-aos="fade-up">
                                        <div class="empty-icon">
                                            <i class="fas fa-inbox"></i>
                                        </div>
                                        <h3>No Products Found</h3>
                                        <p>We couldn't find any products in this category at the moment.</p>
                                        <a href="<?php echo e(route('home')); ?>" class="btn-back-home">
                                            <i class="fas fa-home"></i> Back to Home
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        
                        <?php if($items->hasPages()): ?>
                            <div class="row mt-5">
                                <div class="col-12">
                                    <div class="modern-pagination-wrapper" data-aos="fade-up">
                                        <?php echo e($items->links()); ?>

                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Products Grid Section ======-->

        
        <?php if(isset($categoryInfo) && $categoryInfo->faqs->count() > 0): ?>
            <section class="modern-faq-section py-20">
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

            // Enhanced Sidebar Category Toggle
            document.querySelectorAll('.main-category-link').forEach(link => {
                const toggleBtn = link.querySelector('.sidebar-toggle-btn');
                
                if (toggleBtn) {
                    toggleBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation(); // Stop navigation from <a>
                        
                        const subMenu = link.parentElement.querySelector('.sub-category-navigation');
                        if (subMenu) {
                            subMenu.classList.toggle('show');
                            const icon = this.querySelector('i');
                            icon.classList.toggle('fa-chevron-down');
                            icon.classList.toggle('fa-chevron-up');
                        }
                    });
                }
            });

            // Sidebar See More Toggle
            const seeMoreBtn = document.getElementById('sidebar-see-more');
            if (seeMoreBtn) {
                seeMoreBtn.addEventListener('click', function() {
                    const extraItems = document.querySelectorAll('.category-item-wrapper.extra-item');
                    const btnText = this.querySelector('span').innerText.trim().toLowerCase();
                    const isExpanding = btnText === 'load more';
                    
                    if (isExpanding) {
                        extraItems.forEach(item => {
                            item.style.display = 'block';
                            setTimeout(() => {
                                item.classList.remove('sidebar-hidden');
                            }, 10);
                        });
                        this.querySelector('span').innerText = 'Show Less';
                        this.querySelector('i').classList.replace('fa-arrow-down', 'fa-arrow-up');
                    } else {
                        extraItems.forEach(item => {
                            item.classList.add('sidebar-hidden');
                            item.style.display = 'none';
                        });
                        this.querySelector('span').innerText = 'Load More';
                        this.querySelector('i').classList.replace('fa-arrow-up', 'fa-arrow-down');
                    }
                });
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/category_wise_products.blade.php ENDPATH**/ ?>