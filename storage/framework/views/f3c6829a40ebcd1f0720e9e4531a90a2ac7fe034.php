<div class="table-responsive">
    <?php if(Browser::isDesktop()): ?>
        <table class="table">
            <thead>
                <tr>
                    <?php $__currentLoopData = $tableHeaders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $headTitle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <th class="text-center"><?php echo e($headTitle); ?></th>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $datas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                <tr>
                        <td class="text-center"><?php echo e(++$key); ?></td>
                        <?php $__currentLoopData = $dataFields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key1 => $dataField): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <td class="<?php echo e($dataField['class'] ?? ''); ?>">
                                <?php if(!empty($dataField['isImage']) && $dataField['isImage']): ?>
                                    <img src="<?php echo e($data->{$dataField['fieldName'] ?? ''}); ?>"
                                        height="<?php echo e($dataField['height']); ?>" width="<?php echo e($dataField['width']); ?>" onerror="this.onerror=null;this.src='<?php echo e(imageNotFound()); ?>';">
                                <?php elseif(!empty($dataField['isArray']) && $dataField['isArray'] && empty($dataField['hasSubField'])): ?>
                                    <?php $__currentLoopData = $data->{$dataField['fieldName'] ?? []}; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dataKey => $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if(!empty($dataField['isMultiDimentionArray']) && $dataField['isMultiDimentionArray']): ?>
                                            <?php $__currentLoopData = $field; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fieldKey => $fieldValue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <li><?php echo e($fieldKey); ?>:<?php echo e($fieldValue); ?></li>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php else: ?>
                                            <li><?php echo e($field); ?></li>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php elseif(!empty($dataField['hasSubField']) && $dataField['hasSubField']): ?>
                                    <?php if(!empty($dataField['isImage']) && $dataField['isImage']): ?>
                                        <img src="<?php echo e($data->{$dataField['fieldName']}?->{$dataField['subFieldName'] ?? ''}); ?>"
                                            height="<?php echo e($dataField['height']); ?>" width="<?php echo e($dataField['width']); ?>" onerror="this.onerror=null;this.src='<?php echo e(imageNotFound()); ?>';">
                                    <?php elseif(!empty($dataField['isArray']) && $dataField['isArray']): ?>

                                        <?php $__currentLoopData = $data->{$dataField['fieldName']} ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dataKey => $subData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li><?php echo $subData->{$dataField['subFieldName']}; ?></li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                        <?php echo e($data->{$dataField['fieldName']}?->{$dataField['subFieldName'] ?? ''}); ?>

                                    <?php endif; ?>
                                <?php else: ?>
                                    <?php echo e($data->{$dataField['fieldName'] ?? ''}); ?>

                                <?php endif; ?>
                            </td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php if($data->hasRoute): ?>
                            <td class="text-center">
                                
                                  <?php $__currentLoopData = $data->routes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $routeKey => $routeInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a href="<?php echo e($routeInfo['route'] ?? null); ?>"
                                        title="<?php echo e($routeInfo['title'] ?? null); ?>"
                                        class="btn btn-sm btn-icon <?php echo e($routeInfo['class'] ?? ''); ?> <?php echo e($routeInfo['modal'] ?? false ? 'btn_modal' : ''); ?>"
                                        <?php if(($routeInfo['icon'] ?? '') === 'eye'): ?> target="_blank" <?php endif; ?>>

                                        <?php if(!is_null($routeInfo['icon'] ?? null)): ?>
                                            <i data-feather='<?php echo e($routeInfo['icon'] ?? null); ?>'></i>
                                        <?php endif; ?>
                                        <?php if(!is_null($routeInfo['text'] ?? null)): ?>
                                            <?php echo e($routeInfo['text'] ?? null); ?>

                                        <?php endif; ?>
                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <th colspan="<?php echo e(count($tableHeaders)); ?>" class="text-center text-danger "> No Data Available </th>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php else: ?>
        <table class="table">
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $datas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $rowClass = rowClass($key);
                    ?>
                    <?php $__currentLoopData = $tableHeaders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key1 => $dataHeader): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="<?php echo $rowClass; ?>">
                            <th class="text-left"><?php echo e($dataHeader); ?></th>
                            <?php if($key1 != 0 && $key1 != count($tableHeaders) - 1): ?>
                                <td class="<?php echo e($dataFields[$key1 - 1]['class'] ?? ''); ?>">
                                    <?php if(!empty($dataFields[$key1 - 1]['isImage']) && $dataFields[$key1 - 1]['isImage']): ?>
                                        <img src="<?php echo e($data->{$dataFields[$key1 - 1]['fieldName'] ?? ''}); ?>"
                                            height="<?php echo e($dataFields[$key1 - 1]['height']); ?>"
                                            width="<?php echo e($dataFields[$key1 - 1]['width']); ?>" onerror="this.onerror=null;this.src='<?php echo e(imageNotFound()); ?>';">
                                    <?php elseif(
                                        !empty($dataFields[$key1 - 1]['isArray']) &&
                                            $dataFields[$key1 - 1]['isArray'] &&
                                            empty($dataFields[$key1 - 1]['hasSubField'])): ?>
                                        <?php $__currentLoopData = $data->{$dataFields[$key1 - 1]['fieldName'] ?? []}; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $arrayKey => $arrayValue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if(!empty($dataFields[$key1 - 1]['isMultiDimentionArray']) && $dataFields[$key1 - 1]['isMultiDimentionArray']): ?>
                                                <?php $__currentLoopData = $arrayValue; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $multiArrayKey => $multiArrayValue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <li><?php echo e($multiArrayKey); ?>:<?php echo e($multiArrayValue); ?></li>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <?php else: ?>
                                                <li><?php echo e($arrayValue); ?></li>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php elseif(!empty($dataFields[$key1 - 1]['hasSubField']) && $dataFields[$key1 - 1]['hasSubField']): ?>
                                        <?php echo e($data->{$dataFields[$key1 - 1]['fieldName']}?->{$dataFields[$key1 - 1]['subFieldName'] ?? ''}); ?>

                                    <?php else: ?>
                                        <?php echo e($data->{$dataFields[$key1 - 1]['fieldName'] ?? ''}); ?>

                                    <?php endif; ?>
                                </td>
                            <?php elseif($key1 == 0): ?>
                                <td class="text-center"><?php echo e(++$key); ?></td>
                            <?php elseif($key1 == count($tableHeaders) - 1): ?>
                                <td class="text-center">
                                <?php if($data->hasRoute): ?>
                                    

                                    <?php $__currentLoopData = $data->routes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $routeKey => $routeInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <a href="<?php echo e($routeInfo['route'] ?? null); ?>"
                                                title="<?php echo e($routeInfo['title'] ?? null); ?>"
                                                class="btn btn-sm btn-icon <?php echo e($routeInfo['class'] ?? ''); ?> <?php echo e($routeInfo['modal'] ?? false ? 'btn_modal' : ''); ?>"
                                                <?php if(($routeInfo['icon'] ?? '') === 'eye'): ?> target="_blank" <?php endif; ?>>

                                                <?php if(!is_null($routeInfo['icon'] ?? null)): ?>
                                                    <i data-feather='<?php echo e($routeInfo['icon'] ?? null); ?>'></i>
                                                <?php endif; ?>
                                                <?php if(!is_null($routeInfo['text'] ?? null)): ?>
                                                    <?php echo e($routeInfo['text'] ?? null); ?>

                                                <?php endif; ?>
                                            </a>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <th colspan="2" class="text-center text-danger "> No Data Available </th>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php $__env->startPush('js'); ?>
    <script>
        $(document).ready(function() {
            feather.replace();
        });
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH /home/uniqtahg/public_html/resources/views/components/base-table.blade.php ENDPATH**/ ?>