   <div class="top-businesses-area-01">
       <div class="inner-01">
           <div class="title">
               <h2 class="hdg2-01">Products</h2>
           </div>
           <div class="js-top-more-01">
               <ul class="panel-01">
                   <?php $__currentLoopData = $categoryList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                       <li>
                           <a href="<?php echo e(route('dynamicUrl', ['slug' => $sub->slug])); ?>">
                               <div class="img">
                                   <img src="<?php echo e(asset($sub->image)); ?>" alt="<?php echo e($sub->name); ?>" width="60"
                                       height="60" loading="lazy"
                                       onerror="this.onerror=null;this.src='<?php echo e(asset('frontend/images/no-image.png')); ?>';"
                                       style="object-fit: cover; border-radius: 4px;">
                               </div>
                               <b><?php echo e($sub->name); ?></b>
                           </a>
                       </li>
                   <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
               </ul>


           </div>
           <!-- / .inner-01 -->
       </div>
       <!-- / .top-businesses-area-01 -->
   </div>
<?php /**PATH /home/uniqtahg/public_html/resources/views/website/sections/category.blade.php ENDPATH**/ ?>