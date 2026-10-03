<?php $__env->startSection('title', 'Gallery | Regenerative Agrotech Limited'); ?>
<?php $__env->startSection('description', 'Explore the photo gallery of Regenerative Agrotech Limited showcasing regenerative farming,
    livestock development, silage production, renewable energy use, and sustainable agricultural activities in Bangladesh.'); ?>
<?php $__env->startSection('keyword', 'Regenerative Agrotech Gallery, Sustainable Agriculture Photos, Agro Project Gallery Bangladesh,
    Livestock Farming Images, Silage Production Gallery, Green Agriculture'); ?>
<?php $__env->startSection('image', asset('frontend/images/innerpage/bg/page-banner.jpg')); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>



<?php $__env->startSection('content'); ?>
    <main><!--====== Start Page Banner ======-->
         <section class="page-banner bg_cover"
            style="background-image: url(<?php echo e($banner && $banner->banner ? asset($banner->banner) : asset('frontend/images/innerpage/bg/page-banner.jpg')); ?>);">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="page-content text-center">
                            <h1><?php echo e($banner->title ?? 'Gallery'); ?></h1>
                            <ul>
                                <li>
                                    <a href="<?php echo e(route('home')); ?>">Home</a>
                                </li>
                                <li><?php echo e($banner->title ?? 'Gallery'); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Page Banner ======-->
        <!--====== Start Blog Section ======-->
        <section class="blog-grid-sec pt-130 pb-190">
            <div class="container">
                <div class="row">
                    <?php $__currentLoopData = $gallerylist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <!--=== Agricko Post Item ===-->
                        <div class="agricko-post-item mb-40" data-aos="fade-up" data-aos-duration="<?php echo e(1000 + $loop->index * 200); ?>">
                            <div class="post-thumbnail">
                                <img src="<?php echo e(asset($gallery->image)); ?>" alt="<?php echo e($gallery->name); ?>">
                            </div>

                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section><!--====== End Blog Section ======-->

    </main>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('schema'); ?>
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ImageGallery",
  "name": "Project Gallery - Regenerative Agrotech Limited",
  "description": "A visual showcase of regenerative farming, livestock development, silage production, renewable energy integration, and sustainable agricultural activities by Regenerative Agrotech Limited in Bangladesh.",
  "url": "<?php echo e(url()->current()); ?>",
  "publisher": {
    "@type": "Organization",
    "name": "<?php echo e($siteInfo->name ?? 'Regenerative Agrotech Limited'); ?>",
    "logo": {
      "@type": "ImageObject",
      "url": "<?php echo e($siteInfo->logo ?? asset('frontend/images/default.png')); ?>"
    }
  }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/gallery.blade.php ENDPATH**/ ?>