<?php $__env->startSection('title', $newsroomItems[0]->meta_title ?? 'Newsroom'); ?>
<?php $__env->startSection('description', $newsroomItems[0]->meta_description ?? 'Latest product and corporate news from our company.'); ?>
<?php $__env->startSection('keyword', $newsroomItems[0]->meta_keywords ?? 'news, updates, product news, corporate news'); ?>
<?php $__env->startSection('image', $newsroomItems[0]->image ?? imageNotFound()); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>



<?php $__env->startSection('content'); ?>

    <main class="region region-content main">
        <div data-drupal-messages-fallback class="hidden"></div>

        <div class="hdg1-01">
            <div>
                <h1 class="hdg">Newsroom</h1>
            </div>
            <!-- / .hdg1-01 -->
        </div>

        <p class="breadcrumb">
            <a href="<?php echo e(route('home')); ?>">Home</a><b>Newsroom</b>
        </p>

        <div class="content flex">
            <div class="inner">
                <div class="box-search-02">
                    <form class="views-exposed-form bef-exposed-form"
                        data-drupal-selector="views-exposed-form-content-list-news" action="#" method="get"
                        id="views-exposed-form-content-list-news" accept-charset="UTF-8">
                        <div class="box">
                            <dl>
                                <div>
                                    <dt>
                                        <label for="edit-created" id="year"><span>Year</span></label>
                                    </dt>
                                    <dd>
                                        <select id="edit-created" name="created">
                                            <option value="">All</option>
                                            <?php $__currentLoopData = $allYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $yr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($yr); ?>"
                                                    <?php echo e(request('created') == $yr ? 'selected' : ''); ?>><?php echo e($yr); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>

                                    </dd>
                                </div>
                                <div>
                                    <dt>
                                        <label for="edit-field-category-target-id"
                                            id="category"><span>Category</span></label>
                                    </dt>
                                    <dd>
                                        <select id="edit-field-category-target-id" name="field_category_target_id">
                                            <option value="All"
                                                <?php echo e(request('field_category_target_id') == 'All' ? 'selected' : ''); ?>>All
                                                News</option>
                                            <option value="Product"
                                                <?php echo e(request('field_category_target_id') == 'Product' ? 'selected' : ''); ?>>
                                                Product</option>
                                            <option value="Corporate"
                                                <?php echo e(request('field_category_target_id') == 'Corporate' ? 'selected' : ''); ?>>
                                                Corporate</option>
                                            <option value="News"
                                                <?php echo e(request('field_category_target_id') == 'News' ? 'selected' : ''); ?>>News
                                            </option>
                                        </select>

                                    </dd>
                                </div>
                            </dl>
                            <p class="btn-01">
                                <button type="submit"><span>Select</span></button>
                            </p>
                        </div>
                    </form>
                </div>

                <ul class="list-news-01 parallel">
                    <?php $__empty_1 = true; $__currentLoopData = $newsroomItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <li>
                            <a href="<?php echo e(route('news.details', $item->slug)); ?>">
                                <span class="txt"><?php echo e(Str::limit($item->title, 100)); ?></span>
                                <span class="data">
                                    <span class="day"><?php echo e(\Carbon\Carbon::parse($item->date)->format('M. d, Y')); ?></span>
                                    <span class="label-02"><?php echo e($item->category); ?></span>
                                </span>
                            </a>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <li>No news found for selected filters.</li>
                    <?php endif; ?>
                </ul>


                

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
  "@type": "CollectionPage",
  "name": "Newsroom",
  "description": "<?php echo e($newsroomItems[0]->meta_description ?? 'Latest product and corporate news from our company.'); ?>",
  "url": "<?php echo e(url()->current()); ?>",
  "image": "<?php echo e(asset($newsroomItems[0]->thumbnail ?? 'frontend/images/default.png')); ?>"
}
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/news.blade.php ENDPATH**/ ?>