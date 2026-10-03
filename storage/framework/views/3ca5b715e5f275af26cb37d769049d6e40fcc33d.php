<?php $__env->startSection('title', $event->meta_title ?? $event->title); ?>
<?php $__env->startSection('description', $event->meta_description ?? ''); ?>

<?php $__env->startSection('content'); ?>
<main class="region region-content main">
    <p class="breadcrumb">
        <a href="<?php echo e(route('home')); ?>">Home</a>
        <a href="<?php echo e(route('news')); ?>">Newsroom</a>
        <a href="<?php echo e(route('events')); ?>">Events</a>
        <b><?php echo e($event->title); ?></b>
    </p>

    <div class="content flex">
        <div class="inner">
            <div class="hdg1-03">
                <p class="data">
                    <span class="label-02">Event</span>
                    
                    <span class="day"><?php echo e(\Carbon\Carbon::parse($event->date)->format('M. d, Y')); ?></span>
                    <span class="place">Hosted by Hioki Bangladesh</span>
                </p>
                <h1 class="hdg"><?php echo e($event->title); ?></h1>
                <p class="updata">Updated: <?php echo e($event->updated_at->format('M. d, Y')); ?></p>
            </div>

            
            <?php if(!empty($event->image)): ?>
                <div class="lyt-img-01 col1">
                    <ul class="item">
                        <li>
                            <div class="img">
                                <img src="<?php echo e(asset('uploads/events/' . $event->image)); ?>" alt="<?php echo e($event->title); ?>">
                            </div>
                        </li>
                    </ul>
                </div>
            <?php endif; ?>

            <?php echo $event->description; ?>


            <p class="btn-02 back">
                <a href="<?php echo e(route('events')); ?>">Back to Events</a>
            </p>
        </div>

        <div class="side">
            <nav id="local-menu-01">
                <ul>
                    <li>
                        <a href="<?php echo e(route('news')); ?>">Newsroom</a>
                        <ul>
                            <li><a href="<?php echo e(route('events')); ?>">Events</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/events_details.blade.php ENDPATH**/ ?>