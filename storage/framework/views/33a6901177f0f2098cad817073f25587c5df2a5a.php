<?php $__env->startSection('title', $news->meta_title ?? $news->title ?? 'Newsroom'); ?>
<?php $__env->startSection('description', $news->meta_description ?? Str::limit(strip_tags($news->description), 160)); ?>
<?php $__env->startSection('keyword', $news->meta_keywords ?? 'news, updates, product news, corporate news'); ?>
<?php $__env->startSection('image', asset($news->thumbnail ?? 'frontend/images/default.png')); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>
<?php $__env->startSection('content'); ?>

    <main class="region region-content main">
        <div data-drupal-messages-fallback class="hidden"></div>

        <p class="breadcrumb">
            <a href="<?php echo e(route('home')); ?>">Home</a>
            <a href="<?php echo e(route('news')); ?>">Newsroom</a>
            <b><?php echo e($news->title); ?></b>
        </p>


        <div class="content flex">
            <div class="inner">
                <div class="news-old">
                    <div class="hdg1-03">
                        <div>

                            <p class="data">
                                <span class="label-02"><?php echo e($news->category); ?></span>
                                <span class="day"><?php echo e(\Carbon\Carbon::parse($news->date)->format('M. d, Y')); ?></span>
                            </p>
                            <h1 class="hdg"><?php echo e($news->title); ?></h1>
                        </div>
                        <!-- / .hdg1-01 -->
                    </div>

                    <div class="lyt-img-02 right">
                        <div class="txt">
                            <?php echo $news->description; ?>

                        </div>
                        <!-- / .lyt-image-02 -->
                    </div>

                    <ul class="link-list-01"></ul>

                    <p class="btn-02 back">
                        <a href="<?php echo e(route('news')); ?>">Newsroom</a>
                    </p>
                </div>
                <!-- / .inner -->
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
                    <!-- / #local-menu-01 -->
                </nav>

                <!-- / .side -->
            </div>
            <!-- / .content -->
        </div>
    </main>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('schema'); ?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "NewsArticle",
  "headline": "<?php echo e($news->title); ?>",
  "datePublished": "<?php echo e(\Carbon\Carbon::parse($news->date)->toIso8601String()); ?>",
  "dateModified": "<?php echo e(\Carbon\Carbon::parse($news->updated_at)->toIso8601String()); ?>",
  "author": {
    "@type": "Organization",
    "name": "Hioki Bangladesh"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Hioki Bangladesh",
    "logo": {
      "@type": "ImageObject",
      "url": "<?php echo e(asset('frontend/images/logo.png')); ?>"
    }
  },
  "description": "<?php echo e($news->meta_description ?? Str::limit(strip_tags($news->description), 160)); ?>",
  "image": "<?php echo e(asset($news->image ?? 'frontend/images/default.png')); ?>",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "<?php echo e(url()->current()); ?>"
  }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/news_details.blade.php ENDPATH**/ ?>