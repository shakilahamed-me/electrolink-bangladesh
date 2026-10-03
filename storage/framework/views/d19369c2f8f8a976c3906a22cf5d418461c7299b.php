<?php $__env->startSection('title', 'Download | Kyoritsu Bangladesh'); ?>
<?php $__env->startSection('description', 'Download catalogs and manuals of all Kyoritsu products. Find all product guides and manuals here.'); ?>
<?php $__env->startSection('keywords', 'Kyoritsu products, product download, catalog, manual, support, subcategory download'); ?>
<?php $__env->startSection('image', asset('frontend/images/page_header/ph_download.png')); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>

<?php $__env->startSection('content'); ?>
    <div class="pageHeader">
        <div class="pageHeader_bg">
            <img src="<?php echo e(asset('frontend/images/page_header/ph_download.png')); ?>" alt="page-header" loading="lazy">
        </div>
        <div class="pageHeader_inner">
            <h1 class="pageHeader_title" style="color: #ffffff;">DOWNLOAD</h1>
        </div>
    </div>

    <nav class="pankuzu">
        <div class="pankuzu_inner">
            <ul class="pankuzu_list">
                <li class="pankuzu_item"><a href="<?php echo e(route('home')); ?>">HOME</a></li>
                <li class="pankuzu_item">DOWNLOAD</li>
            </ul>
        </div>
    </nav>
    <div class="contents contents-noSide">
        <article class="contents_main">
            <div class="model">
                <div class="model_inner">
                    
                    <div class="model_head">
                        <ul class="model_jumps5">
                            <?php $__currentLoopData = $subCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($sub->products->count() > 0): ?>
                                    <li class="model_jump">
                                        <a href="#cat<?php echo e($sub->id); ?>"><span><?php echo e(strtoupper($sub->name)); ?></span></a>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                        <p class="mt70-pc mt40-sp color-gray font-s indent12e">
                            Information in the catalog is subject to change.<br>
                        </p>
                    </div>

                    <div class="model_body">
                        <ul class="model_list">
                            
                            <?php $__currentLoopData = $subCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($sub->products->count() > 0): ?>
                                    <li class="model_item" id="cat<?php echo e($sub->id); ?>">
                                        <h2 class="headLine2"><?php echo e(strtoupper($sub->name)); ?></h2>

                                        <div class="scrollTable">
                                            <table class="model_table model_table-download">
                                                <thead>
                                                    <tr>
                                                        <th>Product Name</th>
                                                        <th>Download</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $__currentLoopData = $sub->products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <tr class="downloads_name downloads_name-doc">
                                                            <td><?php echo e($p->name); ?></td>
                                                            <td class="pr15 pl15 pb10-pc pb5-sp">
                                                                <ul class="model_downloads model_downloads-global">

                                                                    <?php if($p->catalog): ?>
                                                                        <li class="model_download">
                                                                            <a href="<?php echo e(asset('storage/' . $p->catalog)); ?>"
                                                                                target="_blank">
                                                                                Catalog
                                                                            </a>
                                                                        </li>
                                                                    <?php endif; ?>

                                                                    <?php if($p->manual): ?>
                                                                        <li class="model_download">
                                                                            <a href="<?php echo e(asset('storage/' . $p->manual)); ?>"
                                                                                target="_blank">
                                                                                Manual
                                                                            </a>
                                                                        </li>
                                                                    <?php endif; ?>

                                                                </ul>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>

                </div>
            </div>
        </article>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/download.blade.php ENDPATH**/ ?>