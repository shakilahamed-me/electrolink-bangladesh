<?php $__env->startSection('title', $service->meta_title ?? ''); ?>
<?php $__env->startSection('description', $service->meta_description ?? ''); ?>
<?php $__env->startSection('keyword', $service->meta_keywords ?? ''); ?>
<?php $__env->startSection('image', $service->image ?? imageNotFound()); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>

<?php $__env->startSection('content'); ?>
    <main class="region region-content main">
        <div class="hdg1-01">
            <div>
                <h1 class="hdg"><?php echo e($service->title); ?></h1>
            </div>
        </div>

        <p class="breadcrumb">
            <a href="<?php echo e(url('/')); ?>">Home</a>
            <a href="<?php echo e(route('support')); ?>">Service & Support</a>
             <a href="<?php echo e(route('support.service', ['typeSlug' => Str::slug($service->type)])); ?>"><?php echo e($service->type); ?></a>
            <b><?php echo e($service->title); ?></b>
        </p>

        <div class="content flex">
            <div class="inner">
                <h2 class="hdg2-01"><?php echo e($service->tag_line ?? $service->title); ?></h2>
                <div>
                    <?php $__currentLoopData = $service->contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $descriptionInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php echo $descriptionInfo->details_segment; ?>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div class="side">
                <nav id="local-menu-01">
                    <ul>
                        <li>
                            <a href="<?php echo e(route('support')); ?>">Service & Support</a>
                            <ul>
                                <li><a href="<?php echo e(route('support.myhioki.login')); ?>">Login</a></li>
                                <li><a href="<?php echo e(route('support.faq')); ?>">FAQ</a></li>
                                
                                <?php
                                    $serviceTypes = $services->pluck('type')->unique();
                                ?>

                                 <?php $__currentLoopData = $serviceTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <a href="<?php echo e(route('support.service', ['typeSlug' => Str::slug($type)])); ?>">
                                        <?php echo e($type); ?>

                                    </a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                <li><a href="#">Discontinued/Replacement Products</a></li>
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/service_details.blade.php ENDPATH**/ ?>