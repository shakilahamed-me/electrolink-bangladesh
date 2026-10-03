

<table class="table table-bordered table-striped">
    <thead>
        <tr class="text-center">
            <th>#</th>
            <th>Attribute</th>
            <th>Value</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $itemInfo->itemAttributes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $attr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <input type="hidden" name="attribute_id[]" value="<?php echo e($attr->id); ?>">
            <tr>
                <td><?php echo e($key + 1); ?></td>
                <td><?php echo e($attr->attribute); ?></td>
                <td>
                    <input
                        type="<?php echo e($attr->type); ?>"
                        name="attribute_value[]"
                        class="form-control custom-input"
                        value="<?php echo e($attr->productAttribute->attribute_value ?? ''); ?>">
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>

<?php /**PATH /home/uniqtahg/public_html/resources/views/admins/products/__itemAttribute.blade.php ENDPATH**/ ?>