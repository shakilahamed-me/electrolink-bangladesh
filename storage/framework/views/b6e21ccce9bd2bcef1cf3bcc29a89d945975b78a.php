<?php $__env->startSection('title', 'Search Results for "' . e($q) . '"'); ?>
<?php $__env->startSection('description', 'Search results for "' . e($q) . '" on ' . ($siteInfo->name ?? 'our website')); ?>
<?php $__env->startSection('keyword', e($q)); ?>
<?php $__env->startSection('image', $siteInfo->logo ?? imageNotFound()); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>

<?php $__env->startSection('content'); ?>

<main>
    <!--====== Page Banner ======-->
    <section class="page-banner bg_cover"
        style="background-image: url(<?php echo e(asset('frontend/images/innerpage/bg/page-banner.jpg')); ?>);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="page-content text-center">
                        <h1>Search Results</h1>
                        <ul>
                            <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                            <li>Search</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Page Banner ======-->

    <!--====== Dynamic Search Result (Shop Style) ======-->
    <section class="pt-80 pb-150">
    <div class="container">

        <div class="mb-40 text-left">
            <h4>
                Results for:
                <span class="text-success">“<?php echo e($q); ?>”</span>
                (<?php echo e($results->count()); ?>)
            </h4>
        </div>

        <?php if($results->count()): ?>
            <div class="search-list">

                <?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="search-item" data-aos="fade-up">

                        <?php if(!empty($item['image'])): ?>
                            <div class="search-thumb">
                                <img src="<?php echo e(asset($item['image'])); ?>" alt="<?php echo e($item['title']); ?>">
                            </div>
                        <?php endif; ?>

                        <div class="search-content">
                            <span class="search-type"><?php echo e($item['type']); ?></span>

                            <h4 class="search-title">
                                <a href="<?php echo e($item['url']); ?>">
                                    <?php echo e($item['title']); ?>

                                </a>
                            </h4>
                        </div>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>
        <?php else: ?>
            <div class="text-center">
                <img src="<?php echo e(asset('frontend/images/no-result.png')); ?>" width="180" class="mb-20">
                <h4>No results found</h4>
                <p>Try different keywords.</p>
            </div>
        <?php endif; ?>

    </div>
</section>

    <!--====== End Search Result ======-->

</main>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/search.blade.php ENDPATH**/ ?>