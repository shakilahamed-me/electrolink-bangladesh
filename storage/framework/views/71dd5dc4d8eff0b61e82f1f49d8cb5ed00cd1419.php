<?php $__env->startSection('title', $categoryInfo->meta_title); ?>
<?php $__env->startSection('description', $categoryInfo->meta_description); ?>
<?php $__env->startSection('keyword', $categoryInfo->meta_keywords); ?>
<?php $__env->startSection('image', $categoryInfo->image); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>

<?php $__env->startSection('content'); ?>
    <div class="pageHeader">
        <div class="pageHeader_bg"><img src="<?php echo e(asset('frontend/images/global/pageHeader_bg.png')); ?>" alt="Line up"
                loading="lazy"></div>
        <div class="pageHeader_inner">
            <h1 class="pageHeader_title">Line up</h1>
        </div>
    </div>

    <nav class="pankuzu">
        <div class="pankuzu_inner">
            <ul class="pankuzu_list">
                <li class="pankuzu_item"><a href="<?php echo e(route('home')); ?>">HOME</a></li>
                <li class="pankuzu_item">Line up</li>
            </ul>
        </div>
    </nav>

    <div class="contents contents-noSide">
        <article class="contents_main">
            <div class="select" data-tab='{ "defaultOpen": 1  }'>
                <div class="select_inner">
                    <ul class="select_tabs">
                        <li class="select_tab"><a href="#select-cat1" data-tab-btn-active>Search by category</a></li>
                    </ul>
                    <div class="select_container">
                        <div class="select_content" data-tab-content="1">
                            <div class="select_catBody">
                                <section class="section" id="select-cat1">
                                    <div class="section_inner">
                                        <ul class="select_catList">
                                            <?php $__currentLoopData = $childCategoryList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subcat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <li class="select_catItem">
                                                    <a href="<?php echo e(route('dynamicUrl', ['slug' => $subcat->slug])); ?>">
                                                        <div class="select_catImg"><img src="<?php echo e(asset($subcat->image)); ?>"
                                                                alt="<?php echo e($subcat->name); ?>" loading="lazy"></div>
                                                        <div class="select_catName beforeArrowBtn beforeArrowBtn-green">
                                                            <div><?php echo e($subcat->name); ?></div>
                                                        </div>
                                                    </a>
                                                </li>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </ul>
                                    </div>
                                </section>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </article>
    </div>


    <section class="bottomContact bottomContact-product">
        <div class="bottomContact_bg"><img src="<?php echo e(asset('frontend/images/global/bottomContact_bg.png')); ?>" alt="CONTACT"
                loading="lazy"></div>
        <div class="bottomContact_inner">
            <div class="bottomContact_container">
                <h2 class="bottomContact_title">For inquiries:</h2>
                <p class="bottomContact_text">Please feel free to contact us for any inquiries.</p>
            </div>
            <div class="bottomContact_btn"><a href="<?php echo e(route('contactUs')); ?>" class="btn btn-white btn-afterArrowRight">
                    <span>Contact Us</span></a>
            </div>
        </div>
    </section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('schema'); ?>
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "Products",
  "description": "<?php echo e($productList[0]->meta_description ?? 'Explore our wide range of products.'); ?>",
  "url": "<?php echo e(url()->current()); ?>",
  "image": "<?php echo e(asset($productList[0]->thumbnail ?? 'frontend/images/default.png')); ?>"
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/child_categories.blade.php ENDPATH**/ ?>