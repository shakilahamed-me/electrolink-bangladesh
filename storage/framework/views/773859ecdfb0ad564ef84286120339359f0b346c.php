<?php $__env->startSection('title', 'Explore Brands | Regenerative Agrotech Limited'); ?>
<?php $__env->startSection('description', 'Explore our top quality brands at Regenerative Agrotech Limited.'); ?>
<?php $__env->startSection('keyword', 'brands, agriculture, partners'); ?>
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
                            <h1>Our Brands</h1>
                            <ul>
                                <li>
                                    <a href="<?php echo e(route('home')); ?>">Home</a>
                                </li>
                                <li>Brands</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Page Banner ======-->

        <section class="brands-listing-sec pt-80 pb-100">
            <div class="container">
                <div class="section-title text-center mb-50" data-aos="fade-up">
                    <span class="sub-title"><i class="flaticon-leaves"></i> Trusted Partners</span>
                    <h2>Brands We Represent</h2>
                </div>

                <div class="row" id="load-more-container">
                    <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 load-more-item" <?php if($index >= 9): ?> style="display: none;" <?php endif; ?>>
                            <div class="brand-card-v2" data-aos="fade-up" data-aos-duration="<?php echo e(800 + ($index % 3) * 150); ?>">
                                <a href="<?php echo e(route('brand.details', $brand->slug)); ?>" class="brand-card-v2-link">
                                    <div class="brand-card-v2-top">
                                        <div class="brand-card-v2-logo">
                                            <img src="<?php echo e(asset($brand->logo)); ?>" alt="<?php echo e($brand->name); ?>">
                                        </div>
                                        <div class="brand-card-v2-overlay">
                                            <span class="brand-card-v2-cta">View Products <i class="far fa-arrow-right"></i></span>
                                        </div>
                                    </div>
                                    <div class="brand-card-v2-body">
                                        <h4 class="brand-card-v2-name"><?php echo e($brand->name); ?></h4>
                                        <?php if($brand->subtitle): ?>
                                            <p class="brand-card-v2-desc"><?php echo e(Str::limit($brand->subtitle, 80)); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($brands->count() == 0): ?>
                        <div class="col-12 text-center">
                            <p>No brands found.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if(count($brands) > 9): ?>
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
    </main>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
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
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/brands.blade.php ENDPATH**/ ?>