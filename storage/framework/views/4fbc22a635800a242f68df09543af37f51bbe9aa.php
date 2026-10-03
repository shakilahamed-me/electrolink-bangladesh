<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

    
    <?php $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pageInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <url>
            <loc><?php echo e($pageInfo->page); ?></loc>
            <lastmod><?php echo e($pageInfo->lastmod); ?></lastmod>
            
            <changefreq><?php echo e($pageInfo->changefreq); ?></changefreq>
            <priority><?php echo e($pageInfo->priority); ?></priority>
        </url>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</urlset><?php /**PATH /home/uniqtahg/public_html/resources/views/sitemaps/pages.blade.php ENDPATH**/ ?>