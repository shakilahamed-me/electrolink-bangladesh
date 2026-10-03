<?php $__env->startSection('description', 'Tools Bangladesh'); ?>
<?php $__env->startSection('title', 'Tools'); ?>
<?php $__env->startSection('content'); ?>

    <section class="container">
        <div class="dashboard px-0">
            <!-- this is dashboard topbar -->
            <?php echo $__env->make('customers.layouts.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <!-- this is dashboard main -->
            <div class="dashboard_main_widget">
                <div class="row">
                    <!-- this is dashboard sidebar menu -->
                    <div class="col-lg-3">
                        <?php echo $__env->make('customers.layouts.sidemenu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </div>
                    <!-- this is dashboard main content -->
                    <div class="col-lg-9">

                        <?php echo $__env->yieldContent('customer_content'); ?>

                    </div>
                </div>
            </div>
        </div>
    </section>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/customers/layouts/master.blade.php ENDPATH**/ ?>