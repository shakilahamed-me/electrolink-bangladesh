<?php $__env->startSection('title', $services[0]->meta_title ?? ''); ?>
<?php $__env->startSection('description', $services[0]->meta_description ?? ''); ?>
<?php $__env->startSection('keyword', $services[0]->meta_key ?? ''); ?>
<?php $__env->startSection('image', $services[0]->thumbnail ?? imageNotFound()); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>

<?php $__env->startSection('content'); ?>

<main class="region region-content main">
    <div class="hdg1-01">
        <div>
            <h1 class="hdg"><?php echo e($decodedType); ?></h1>
        </div>
    </div>

    <p class="breadcrumb">
        <a href="<?php echo e(url('/')); ?>">Home</a>
        <a href="<?php echo e(route('support')); ?>">Service &amp; Support</a>
        <b><?php echo e($decodedType); ?></b>
    </p>

    <div class="content flex">
        <div class="inner">

            <ul class="nav-index-03 col2">
                <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li>
                        <a href="<?php echo e(route('supportServiceDetails', $service->slug)); ?>">
                            <div class="img">
                                <img src="<?php echo e($service->image ?? imageNotFound()); ?>" alt="<?php echo e($service->title); ?>" />
                            </div>
                            <div class="data">
                                <p><?php echo e($service->title); ?></p>
                            </div>
                        </a>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>

        <div class="side">
            <nav id="local-menu-01">
                <ul>
                    <li>
                        <a href="<?php echo e(route('support')); ?>">Service &amp; Support</a>
                        <ul>
                            <li><a href="<?php echo e(route('support.myhioki.login')); ?>">Login</a></li>
                            <li><a href="<?php echo e(route('support.faq')); ?>">FAQ</a></li>

                            <?php
                                $serviceTypes = $servicesTypes->pluck('type')->unique();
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

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/support_service.blade.php ENDPATH**/ ?>