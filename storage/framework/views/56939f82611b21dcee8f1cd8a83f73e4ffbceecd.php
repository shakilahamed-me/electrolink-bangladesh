<table class="table ">

<?php $__currentLoopData = $itemInfo->json_fields??[]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr>
        <td><strong><?php echo e($field->feature); ?></strong></td>
    <td>
            <input type="<?php echo e($field->feature_type); ?>" class="form-control custom-input" placeholder="feature value" name="<?php echo e($field->feature); ?>" required>
        </td>
    </tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>
<?php /**PATH /home/uniqtahg/public_html/resources/views/admins/ajax/item_features.blade.php ENDPATH**/ ?>