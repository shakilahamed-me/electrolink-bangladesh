<?php $__env->startSection('title', $products[0]->meta_title ?? ''); ?>
<?php $__env->startSection('description', $products[0]->meta_description ?? ''); ?>
<?php $__env->startSection('keyword', $products[0]->meta_key ?? ''); ?>
<?php $__env->startSection('image', $products[0]->thumbnail ?? imageNotFound()); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>


<?php $__env->startSection('content'); ?>


    <div class="pageHeader">
        <div class="pageHeader_bg"><img src="<?php echo e(asset('frontend/images/global/pageHeader_bg.png')); ?>" alt="Line up"
                loading="lazy">
        </div>
        <div class="pageHeader_inner">
            <div class="pageHeader_title">Line up</div>
        </div>
    </div>
    <nav class="pankuzu">
        <div class="pankuzu_inner">
            <ul class="pankuzu_list">
                <li class="pankuzu_item"><a href="<?php echo e(route('home')); ?>">HOME</a></li>
                <li class="pankuzu_item"><a href="#lineup">Line up</a></li>
                <li class="pankuzu_item">Free word search results</li>
            </ul>
        </div>
    </nav>
    <div class="contents">
        <article class="contents_main">
            <section class="section">
                <div class="section_inner">
                    <h1 class="headLine1" style="font-size:35px">Search by <?php echo e(request()->search); ?> </h1>
                    <p></p>
                    <div class="product" data-tab='{ "defaultOpen": 1  }'>
                        <div class="product_head">
                            <p class="product_result">
                                <?php echo e($products->count()); ?> hits </p>
                            <div class="product_headRight">
                                <ul class="product_countList">
                                    <li class="product_countItem">
                                        <a href="<?php echo e(route('compare.page')); ?>">Compare</a>
                                        <p class="product_countNum productsCount" id="compareCount" data-count="0"></p>
                                    </li>
                                </ul>
                                <ul class="product_tabs">
                                    <li class="product_tab product_tab-list"><a class="product_tab_a"
                                            href="javascript: void(0);"
                                            data-tab-btn="1"><span></span><span></span><span></span><span></span><span></span><span></span></a>
                                    </li>
                                    <li class="product_tab product_tab-grid"><a class="product_tab_a"
                                            href="javascript: void(0);"
                                            data-tab-btn="2"><span></span><span></span><span></span><span></span></a></li>

                                </ul>
                            </div>
                        </div>
                        <div class="product_body">
                            <div class="product_container">
                                <div class="list" data-tab-content="1">
                                    <ul class="list_items">
                                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li class="list_item">
                                                <div class="list_left">
                                                    <div class="list_img ">
                                                        <a href="<?php echo e(route('dynamicUrl', ['slug' => $product->slug])); ?>"><img
                                                                src="<?php echo e(asset($product->thumbnail)); ?>" alt=""
                                                                loading="lazy"></a>
                                                    </div>
                                                    <div class="list_btnArea">
                                                        <div class="list_link"><a
                                                                href="<?php echo e(route('dynamicUrl', ['slug' => $product->slug])); ?>">Learn
                                                                more</a></div>
                                                        <ul class="list_adds">
                                                            <li class="list_add list_add-comparison">
                                                                <label>
                                                                    <input type="checkbox" name="comparison"
                                                                        class="compare-checkbox"
                                                                        data-product-id="<?php echo e($product->id); ?>"><span
                                                                        class="list_addInner"><span
                                                                            class="list_addIcon"></span></span>
                                                                </label>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="list_right">
                                                    <p class="list_name">
                                                        <?php echo e($product->name); ?>

                                                    </p>
                                                    <div class="list_meta">
                                                        
                                                        <div class="list_stateArea">
                                                            <ul class="list_states">
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <p class="list_txt"><?php echo Str::limit($product->tagline, 100); ?></p>
                                                </div>
                                                <ul class="list_marks">
                                                    <?php $__currentLoopData = $product->productImage; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <li class="list_mark">
                                                            <img src="<?php echo e(asset($img->image)); ?>" alt=""
                                                                loading="lazy" title="<?php echo e($img->title ?? ''); ?>">
                                                        </li>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                                </ul>
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                                    </ul>
                                </div>
                                <div class="grid" data-tab-content="2">
                                    <ul class="grid_list">
                                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li class="grid_item">
                                                <div class="grid_img ">
                                                    <a href="<?php echo e(route('dynamicUrl', ['slug' => $product->slug])); ?>">
                                                        <img src="<?php echo e(asset($product->thumbnail)); ?>"
                                                            alt="<?php echo e($product->name); ?>" loading="lazy">
                                                        <ul class="grid_states">
                                                        </ul>
                                                    </a>
                                                </div>
                                                <div class="grid_body">
                                                    <div class="grid_content">
                                                        <p class="grid_name">
                                                            <?php echo e($product->name); ?>

                                                        </p>
                                                        
                                                        <p class="grid_txt"><?php echo Str::limit($product->tagline, 50); ?></p>
                                                    </div>
                                                    <div class="grid_btnArea">
                                                        <div class="grid_link"><a
                                                                href="<?php echo e(route('dynamicUrl', ['slug' => $product->slug])); ?>">Learn
                                                                more</a></div>
                                                        <ul class="grid_adds">
                                                            <li class="grid_add grid_add-comparison"><label>
                                                                    <input type="checkbox" name="price"
                                                                        class="compare-checkbox"
                                                                        data-product-id="<?php echo e($product->id); ?>">
                                                                    <span class="grid_addInner"><span
                                                                            class="grid_addIcon"></span></span></label>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </div>

                                <div class="grid grid-sp">
                                    <ul class="grid_list">
                                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li class="grid_item">
                                                <div class="grid_img ">
                                                    <a href="<?php echo e(route('dynamicUrl', ['slug' => $product->slug])); ?>">
                                                        <img src="<?php echo e(asset($product->thumbnail)); ?>"
                                                            alt="<?php echo e($product->name); ?>" loading="lazy">
                                                        <ul class="grid_states">
                                                        </ul>
                                                    </a>
                                                </div>
                                                <div class="grid_body">
                                                    <div class="grid_content">
                                                        <p class="grid_name">
                                                            DIGITAL MULTIMETER
                                                        </p>
                                                        <h2 class="grid_model"><a
                                                                href="<?php echo e(route('dynamicUrl', ['slug' => $product->slug])); ?>"><?php echo e($product->name); ?></a>
                                                        </h2>
                                                        <p class="grid_txt"><?php echo Str::limit($product->tagline, 80); ?></p>
                                                    </div>
                                                    <div class="grid_btnArea">
                                                        <div class="grid_link"><a
                                                                href="<?php echo e(route('dynamicUrl', ['slug' => $product->slug])); ?>">Learn
                                                                more</a></div>
                                                        <ul class="grid_adds">
                                                            <li class="grid_add grid_add-comparison"><label>
                                                                    <input type="checkbox" name="price"
                                                                        class="compare-checkbox"
                                                                        data-product-id="<?php echo e($product->id); ?>"><span
                                                                        class="grid_addInner"><span
                                                                            class="grid_addIcon"></span></span></label>
                                                            </li>

                                                        </ul>
                                                    </div>
                                                </div>
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </article>
        <div class="contents_side">
            <section class="sideSection">

                <div class="sideMenu">
                    <div class="sideMenu_head"><span>Search Product</span></div>
                    <div class="sideMenu_body">
                        <div class="sideMenu_list">
                            <dl class="sideMenu_item">
                                <dt>Free Word</dt>
                                <dd>
                                    <form class="sideMenu_search" action="#" method="get">
                                        <div class="sideMenu_form">
                                            <input type="text" name="fw" placeholder="Product or Model name"
                                                value="<?php echo e(request()->search); ?>">
                                            <button type="submit"></button>
                                        </div>
                                    </form>
                                </dd>
                            </dl>
                            <dl class="sideMenu_item">
                                <dt>Category</dt>
                                <dd>
                                    <div class="treeMenu" data-tree>
                                        <ul class="treeMenu_list" data-tree-list>
                                            <?php $__currentLoopData = $subCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $main): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <li class="treeMenu_item" data-tree-item>
                                                    <div class="treeMenu_itemHead" data-tree-head>
                                                        <a href="<?php echo e(route('dynamicUrl', ['slug' => $main->slug])); ?>"
                                                            class="treeMenu_name">
                                                            <?php echo e(strtoupper($main->name)); ?>

                                                        </a>
                                                        <?php if($main->childs && $main->childs->count() > 0): ?>
                                                            <button type="button" class="treeMenu_toggle"
                                                                data-tree-toggle></button>
                                                        <?php endif; ?>
                                                    </div>
                                                    
                                                    <?php if($main->childs && $main->childs->count() > 0): ?>
                                                        <ul class="treeMenu_list" data-tree-list>
                                                            <?php $__currentLoopData = $main->childs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <li class="treeMenu_item" data-tree-item>
                                                                    <div class="treeMenu_itemHead" data-tree-head>
                                                                        <a href="<?php echo e(route('dynamicUrl', ['slug' => $sub->slug])); ?>"
                                                                            class="treeMenu_name">
                                                                            <?php echo e($sub->name); ?>

                                                                        </a>
                                                                    </div>

                                                                    
                                                                    <?php if($sub->childs && $sub->childs->count() > 0): ?>
                                                                        <ul class="treeMenu_list" data-tree-list>
                                                                            <?php $__currentLoopData = $sub->childs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                <li class="treeMenu_item" data-tree-item>
                                                                                    <div class="treeMenu_itemHead"
                                                                                        data-tree-head>
                                                                                        <a href="<?php echo e(route('dynamicUrl', ['slug' => $child->slug])); ?>"
                                                                                            class="treeMenu_name">
                                                                                            <?php echo e($child->name); ?>

                                                                                        </a>
                                                                                    </div>
                                                                                </li>
                                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                        </ul>
                                                                    <?php endif; ?>
                                                                </li>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </ul>
                                                    <?php endif; ?>
                                                </li>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </ul>
                                    </div>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/product_search.blade.php ENDPATH**/ ?>