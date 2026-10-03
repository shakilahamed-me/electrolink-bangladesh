<tbody id="cart-body">
    <?php $__currentLoopData = $cartInfos['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $cartInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr>
        <td>
            <div class="d-flex align-items-center">
                <img src="<?php echo e(asset($cartInfo['thumbnail'] ?? '/default.jpg')); ?>" alt="<?php echo e($cartInfo['name']); ?>" width="70" height="50" class="me-2 rounded">
                <div style="font-size: 12px;">
                    <a href="<?php echo e(route('dynamicUrl', ['slug' => $cartInfo['slug'] ?? 'not-found'])); ?>" class="text-dark"><?php echo e($cartInfo['name']); ?></a>
                </div>
            </div>
        </td>
        <td class="text-center">
            <div class="d-flex justify-content-center align-items-center quantity">
                <button class="quantity_btn" onclick="reductQuantity(<?php echo e($cartInfo['stock_id']); ?>)">
                    <i class="fa fa-minus"></i>
                </button>
                <input type="text" value="<?php echo e($cartInfo['quantity']); ?>" readonly>
                <button class="quantity_btn" onclick="increaseQuantity(<?php echo e($cartInfo['stock_id']); ?>)">
                    <i class="fa fa-plus"></i>
                </button>
            </div>
        </td>
        <td class="text-center" style="font-size: 12px">৳ <?php echo e($cartInfo['unit_price'] ?? 0); ?></td>
        <td class="text-center" style="font-size: 12px">৳ <?php echo e($cartInfo['net_price'] ?? 0); ?></td>
        <td class="text-center">
            <button class="btn btn-sm btn-danger" onclick="removeProduct(<?php echo e($cartInfo['stock_id']); ?>)">
                <i class="fa fa-trash"></i>
            </button>
        </td>
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody>

<?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/ajax/cart_view.blade.php ENDPATH**/ ?>