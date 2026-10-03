<?php $__env->startSection('title', 'Projects | Regenerative Agrotech Limited'); ?>
<?php $__env->startSection('description', 'Explore ongoing and completed agricultural projects of Regenerative Agrotech Limited including crop cultivation, livestock development, fodder production, and sustainable agro initiatives.'); ?>
<?php $__env->startSection('keyword', 'Regenerative Agrotech Projects, Sustainable Agriculture Projects, Agro Projects Bangladesh, Livestock Projects, Crop Farming Projects'); ?>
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
                            <h1><?php echo e($banner->title ?? 'Projects'); ?></h1>
                            <ul>
                                <li>
                                    <a href="<?php echo e(route('home')); ?>">Home</a>
                                </li>
                                <li><?php echo e($banner->title ?? 'Projects'); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Page Banner ======-->
        <!--====== Start Project Section ======-->
        <section class="agricko-project-sec pt-130 pb-190">
            <div class="container">
                <div class="row">
                    <?php $__currentLoopData = $projectList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <!--=== Agricko Project Item ===-->
                        <div class="agricko-project-item mb-40" data-aos="fade-up" data-aos-duration="1000">
                            <div class="thumbnail">
                                <img src="<?php echo e(asset($project->image)); ?>" alt="<?php echo e($project->title); ?>">
                                <div class="hover-overlay">
                                    <div class="hover-content-wrap">
                                        <div class="content">
                                            <h4><a href="<?php echo e(route('projects.details', $project->slug)); ?>"><?php echo e($project->title); ?></a></h4>
                                            <p><?php echo e($project->segment); ?></p>
                                        </div>
                                        <div class="icon-button">
                                            <a href="<?php echo e(route('projects.details', $project->slug)); ?>" class="icon-btn"><i
                                                    class="far fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>



                </div>
            </div>
        </section>
        <!--====== End Project Section ======-->

    </main>

<?php $__env->stopSection(); ?>
<?php $__env->startPush('schema'); ?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "Projects - Regenerative Agrotech Limited",
  "description": "A collection of sustainable agriculture and livestock development projects by Regenerative Agrotech Limited.",
  "url": "<?php echo e(url()->current()); ?>",
  "publisher": {
    "@type": "Organization",
    "name": "<?php echo e($siteInfo->name ?? 'Regenerative Agrotech Limited'); ?>",
    "logo": {
      "@type": "ImageObject",
      "url": "<?php echo e($siteInfo->logo ?? asset('frontend/images/logo.png')); ?>"
    }
  }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/project.blade.php ENDPATH**/ ?>