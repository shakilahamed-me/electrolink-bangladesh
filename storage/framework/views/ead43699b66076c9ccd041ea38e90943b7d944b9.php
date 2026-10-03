<?php $__env->startSection('title', 'FAQ'); ?>
<?php $__env->startSection('description', 'Frequently Asked Questions'); ?>
<?php $__env->startSection('content'); ?>
    <div class="pageHeader">
        <div class="pageHeader_bg">
            <img src="<?php echo e(asset('frontend/images/faq/pageHeader_bg.png')); ?>" alt="page header" loading="lazy">
        </div>
        <div class="pageHeader_inner">
            <h1 class="pageHeader_title">FAQs</h1>
        </div>
    </div>
    <nav class="pankuzu">
        <div class="pankuzu_inner">
            <ul class="pankuzu_list">
                <li class="pankuzu_item"><a href="<?php echo e(url('/')); ?>">HOME</a></li>
                <li class="pankuzu_item"><a href="<?php echo e(url('/support')); ?>">Support</a></li>
                <li class="pankuzu_item">FAQs</li>
            </ul>
        </div>
    </nav>
    <div class="contents contents-noSide">
        <article class="contents_main">
            <section class="section">
                <div class="section_inner">
                    
                    
                    <div class="search">
                        <div class="search_inner">
                            <div class="search_list">
                                <dl class="search_item">
                                    <dt class="search_title">Filter by Product</dt>
                                    <dd class="search_content">
                                        <ul class="search_btns">
                                            <li class="search_btn <?php echo e(request('category') ? '' : 'search_btn-active'); ?>">
                                                <a href="<?php echo e(route('support.faq')); ?>">All</a>
                                            </li>
                                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mainCat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <li
                                                    class="search_btn <?php echo e(request('category') == $mainCat->id ? 'search_btn-active' : ''); ?>">
                                                    <a href="<?php echo e(route('support.faq', ['category' => $mainCat->id])); ?>">
                                                        <?php echo e(strtoupper($mainCat->name)); ?>

                                                    </a>
                                                </li>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </ul>

                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                    
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mainCat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $subCats = $childCategories->where('parent_id', $mainCat->id);
                            $faqsForMain = $faqList->where('category_id', $mainCat->id);
                        ?>

                        
                        <?php if(!$categoryId || $categoryId == $mainCat->id): ?>
                            <section class="section section-acc" data-acc='{"defaultOpen": true}' data-acc-root="open">
                                <div class="section_inner">
                                    <h3 class="section_accTitle" data-acc-btn="open"><?php echo e(strtoupper($mainCat->name)); ?></h3>

                                    <div class="section_accContent" data-acc-content="open" style="height: auto;">
                                        <?php if($subCats->count()): ?>
                                            <div class="search">
                                                <ul class="search_btns search_btns-min">
                                                    <li class="search_btn <?php echo e(!$subCategoryId ? 'search_btn-active' : ''); ?>">
                                                        <a
                                                            href="<?php echo e(route('support.faq', ['category' => $mainCat->id])); ?>">All</a>
                                                    </li>
                                                    <?php $__currentLoopData = $subCats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <li
                                                            class="search_btn <?php echo e($subCategoryId == $sub->id ? 'search_btn-active' : ''); ?>">
                                                            <a
                                                                href="<?php echo e(route('support.faq', ['category' => $mainCat->id, 'sub' => $sub->id])); ?>">
                                                                <?php echo e(strtoupper($sub->name)); ?>

                                                            </a>
                                                        </li>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </ul>
                                            </div>
                                        <?php endif; ?>

                                        <div class="faq">
                                            <div class="faq_inner">
                                                <ul class="faq_list">
                                                    <?php if($subCategoryId): ?>
                                                        <?php $__currentLoopData = $faqsForMain->where('sub_category_id', $subCategoryId); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <li class="faq_item">
                                                                <div class="faq_question"><a
                                                                        href="javascript:void(0)"><?php echo e($faq->question); ?></a>
                                                                </div>
                                                                <div class="faq_ans" style="display:none; padding-left:50px;">
                                                                    <?php echo $faq->answer; ?></div>
                                                            </li>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    <?php else: ?>
                                                        <?php $__currentLoopData = $faqsForMain; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <li class="faq_item">
                                                                <div class="faq_question"><a
                                                                        href="javascript:void(0)"><?php echo e($faq->question); ?></a>
                                                                </div>
                                                                <div class="faq_ans" style="display:none;padding-left:50px;">
                                                                    <?php echo $faq->answer; ?></div>
                                                            </li>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    <?php endif; ?>
                                                </ul>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <p class="mt60">If you cannot find the answer on the FAQ pages, please contact us from
                        <a href="<?php echo e(route('contactUs')); ?>">here</a>.
                    </p>
                </div>
            </section>
        </article>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('js'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const faqItems = document.querySelectorAll('.faq_item');

            faqItems.forEach(item => {
                const question = item.querySelector('.faq_question a');
                const answer = item.querySelector('.faq_ans');

                question.addEventListener('click', function() {
                    // Toggle visibility
                    if (answer.style.display === 'none' || answer.style.display === '') {
                        answer.style.display = 'block';
                    } else {
                        answer.style.display = 'none';
                    }
                });
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/faq.blade.php ENDPATH**/ ?>