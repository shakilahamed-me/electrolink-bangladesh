<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <?php $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <sitemap>
        <loc><?php echo e($page); ?></loc>
    </sitemap>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</sitemapindex><?php /**PATH /home/uniqtahg/public_html/resources/views/sitemaps/sitemap.blade.php ENDPATH**/ ?>