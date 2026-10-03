<!-- Modal -->
<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title" id="exampleModalLabel">Order Status Logs</h3>
        </div>

        <div class="modal-body">
            <form action="<?php echo e(route('admin.order.changeStatus')); ?>" method="post" id="ajax_form" class="row">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="order_id" value="<?php echo e($orderInfo->id); ?>">

                <div class="form-group col-md-12 col-sm-12 col-lg-6">
                    <strong>Track Url</strong>
                    <input type="text" class="form-control custom-input" name="track_url"
                        placeholder="Write track url" id="track_url" />
                </div>
                <div class="form-group col-md-12 col-sm-12 col-lg-6">
                    <strong>Order Status </strong>
                    <select class="form-control custom-input" name="order_status_id" required>
                        <option value="">--Select A Status--</option>
                        <?php $__currentLoopData = $statusList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $statusInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($statusInfo->id); ?>"><?php echo e($statusInfo->office_label); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="form-group col-12">
                    <strong>Note</strong>
                    <textarea rows="4" class="form-control custom-input" name="note" id="note" placeholder="Write Note If Any"></textarea>
                </div>

                <div class="col-12 text-right">
                    <button type="submit" class="btn btn-primary " id="save-btn" type="submit">Save changes</button>
                </div>
            </form>
            <div class="row mt-1">
                <div class="col-12">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="text-center">Sl/No</th>
                                <th class="text-center">Date & Time</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Track Url</th>
                                <th class="text-center">Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $orderInfo->getAllStatusLogs()->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $statusInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="text-center"><?php echo e($loop->iteration); ?></td>
                                    <td class="text-center"><?php echo e($statusInfo->date_time); ?></td>
                                    <td class="text-center">
                                        <span class="badge" style="background-color: <?php echo e($statusInfo->bg_color); ?>;color:<?php echo e($statusInfo->font_color); ?>;"><?php echo e($statusInfo->office_label); ?></span>
                                    </td>
                                    <td>
                                        <?php if(!is_null($statusInfo->track_url)): ?>
                                            <a href="<?php echo e($statusInfo->track_url); ?>" target="_blank"><?php echo e($statusInfo->track_url); ?></a>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo e($statusInfo->note); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary close-modal" data-dismiss="modal"
                aria-label="Close">Close</button>
        </div>

    </div>
</div>
<?php /**PATH /home/uniqtahg/public_html/resources/views/admins/order/order_status_logs.blade.php ENDPATH**/ ?>