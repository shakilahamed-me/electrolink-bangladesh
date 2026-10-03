  <h2 class="hdg2-01">Featured Products</h2>
  <ul class="top-businesses-index-01">
      <?php $__currentLoopData = $randomProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <li>
              <a href="<?php echo e(route('dynamicUrl', ['slug' => $product->slug])); ?>">
                  <img src="<?php echo e(asset($product->thumbnail)); ?>" alt="<?php echo e($product->name); ?>">
                  <b><?php echo e($product->name); ?></b>
              </a>
              <div class="data-catch_list">
                  <ul class="list-01">
                      <li><?php echo Str::limit($product->short_description, 100); ?></li>
                  </ul>
              </div>
          </li>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

  </ul>
<?php /**PATH /home/uniqtahg/public_html/resources/views/website/sections/random_product.blade.php ENDPATH**/ ?>