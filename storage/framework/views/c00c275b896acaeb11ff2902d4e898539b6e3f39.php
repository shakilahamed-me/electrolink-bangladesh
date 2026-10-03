
<?php $__env->startSection('title', 'Item Create'); ?>
<?php $__env->startSection('content'); ?>
    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">Item Create</h2>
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
                        <form class="row" id="ajax_form" action="<?php echo e(route('admin.item.store')); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <div class="col-md-4 col-sm-6 form-group">
                                <label for="name"><strong>Name</strong></label>
                                <input type="text" class="form-control custom-input" name="name" id="name"
                                    required placeholder="Name" />
                                <?php if($errors->has('name')): ?>
                                    <span class="error"><?php echo e($errors->first('name')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-8 col-sm-6 form-group">
                                <label for="description"> <strong>Description</strong> </label>
                                <textarea name="description" class="form-control custom-input"  id="description" rows="1"></textarea>
                                <?php if($errors->has('description')): ?>
                                    <span class="error"><?php echo e($errors->first('description')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th class="text-center">Attributes</th>
                                            <th class="text-center">Type</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center">1</td>
                                            <td>
                                                <input type="text" class="form-control custom-input" name="attributes[]"
                                                    placeholder="attributes" required>
                                            </td>
                                            <td>
                                                <select class="form-control" name="attributes_types[]" required>
                                                    <option value="text">Text</option>
                                                </select>
                                            </td>
                                            <td class="text-center">
                                                <a href="javascript:void(0)" class="btn btn-info btn-sm" title="add more"
                                                    onclick="addMore()">
                                                    <i data-feather='plus-circle'></i>
                                                </a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-12 mt-2 d-flex flex-row-reverse">
                                <button class="btn btn-primary btn-icon" id="save-btn" type="submit">
                                    <i data-feather='save'></i> Save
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
            <td class="text-center">${tableBody.childElementCount + 1}</td>
            <td>
                <input type="text" class="form-control custom-input" name="attributes[]" placeholder="attributes" required>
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

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/item/create.blade.php ENDPATH**/ ?>