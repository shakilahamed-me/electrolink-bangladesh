<!-- Modal -->
<div class="modal-dialog ">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title" id="exampleModalLabel">Product Stock</h3>
        </div>
        <form action="<?php echo e(route('admin.stock.store')); ?>" method="post" id="ajax_form">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="product_id" value="<?php echo e($product_id); ?>">
            <div class="modal-body">
                <div class="row">
                    <div class="form-group col-md-12 col-sm-6">
                        <strong>Product Purchase Rate</strong>
                        <input type="number" class="form-control custom-input" name="purchase_rate" id="purchase_rate"
                            required placeholder="Product Purchase Rate" />
                        <?php if($errors->has('purchase_rate')): ?>
                            <span class="error"><?php echo e($errors->first('purchase_rate')); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="form-group col-md-12 col-sm-6">
                        <strong>Product Sell Rate</strong>
                        <input type="number" class="form-control custom-input" name="sell_rate" id="sell_rate"
                            required placeholder="Product Sell Rate" />
                        <?php if($errors->has('sell_rate')): ?>
                            <span class="error"><?php echo e($errors->first('sell_rate')); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="form-group col-md-12 col-sm-6">
                        <strong>Product Quantity</strong>
                        <input type="number" class="form-control custom-input" name="quantity" id="quantity" required
                            placeholder="Product Quantity" />
                        <?php if($errors->has('quantity')): ?>
                            <span class="error"><?php echo e($errors->first('quantity')); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" id="modal_close">Close</button>
                <button type="submit" class="btn btn-primary"  id="save-btn" type="submit">Save changes</button>
            </div>
        </form>
    </div>
</div>


<?php /**PATH /home/uniqtahg/public_html/resources/views/admins/products/__showStockModal.blade.php ENDPATH**/ ?>