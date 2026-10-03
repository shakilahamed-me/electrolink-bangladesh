<?php $__env->startSection('title', $projectInfo->title); ?>
<?php $__env->startSection('description', $projectInfo->meta_description); ?>
<?php $__env->startSection('keyword', $projectInfo->meta_keywords); ?>
<?php $__env->startSection('image', asset($projectInfo->image)); ?>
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
                        <h1>Project Details</h1>
                        <ul>
                            <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                            <li>Project Details</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Page Banner ======-->

    <!--====== Start Project Details Section ======-->
    <section class="project-details-sec pt-60">
        <div class="container">
            <div class="project-details-wrapper">
                <div class="project-item">
                    <div class="thumbnail" data-aos="fade-up" data-aos-duration="1000">
                        <img src="<?php echo e(asset($projectInfo->image)); ?>"
                            alt="<?php echo e($projectInfo->title); ?>">
                    </div>

                    <div class="content" data-aos="fade-up" data-aos-duration="1200">
                        <h4 class="title"><?php echo e($projectInfo->title); ?></h4>

                        <?php $__currentLoopData = $projectInfo->contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $descriptionInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo $descriptionInfo->details_segment; ?>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Project Details Section ======-->

     <!--====== Start Project Section ======-->
    <section class="recent-project-sec pt-80 pb-190">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title text-center mb-55" data-aos="fade-up" data-aos-duration="1000">
                        <span class="sub-title"><i class="flaticon-leaves"></i>Recent Projects</span>
                        <h2>Similar Agricultural Initiatives</h2>


                    </div>
                </div>
            </div>
            <div class="row">
                <?php $__currentLoopData = $projectsList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <!--=== Agricko Project Item ===-->
                    <div class="agricko-project-item mb-40" data-aos="fade-up" data-aos-duration="<?php echo e(1000 + $loop->index * 200); ?>">
                        <div class="thumbnail">
                            <img src="<?php echo e(asset($project->image)); ?>"
                                alt="<?php echo e($project->title); ?>">
                            <div class="hover-overlay">
                                <div class="hover-content-wrap">
                                    <div class="content">
                                        <h4><?php echo e($project->title); ?></h4>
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
  "@type": "Project",
  "name": "Agricultural Development Project",
  "description": "A sustainable agricultural project focusing on regenerative farming, soil health, and eco-friendly practices in Bangladesh.",
  "image": "<?php echo e(asset('frontend/images/innerpage/project/project-single1.jpg')); ?>",
  "url": "<?php echo e(url()->current()); ?>",
  "creator": {
    "@type": "Organization",
    "name": "Regenerative Agrotech Limited"
  }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/project_details.blade.php ENDPATH**/ ?>