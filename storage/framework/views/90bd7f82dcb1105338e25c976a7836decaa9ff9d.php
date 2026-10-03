
<?php $__env->startSection('title', 'Item Edit'); ?>
<?php $__env->startSection('content'); ?>
    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">Item Edit</h2>
        </div>
        <div class="col-4 d-flex flex-row-reverse">
            <a class="btn btn-primary btn-round btn-sm " href="<?php echo e(route('admin.item.index')); ?>">List View</a>
        </div>
    </div>

    <div class="content-body">
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="<?php echo e(route('admin.item.update')); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" value="<?php echo e($dataInfo->id); ?>" name="id">
                            <div class="col-md-4 col-sm-6 form-group">
                                <label for="name"><strong>Name</strong></label>
                                <input type="text" class="form-control custom-input" name="name" id="Item_title"
                                    required placeholder="Type Item Name" value="<?php echo e($dataInfo->name); ?>" />
                                <?php if($errors->has('name')): ?>
                                    <span class="error"><?php echo e($errors->first('name')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-8 col-sm-6 form-group">
                                <label for="description"> <strong>Description</strong> </label>
                                <textarea name="description" class="form-control custom-input"  id="description" rows="1"><?php echo e($dataInfo->description); ?></textarea>
                                <?php if($errors->has('description')): ?>
                                    <span class="error"><?php echo e($errors->first('description')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th class="text-center">Feature</th>
                                            <th class="text-center">Type</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $dataInfo->itemAttributes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $attribute): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <input type="hidden" name="attribute_id[<?php echo e($key); ?>]" value="<?php echo e($attribute->id); ?>">
                                            <tr>
                                                <td class="text-center"><?php echo e($key + 1); ?></td>
                                                <td>
                                                    <input type="text" class="form-control custom-input"
                                                        name="attributes[]" placeholder="feature"
                                                        value="<?php echo e($attribute->attribute ?? null); ?>" required>
                                                </td>
                                                <td>
                                                    <select class="form-control" name="attributes_types[]" required>
                                                        <option value="text"
                                                            <?php echo e($attribute->type == 'text' ? 'selected' : ''); ?>>Text
                                                        </option>
                                                    </select>
                                                </td>
                                                <td class="text-center">
                                                    <?php if($key == 0): ?>
                                                        <a href="javascript:void(0)" class="btn btn-info btn-sm"
                                                            title="add more" onclick="addMore()">
                                                            <i data-feather='plus-circle'></i>
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="javascript:void(0)" class="btn btn-danger btn-sm"
                                                            title="remove" onclick="removeRow(this)">
                                                            <i data-feather='minus-circle'></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-12 mt-2 d-flex flex-row-reverse">
                                <button class="btn btn-primary btn-icon" id="save-btn" type="submit">
                                    <i data-feather='save'></i> Update
                                </button>
                                <button class="btn btn-warning btn-icon mr-1" type="reset">
                                    <i data-feather='refresh-ccw'></i> Reset
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div> <!-- end col -->
        </div> <!-- end row -->
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
    <script>
        function addMore() {
            // Find the table body (the <tbody> element)
            var tableBody = document.querySelector("tbody");

            // Create a new table row
            var newRow = document.createElement("tr");

            // Set the HTML content for the new row
            newRow.innerHTML = `
            <input type="hidden" name="attribute_id[]" value="">
            <td class="text-center">${tableBody.childElementCount + 1}</td>
            <td>
                <input type="text" class="form-control custom-input" name="attributes[]" placeholder="feature" required>
            </td>
            <td>
                <select class="form-control" name="attributes_types[]" required>
                    <option value="text">Text</option>
                </select>
            </td>
            <td class="text-center">
                <a href="javascript:void(0)" class="btn btn-danger btn-sm" title="remove" onclick="removeRow(this)">
                    <i data-feather='minus-circle'></i>
                </a>
            </td>
        `;

            // Append the new row to the table body
            tableBody.appendChild(newRow);

            $('select').select2();
            $("select").select2({
                width: 'resolve' // need to override the changed default
            });
            feather.replace();
        }

        // Function to remove a row
        function removeRow(button) {
            var row = button.closest("tr");
            row.remove();

            // Update serial numbers for remaining rows
            var tableBody = document.querySelector("tbody");
            var rows = tableBody.querySelectorAll("tr");

            rows.forEach(function(row, index) {
                row.querySelector("td.text-center").textContent = index + 1;
            });
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/item/edit.blade.php ENDPATH**/ ?>