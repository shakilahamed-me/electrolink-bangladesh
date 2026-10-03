<?php $__env->startSection('title', $eventItems[0]->meta_title ?? 'Events'); ?>
<?php $__env->startSection('description', $eventItems[0]->meta_description ?? 'Check out our latest events and updates.'); ?>
<?php $__env->startSection('keyword', $eventItems[0]->meta_keywords ?? 'events, company news, updates'); ?>
<?php $__env->startSection('image', $eventItems[0]->image ?? imageNotFound()); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>


<?php $__env->startSection('content'); ?>
<main class="region region-content main">
    <div class="hdg1-01">
        <div>
            <h1 class="hdg">Events</h1>
        </div>
    </div>

    <p class="breadcrumb">
        <a href="<?php echo e(route('home')); ?>">Home</a>
        <a href="<?php echo e(route('news')); ?>">Newsroom</a>
        <b>Events</b>
    </p>

    <div class="content flex">
        <div class="inner">
            <ul class="list-news-01 row">
                <?php $__empty_1 = true; $__currentLoopData = $eventItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li>
                        <a href="<?php echo e(route('events.details', $event->slug)); ?>">
                            <span class="txt"><?php echo e($event->title); ?></span>
                            <span class="data">
                                <span class="day"><?php echo e(\Carbon\Carbon::parse($event->date)->format('M d, Y')); ?></span>
                                <span class="label-02">Event</span>
                                
                            </span>
                        </a>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <li>No events available at the moment.</li>
                <?php endif; ?>
            </ul>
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

<?php $__env->startPush('schema'); ?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "Events",
  "description": "<?php echo e($eventItems[0]->meta_description ?? 'Check out our latest events and updates.'); ?>",
  "url": "<?php echo e(url()->current()); ?>",
  "image": "<?php echo e(asset($eventItems[0]->thumbnail ?? 'frontend/images/default.png')); ?>"
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/events.blade.php ENDPATH**/ ?>