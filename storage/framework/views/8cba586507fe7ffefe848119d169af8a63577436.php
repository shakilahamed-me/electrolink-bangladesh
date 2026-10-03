<?php $__env->startSection('title', $productInfo->meta_title ?? $productInfo->name); ?>
<?php $__env->startSection('description', $productInfo->meta_description); ?>
<?php $__env->startSection('keyword', $productInfo->meta_key); ?>
<?php $__env->startSection('image', $productInfo->thumbnail); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>

<?php $__env->startSection('content'); ?>

    <main>
        <!--====== Start Page Banner ======-->
        <section class="page-banner bg_cover"
            style="background-image: url(<?php echo e($productInfo->category_image ? asset($productInfo->category_image) : asset('frontend/images/innerpage/bg/page-banner.jpg')); ?>);">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="page-content text-center">
                            <h1><?php echo e($productInfo->name); ?></h1>
                            <ul>
                                <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                                <li><a href="<?php echo e(route('products')); ?>">Products</a></li>
                                <li><?php echo e($productInfo->name); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Page Banner ======-->

        <!--====== Start Project Details Section ======-->
        <section class="project-details-sec pt-60 pb-60">
            <div class="container">
                <div class="project-details-wrapper">
                    <div class="project-item">
                        <div class="thumbnail mb-40" data-aos="fade-up" data-aos-duration="1000">
                            <img src="<?php echo e(productImage($productInfo->thumbnail)); ?>" alt="<?php echo e($productInfo->name); ?>">
                        </div>

                        <div class="content" data-aos="fade-up" data-aos-duration="1200">
                            <h4 class="title mb-10"><?php echo e($productInfo->name); ?></h4>
                            <?php if($productInfo->tagline): ?>
                                <p class="tagline mb-20"><i><?php echo e($productInfo->tagline); ?></i></p>
                            <?php endif; ?>

                            <div class="details-content">
                                <?php if($productInfo->short_description): ?>
                                    <div class="short-description mb-30">
                                        <?php echo $productInfo->short_description; ?>

                                    </div>
                                <?php endif; ?>

                                <?php if($productInfo->descriptions->count() > 0): ?>
                                    <h5 class="mb-20">Product Overview</h5>
                                    <?php $__currentLoopData = $productInfo->descriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $descriptionInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="mb-30">
                                            <?php echo $descriptionInfo->details_segment; ?>

                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>

                                <?php if($productInfo->specifications->count() > 0): ?>
                                    <h5 class="mb-20">Specifications</h5>
                                    <div class="specification-content mb-30">
                                        <?php $__currentLoopData = $productInfo->specifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $specificationInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php echo $specificationInfo->details_segment; ?>

                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php endif; ?>

                                <?php if($productInfo->features->count() > 0): ?>
                                    <h5 class="mb-20">Features</h5>
                                    <div class="features-content mb-30">
                                        <?php $__currentLoopData = $productInfo->features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $featureInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php echo $featureInfo->details_segment; ?>

                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Project Details Section ======-->

        <!--====== Start Contact Section ======-->
        <?php if($siteInfo->whatsapp_number): ?>
        <section class="contact-section pt-60 pb-60 bg-light">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <div class="contact-box" data-aos="fade-up">
                            <h3 class="mb-20">Interested in this product?</h3>
                            <p class="mb-30">Contact us via WhatsApp for more information, pricing, or to place an order.</p>
                            <a href="https://wa.me/<?php echo e($siteInfo->WhatsApp_Number); ?>?text=Hi, I'm interested in <?php echo e(urlencode($productInfo->name)); ?>. Can you provide more details?" 
                               target="_blank" 
                               class="whatsapp-contact-btn">
                                <i class="fab fa-whatsapp"></i> Contact Us on WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php endif; ?>
        <!--====== End Contact Section ======-->

        <!--====== Start Catalog & Document Section ======-->
        <?php if($productInfo->catalog || $productInfo->manual): ?>
        <section class="catalog-document-sec pt-60 pb-60 bg-light">
            <div class="container">
                <div class="section-title text-center mb-40" data-aos="fade-up">
                    <span class="sub-title"><i class="flaticon-leaves"></i>Downloads</span>
                    <h2>Catalog & Documents</h2>
                </div>
                <div class="row justify-content-center">
                    <?php if($productInfo->catalog): ?>
                    <div class="col-lg-4 col-md-6 mb-20">
                        <div class="document-item p-4 text-center border rounded bg-white" data-aos="fade-up" data-aos-delay="100">
                            <i class="far fa-file-pdf fa-3x mb-3 text-danger"></i>
                            <h5>Product Catalog</h5>
                            <a href="<?php echo e(asset('storage/' . $productInfo->catalog)); ?>" target="_blank" class="main-btn mt-3">Download PDF</a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($productInfo->manual): ?>
                    <div class="col-lg-4 col-md-6 mb-20">
                        <div class="document-item p-4 text-center border rounded bg-white" data-aos="fade-up" data-aos-delay="200">
                            <i class="far fa-file-pdf fa-3x mb-3 text-primary"></i>
                            <h5>Instruction Manual</h5>
                            <a href="<?php echo e(asset('storage/' . $productInfo->manual)); ?>" target="_blank" class="main-btn mt-3">Download PDF</a>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>
        <!--====== End Catalog & Document Section ======-->

        <!--====== Start Related Product Section ======-->
        <?php if($productInfo->relatedProducts->count() > 0): ?>
        <section class="related-product-sec pt-80 pb-100">
            <div class="container">
                <div class="section-title text-center mb-55" data-aos="fade-up">
                    <span class="sub-title"><i class="flaticon-leaves"></i>Our Gallery</span>
                    <h2>Related Products</h2>
                </div>
                <div class="row">
                    <?php $__currentLoopData = $productInfo->relatedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <div class="agricko-service-item mb-40" data-aos="fade-up" data-aos-duration="1000">
                            <div class="modern-card">
                                <div class="thumbnail-wrap">
                                    <a href="<?php echo e(url($product->slug)); ?>">
                                        <img src="<?php echo e(productImage($product->thumbnail)); ?>" alt="<?php echo e($product->name); ?>">
                                    </a>
                                </div>
                                <div class="card-content">
                                    <h4 class="card-title"><a href="<?php echo e(url($product->slug)); ?>"><?php echo e($product->name); ?></a></h4>
                                    <a href="<?php echo e(url($product->slug)); ?>" class="view-more-btn">View More <i class="far fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
        <?php endif; ?>
        <!--====== End Related Product Section ======-->
    </main>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('schema'); ?>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Product",
        "name": "<?php echo e($productInfo->name); ?>",
        "description": "<?php echo e($productInfo->meta_description); ?>",
        "url": "<?php echo e(url()->current()); ?>",
        "image": "<?php echo e($productInfo->thumbnail); ?>",
        "brand": {
            "@type": "Brand",
            "name": "Unique Prime Engineering Solutions"
        }
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/product_details.blade.php ENDPATH**/ ?>