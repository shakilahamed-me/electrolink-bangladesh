
<?php $__env->startSection('title', 'Delivery Charge Set'); ?>
<?php $__env->startPush('css'); ?>
<style>
    .table th,
    .table td {
        padding: 0.2rem 0.2rem;
         !important;
    }
</style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<div class="row mb-1">
    <div class="col-8">
        <h2 class="content-header-title float-left mb-0">Delivery Charge Set</h2>
    </div>
    <div class="col-4 d-flex flex-row-reverse">

    </div>
</div>
<div class="content-body">
    <!-- Basic Tables start -->
    <div class="row" id="basic-table">
        <div class="col-12">
            <div class="card">

                <div class="card-body">
                    <form action="" method="get" class="row">

                        <div class="col-md-2 col-sm-6 form-group">
                            <strong>Area Name:</strong>
                            <input class="form-control custom-input" name="name" placeholder="Area Name Here"
                                value="<?php echo e(request()->name); ?>">
                        </div>
                        <div class="col-md-2 col-sm-6 form-group">
                            <strong></strong><br>
                            <button type="submit" class="btn-icon btn btn-primary btn-round btn-sm ">
                                <i data-feather='search'></i>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="text-center">Sl/No</th>
                                <th class="text-center">Division Name</th>
                                <th class="text-center">District Name</th>
                                <th class="text-center">Thana Name</th>
                                <th class="text-center">Union Name</th>
                                <th class="text-center">Delivery Charge</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $dataList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="text-center"><?php echo e(++$key); ?></td>
                                <td class="text-center"><?php echo e($data->division_name); ?><br><?php echo e($data->division_bangla_name); ?>

                                </td>
                                <td class="text-center"><?php echo e($data->district_name); ?><br><?php echo e($data->district_bangla_name); ?>

                                </td>
                                <td class="text-center"><?php echo e($data->thana_name); ?><br><?php echo e($data->thana_bangla_name); ?></td>
                                <td class="text-center"><?php echo e($data->union_name); ?><br><?php echo e($data->union_bangla_name); ?></td>
                                <td class="text-center">
                                    <input type="hidden" id="union_<?php echo e($data->union_id); ?>" value="<?php echo e($data->union_id); ?>">
                                    <input class="form-control custom-input" type="number"
                                        id="delivery_charge_<?php echo e($data->union_id); ?>" placeholder="Delivery Charge"
                                        value="<?php echo e($data->delivery_charge??0); ?>" onfocusout="updateDeliveryCharge(<?php echo e($data->union_id); ?>)">
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <div class="row mt-1 mr-1 ">
                    <div class="col-md-4 ">
                        <p>Displaying <?php echo e(getDataFrom($dataList)); ?> to <?php echo e(getDataTo($dataList)); ?> of <?php echo e($dataList->total()); ?> items</p>
                    </div>
                    <div class="col-md-8 d-flex flex-row-reverse">
                        <?php echo $dataList->links('pagination::bootstrap-4'); ?>

                    </div>
                </div>


            </div>
        </div>
    </div>
    <!-- Basic Tables end -->
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
<script>
    function updateDeliveryCharge(unionId) {
        var delivery_charge = $("#delivery_charge_"+unionId).val();
        $.ajax({
            type: 'POST',
            url: "<?php echo e(route('admin.delivery.chargeSet')); ?>",
            data: {
                id: unionId,
                delivery_charge: delivery_charge,
                _token: '<?php echo e(csrf_token()); ?>'
            },
            success: function(responseData) {
              if(responseData.status==true){
                successMessage(responseData.message);
                if(responseData.redirectUrl)
                  setTimeout(function()  {  document.location.href = responseData.redirectUrl; }, 1500);

              }else if(responseData.status==false){
                if(responseData.errorMessage)
                  errorMessage(responseData.errorMessage);
                if(responseData.warningMessage)
                  warningMessage(responseData.warningMessage)
                if(responseData.redirectUrl)
                  setTimeout(function()  {  document.location.href = responseData.redirectUrl; }, 1500)

              }
            },
            error:function (response){
                // errorMessage()
            }
        });
    }
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/delivery/delivery_area_list.blade.php ENDPATH**/ ?>