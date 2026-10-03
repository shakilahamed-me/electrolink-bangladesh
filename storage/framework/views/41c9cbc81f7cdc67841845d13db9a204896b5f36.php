<div class="row p-1">
    <div class="col-md-4">
        <p> Displaying <?php echo e(getDataFrom($datas)); ?> to <?php echo e(getDataTo($datas)); ?> of <?php echo e($datas->total()); ?> items</p>
    </div>
    <div class="col-md-8 d-flex flex-row-reverse">
        <?php echo $datas->links('pagination::bootstrap-4'); ?>

    </div>
</div>
<?php /**PATH /home/uniqtahg/public_html/resources/views/components/pagination.blade.php ENDPATH**/ ?>