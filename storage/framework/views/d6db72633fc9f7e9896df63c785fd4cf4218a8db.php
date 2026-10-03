<?php $__env->startSection('title', 'Product Edit'); ?>

<?php $__env->startPush('css'); ?>
    <style>
        .img-div {
            position: relative;
            width: 46%;
            float: left;
            margin-right: 5px;
            margin-left: 5px;
            margin-bottom: 10px;
            border: 1px solid;
            margin-top: 10px;
        }

        .image {
            opacity: 1;
            display: block;
            width: 100%;
            max-width: auto;
            transition: .5s ease;
            backface-visibility: hidden;
        }

        .middle {
            transition: .5s ease;
            opacity: 0;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            -ms-transform: translate(-50%, -50%);
            text-align: center;
        }

        .img-div:hover .image {
            opacity: 0.3;
        }

        .img-div:hover .middle {
            opacity: 1;
        }
    </style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8">
                    <h2 class="content-header-title float-left mb-0">Product Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse">
                    <a class="btn btn-primary btn-round btn-sm" href="<?php echo e(route('admin.product.index')); ?>"> <i
                            data-feather="list"></i>
                        List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">

                        <form class="row" id="ajax_form" action="<?php echo e(route('admin.product.update')); ?>" method="post"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="id" value="<?php echo e($dataInfo->id); ?>">

                            <div class="form-group col-md-12 col-sm-6">
                                <strong>Product Title</strong>
                                <input type="text" class="form-control custom-input" name="name" id="product_title"
                                    value="<?php echo e($dataInfo->name); ?>" required placeholder="Product Name" />
                                <?php if($errors->has('name')): ?>
                                    <span class="error"><?php echo e($errors->first('name')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-sm-4 col-md-12 form-group">
                                <strong>Slug</strong>
                                <input type="text" class="form-control custom-input" name="slug" id="slug"
                                    value="<?php echo e($dataInfo->slug); ?>" placeholder="Slug Here" />
                            </div>

                            <div class="col-sm-4 col-md-12 form-group">
                                <strong>Tag line</strong>
                                <input type="text" class="form-control custom-input" name="tagline" id="tagline"
                                    placeholder="Tag Line Here" value="<?php echo e($dataInfo->tagline); ?>" />
                            </div>
                            <div class="col-sm-4 col-md-12 form-group">
                                <strong>Availability</strong>
                                <input type="text" class="form-control custom-input" name="availability" id="availability"
                                    placeholder="e.g. Ready Stock, Pre-Order, Out of Stock" value="<?php echo e($dataInfo->availability); ?>" />
                            </div>

                            <div class="col-sm-6 col-md-12 form-group">
                                <strong>Meta Title</strong>
                                <input type="text" class="form-control custom-input" name="meta_title" id="meta_title"
                                    placeholder=" Meta Title" value="<?php echo e($dataInfo->meta_title); ?>" />
                                <?php if($errors->has('meta_title')): ?>
                                    <span class="error"><?php echo e($errors->first('meta_title')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class=" col-sm-6 col-md-12 form-group">
                                <strong>Meta Keywords</strong>
                                <input type="text" class="form-control custom-input" name="meta_key" id="meta_key"
                                    value="<?php echo e($dataInfo->meta_key); ?>" placeholder=" Meta Keywords" />
                            </div>
                            <div class="col-sm-6 col-md-12 form-group">
                                <strong>Meta Description</strong>
                                <textarea required class="form-control custom-input" name="meta_description" id="meta_description" rows="5"
                                    placeholder="Meta Description"><?php echo e($dataInfo->meta_description); ?></textarea>
                            </div>
                            <div class="col-sm-6 col-md-12 form-group">
                                <strong>Short Description</strong>
                                <textarea class="form-control custom-input" name="short_description" id="short_description" rows="5"
                                    placeholder="Short Description"><?php echo e($dataInfo->short_description); ?></textarea>
                            </div>


                            <div class="col-sm-12 col-md-6 form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                        <img src="<?php echo e($dataInfo->thumbnail); ?>" style="width: 100%; height:83px;"
                                            alt="thumbnail"
                                            onerror="this.onerror=null;this.src='<?php echo e(asset('images/no-image.png')); ?>';">
                                    </div>
                                </div>
                                <strong>Thumbnail</strong>
                                <input type="file" name="thumbnailNew" class="form-control custom-input" accept="image/*"
                                    placeholder="Thumbnail Image">
                                <small class="text-muted">Required size: 530x530 px</small>
                                <?php if($errors->has('thumbnailNew')): ?>
                                    <span class="error"><?php echo e($errors->first('thumbnailNew')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-sm-12 col-md-6 form-group">
                                <div class="row" id="image_preview">
                                    <?php if(empty($dataInfo->productImage[0]->image)): ?>
                                        <div class="col-md-3">
                                            <img src="<?php echo e(asset('images/no-image.png')); ?>" style="width: 100%"
                                                alt="Product">
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="row" id="old_images_box">
                                    <?php $__currentLoopData = $dataInfo->productImage; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-md-3 mb-2" id="old-img-<?php echo e($item->id); ?>">
                                            <div style="position: relative;">
                                                <img src="<?php echo e($item->image); ?>"
                                                    style="width:100%; height:83px; object-fit:cover; border-radius:5px; border:1px solid #ddd;">

                                                <span class="remove-old-img" data-id="<?php echo e($item->id); ?>"
                                                    style="
                          position:absolute;
                          top:3px; right:3px;
                          background:#e60000;
                          color:#fff;
                          padding:2px 6px;
                          font-size:11px;
                          border-radius:3px;
                          cursor:pointer;
                      ">
                                                    X
                                                </span>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>

                                <strong for="images"> Product Images</strong>
                                <input type="file" name="images[]" class="form-control custom-input" id="images"
                                    accept="image/*" multiple placeholder="image Image">
                                <small class="text-muted">Required size: 100x100 px</small>
                                <?php if($errors->has('image')): ?>
                                    <span class="error"><?php echo e($errors->first('image')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-sm-6 col-md-6 form-group">
                                <strong>Catalog PDF</strong>
                                <input type="file" name="catalog" class="form-control custom-input"
                                    placeholder="Catalog Pdf">
                                <?php if($errors->has('catalog')): ?>
                                    <span class="error"><?php echo e($errors->first('catalog')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-sm-6 col-md-6 form-group">
                                <strong>Manual PDF</strong>
                                <input type="file" name="manual" class="form-control custom-input"
                                    placeholder="Catalog Pdf">
                                <?php if($errors->has('manual')): ?>
                                    <span class="error"><?php echo e($errors->first('manual')); ?></span>
                                <?php endif; ?>
                            </div>


                            <div class="form-group col-md-3 col-sm-6">
                                <strong>Main Category </strong>
                                <select class="form-control custom-input" required name="category_id" id="category_id"
                                    onchange="loadChildCategory(this.value,'sub_category_id','Select A Sub Category')">
                                    <option value="">--Select Category--</option>
                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($category->id); ?>"
                                            <?php echo e($category->id == $dataInfo->category_id ? 'selected' : ''); ?>>
                                            <?php echo e($category->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="form-group col-md-3 col-sm-6">
                                <strong>Sub Category</strong>
                                <select class="form-control custom-input" required name="sub_category_id"
                                    id="sub_category_id">
                                    <option value="">--Select A Sub Category--</option>
                                    <?php $__currentLoopData = $subCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subCategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($subCategory->id); ?>"
                                            <?php echo e($subCategory->id == $dataInfo->sub_category_id ? 'selected' : ''); ?>>
                                            <?php echo e($subCategory->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="form-group col-md-3 col-sm-6">
                                <strong>Brand Name</strong>
                                <select class="form-control custom-input" name="brand_id" id="brand_id">
                                    <option value="">--Select Brand--</option>
                                    <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($brand->id); ?>"
                                            <?php echo e($brand->id == $dataInfo->brand_id ? 'selected' : ''); ?>><?php echo e($brand->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-3 col-sm-6 form-group d-none">
                                <strong>Unit</strong>
                                <select class="form-control custom-input" name="unit_id" id="unit_id">
                                    <option value="">--Select Unit--</option>
                                    <?php $__currentLoopData = $units; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $unit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($unit->id); ?>"
                                            <?php echo e($unit->id == $dataInfo->unit_id ? 'selected' : ''); ?>><?php echo e($unit->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="form-group col-md-3 col-sm-6 d-none">
                                <strong>Product Purchase Rate</strong>
                                <input type="number" class="form-control custom-input" name="purchase_rate"
                                    id="" value="<?php echo e($purchaseData->purchase_rate ?? 0); ?>">
                            </div>

                            <div class="form-group col-md-3 col-sm-6 d-none">
                                <strong>Product Sell Rate</strong>
                                <input type="number" class="form-control custom-input" name="sell_rate" id=""
                                    value="<?php echo e($purchaseData->sell_rate ?? 0); ?>">
                            </div>

                            <div class="form-group col-md-3 col-sm-6 d-none">
                                <strong>Product Quantity</strong>
                                <input type="number" class="form-control custom-input" name="quantity" id=""
                                    value="<?php echo e($purchaseData->quantity ?? 0); ?>">
                            </div>

                            <div class="form-group col-md-3 col-sm-6 d-none">
                                <strong>Product Has Discount</strong>
                                <select class="form-control custom-input" name="has_discount" id="">
                                    <option value="0" <?php echo e($dataInfo->has_discount == 0 ? 'selected' : ''); ?>>No
                                    </option>
                                    <option value="1" <?php echo e($dataInfo->has_discount == 1 ? 'selected' : ''); ?>>Yes
                                    </option>
                                </select>
                            </div>
                            <div class="form-group col-md-3 col-sm-6 d-none">
                                <strong>Discount </strong>
                                <input type="number" class="form-control custom-input" name="discount"
                                    value="<?php echo e($dataInfo->discount); ?>">
                            </div>

                            <div class="form-group col-md-3 col-sm-6 d-none">
                                <strong>Discount Start At</strong>
                                <input type="datetime-local" class="form-control custom-input" name="discount_start_at"
                                    value="<?php echo e($dataInfo->discount_start_at); ?>" />
                            </div>
                            <div class="form-group col-md-3 col-sm-6 d-none">
                                <strong>Discount End At</strong>
                                <input type="datetime-local" class="form-control custom-input" name="discount_end_at"
                                    value="<?php echo e($dataInfo->discount_end_at); ?>" />
                            </div>
                            <div class="form-group col-md-3 col-sm-6">
                                <strong>Product Is Special</strong>
                                <select class="form-control custom-input" name="is_special" id="">
                                    <option value="0" <?php echo e($dataInfo->is_special == 0 ? 'selected' : ''); ?>>No </option>
                                    <option value="1" <?php echo e($dataInfo->is_special == 1 ? 'selected' : ''); ?>>Yes
                                    </option>
                                </select>
                            </div>
                            <div class="form-group col-md-6 col-sm-6">
                                <label><strong>Product Attributes</strong></label>
                                <div id="attribute-wrapper">
                                    <?php if(!empty($dataInfo->productAttributes) && count($dataInfo->productAttributes) > 0): ?>
                                        <?php $__currentLoopData = $dataInfo->productAttributes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $attribute): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="row attribute-row mb-2">
                                                <div class="col-md-5">
                                                    <input type="text" name="attribute_name[]" class="form-control"
                                                        placeholder="Attribute Name"
                                                        value="<?php echo e($attribute->attribute_name); ?>">
                                                </div>
                                                <div class="col-md-5">
                                                    <input type="text" name="attribute_value[]" class="form-control"
                                                        placeholder="Attribute Value"
                                                        value="<?php echo e($attribute->attribute_value); ?>">
                                                </div>
                                                <div class="col-md-2">
                                                    <?php if($key == 0): ?>
                                                        <button type="button"
                                                            class="btn btn-success add-attribute">+</button>
                                                    <?php else: ?>
                                                        <button type="button"
                                                            class="btn btn-danger remove-attribute">-</button>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                        <div class="row attribute-row mb-2">
                                            <div class="col-md-5">
                                                <input type="text" name="attribute_name[]" class="form-control"
                                                    placeholder="Attribute Name">
                                            </div>
                                            <div class="col-md-5">
                                                <input type="text" name="attribute_value[]" class="form-control"
                                                    placeholder="Attribute Value">
                                            </div>
                                            <div class="col-md-2">
                                                <button type="button" class="btn btn-success add-attribute">+</button>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="overview-and-specification col-md-12">
                                <div class="menus">
                                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
                                                data-bs-target="#pills-home" type="button" role="tab"
                                                aria-controls="pills-home" aria-selected="true">Description</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill"
                                                data-bs-target="#pills-profile" type="button" role="tab"
                                                aria-controls="pills-profile" aria-selected="false">Features</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-specifications-tab" data-bs-toggle="pill"
                                                data-bs-target="#pills-specifications" type="button" role="tab"
                                                aria-controls="pills-specifications"
                                                aria-selected="false">Specifications</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-includes-tab" data-bs-toggle="pill"
                                                data-bs-target="#pills-includes" type="button" role="tab"
                                                aria-controls="pills-includes" aria-selected="false">Includes</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-downloads-tab" data-bs-toggle="pill"
                                                data-bs-target="#pills-downloads" type="button" role="tab"
                                                aria-controls="pills-downloads" aria-selected="false">Resources</button>
                                        </li>
                                    </ul>
                                </div>
                                <div class="information">
                                    <div class="tab-content" id="pills-tabContent">
                                        <div class="tab-pane fade show active row" id="pills-home" role="tabpanel"
                                            aria-labelledby="pills-home-tab" tabindex="0">
                                            <div class="col-sm-12 col-md-12 form-group">
                                                <strong>Description</strong>
                                                <textarea class="form-control custom-input" name="description" id="description" rows="5"
                                                    placeholder="Enter product description..."><?php $__currentLoopData = $dataInfo->descriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $descriptionInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $descriptionInfo->details_segment; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></textarea>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade row" id="pills-profile" role="tabpanel"
                                            aria-labelledby="pills-profile-tab" tabindex="0">
                                            <div class="col-sm-12 col-md-12 form-group">
                                                <strong>Features</strong>
                                                <textarea class="form-control custom-input" name="features" id="features" rows="5"
                                                    placeholder="Enter product features..."><?php $__currentLoopData = $dataInfo->features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $featureInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $featureInfo->details_segment; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></textarea>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade row" id="pills-specifications" role="tabpanel"
                                            aria-labelledby="pills-specifications-tab" tabindex="0">
                                            <div class="col-sm-12 col-md-12 form-group">
                                                <strong>Specifications</strong>
                                                <textarea class="form-control custom-input" name="specifications" id="specifications" rows="5"
                                                    placeholder="Enter product specifications..."><?php $__currentLoopData = $dataInfo->specifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $specificationInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $specificationInfo->details_segment; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></textarea>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade row" id="pills-includes" role="tabpanel"
                                            aria-labelledby="pills-includes-tab" tabindex="0">
                                            <div class="col-md-12">
                                                <strong>Includes</strong>
                                                <textarea class="form-control custom-input" name="includes" id="includes" rows="5"
                                                    placeholder="Enter what's included in the box..."><?php $__currentLoopData = $dataInfo->includes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $includeInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $includeInfo->details_segment; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></textarea>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade row" id="pills-downloads" role="tabpanel"
                                            aria-labelledby="pills-downloads-tab" tabindex="0">
                                            <div class="col-sm-12 col-md-12 form-group">
                                                <strong>Resources</strong>
                                                <textarea class="form-control custom-input" name="downloads" id="downloads" rows="5"
                                                    placeholder="Enter resource links or details..."><?php $__currentLoopData = $dataInfo->downloads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $catelogInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $catelogInfo->details_segment; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 d-flex flex-row-reverse">
                                <button class="btn btn-primary btn-icon" id="save-btn" type="submit">
                                    <i data-feather='save'></i> Update
                                </button>
                                <button class="btn btn-warning btn-icon mr-1" type="reset">
                                    <i data-feather='refresh-ccw'></i> Reset
                                </button>
                                 <a href="<?php echo e(route('dynamicUrl', ['slug' => $dataInfo->slug])); ?>" target="_blank"
                                    class="btn btn-success btn-icon mr-1">
                                    <i data-feather='eye'></i> View Product
                                </a>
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
        $(document).ready(function() {
            $('#attribute-wrapper').on('click', '.add-attribute', function() {
                let newField = `
            <div class="row attribute-row mb-2">
                <div class="col-md-5">
                    <input type="text" name="attribute_name[]" class="form-control" placeholder="Attribute Name">
                </div>
                <div class="col-md-5">
                    <input type="text" name="attribute_value[]" class="form-control" placeholder="Attribute Value">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger remove-attribute">-</button>
                </div>
            </div>`;
                $('#attribute-wrapper').append(newField);
            });

            $('#attribute-wrapper').on('click', '.remove-attribute', function() {
                $(this).closest('.attribute-row').remove();
            });
        });
    </script>

    <script src="https://cdn.ckeditor.com/4.20.0/full/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('description', {
            filebrowserUploadUrl: "<?php echo e(route('admin.imageUpload', ['_token' => csrf_token()])); ?>",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "400px",
            extraPlugins: 'colorbutton,colordialog',
            toolbar: [{
                    name: 'document',
                    items: ['Preview']
                },
                {
                    name: 'clipboard',
                    items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo']
                },
                {
                    name: 'editing',
                    items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt']
                },
                {
                    name: 'insert',
                    items: ['Image', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak']
                },
                '/',
                {
                    name: 'styles',
                    items: ['Styles', 'Format']
                },
                {
                    name: 'colors',
                    items: ['TextColor', 'BGColor']
                },
                {
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Strike', '-', 'RemoveFormat']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'list',
                        'blocks', 'align', 'bidi', 'paragraph', 'justify', 'left', 'right'
                    ]
                },
                {
                    name: 'links',
                    items: ['Link', 'Unlink', 'Anchor']
                },
                {
                    name: 'tools',
                    items: ['Maximize', '-', 'About']
                },

            ],
        });

        CKEDITOR.replace('features', {
            filebrowserUploadUrl: "<?php echo e(route('admin.imageUpload', ['_token' => csrf_token()])); ?>",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "400px",
            extraPlugins: 'colorbutton,colordialog',
            toolbar: [{
                    name: 'document',
                    items: ['Preview']
                },
                {
                    name: 'clipboard',
                    items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo']
                },
                {
                    name: 'editing',
                    items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt']
                },
                {
                    name: 'insert',
                    items: ['Image', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak']
                },
                '/',
                {
                    name: 'styles',
                    items: ['Styles', 'Format']
                },
                {
                    name: 'colors',
                    items: ['TextColor', 'BGColor']
                },
                {
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Strike', '-', 'RemoveFormat']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'list',
                        'blocks', 'align', 'bidi', 'paragraph', 'justify', 'left', 'right'
                    ]
                },
                {
                    name: 'links',
                    items: ['Link', 'Unlink', 'Anchor']
                },
                {
                    name: 'tools',
                    items: ['Maximize', '-', 'About']
                },

            ],
        });

        CKEDITOR.replace('specifications', {
            filebrowserUploadUrl: "<?php echo e(route('admin.imageUpload', ['_token' => csrf_token()])); ?>",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "400px",
            extraPlugins: 'colorbutton,colordialog',
            toolbar: [{
                    name: 'document',
                    items: ['Preview']
                },
                {
                    name: 'clipboard',
                    items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo']
                },
                {
                    name: 'editing',
                    items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt']
                },
                {
                    name: 'insert',
                    items: ['Image', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak']
                },
                '/',
                {
                    name: 'styles',
                    items: ['Styles', 'Format']
                },
                {
                    name: 'colors',
                    items: ['TextColor', 'BGColor']
                },
                {
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Strike', '-', 'RemoveFormat']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'list',
                        'blocks', 'align', 'bidi', 'paragraph', 'justify', 'left', 'right'
                    ]
                },
                {
                    name: 'links',
                    items: ['Link', 'Unlink', 'Anchor']
                },
                {
                    name: 'tools',
                    items: ['Maximize', '-', 'About']
                },

            ],
        });

        CKEDITOR.replace('includes', {
            filebrowserUploadUrl: "<?php echo e(route('admin.imageUpload', ['_token' => csrf_token()])); ?>",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "400px",
            extraPlugins: 'colorbutton,colordialog',
            toolbar: [{
                    name: 'document',
                    items: ['Preview']
                },
                {
                    name: 'clipboard',
                    items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo']
                },
                {
                    name: 'editing',
                    items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt']
                },
                {
                    name: 'insert',
                    items: ['Image', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak']
                },
                '/',
                {
                    name: 'styles',
                    items: ['Styles', 'Format']
                },
                {
                    name: 'colors',
                    items: ['TextColor', 'BGColor']
                },
                {
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Strike', '-', 'RemoveFormat']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'list',
                        'blocks', 'align', 'bidi', 'paragraph', 'justify', 'left', 'right'
                    ]
                },
                {
                    name: 'links',
                    items: ['Link', 'Unlink', 'Anchor']
                },
                {
                    name: 'tools',
                    items: ['Maximize', '-', 'About']
                },

            ],
        });
        CKEDITOR.replace('accessories', {
            filebrowserUploadUrl: "<?php echo e(route('admin.imageUpload', ['_token' => csrf_token()])); ?>",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "400px",
            extraPlugins: 'colorbutton,colordialog',
            toolbar: [{
                    name: 'document',
                    items: ['Preview']
                },
                {
                    name: 'clipboard',
                    items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo']
                },
                {
                    name: 'editing',
                    items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt']
                },
                {
                    name: 'insert',
                    items: ['Image', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak']
                },
                '/',
                {
                    name: 'styles',
                    items: ['Styles', 'Format']
                },
                {
                    name: 'colors',
                    items: ['TextColor', 'BGColor']
                },
                {
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Strike', '-', 'RemoveFormat']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'list',
                        'blocks', 'align', 'bidi', 'paragraph', 'justify', 'left', 'right'
                    ]
                },
                {
                    name: 'links',
                    items: ['Link', 'Unlink', 'Anchor']
                },
                {
                    name: 'tools',
                    items: ['Maximize', '-', 'About']
                },

            ],
        });
        // CKEDITOR.replace('downloads', {
        //     filebrowserUploadUrl: "<?php echo e(route('admin.imageUpload', ['_token' => csrf_token()])); ?>",
        //     filebrowserUploadMethod: 'form',
        //     width: "100%",
        //     height: "400px",
        //     extraPlugins: 'colorbutton,colordialog, link',
        //     toolbar: [{
        //             name: 'document',
        //             items: ['Preview']
        //         },
        //         {
        //             name: 'clipboard',
        //             items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo']
        //         },
        //         {
        //             name: 'editing',
        //             items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt']
        //         },
        //         {
        //             name: 'insert',
        //             items: ['Image', 'Link', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak']
        //         },
        //         '/',
        //         {
        //             name: 'styles',
        //             items: ['Styles', 'Format']
        //         },
        //         {
        //             name: 'colors',
        //             items: ['TextColor', 'BGColor']
        //         },
        //         {
        //             name: 'basicstyles',
        //             items: ['Bold', 'Italic', 'Strike', '-', 'RemoveFormat']
        //         },
        //         {
        //             name: 'paragraph',
        //             items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'list',
        //                 'blocks', 'align', 'bidi', 'paragraph', 'justify', 'left', 'right'
        //             ]
        //         },
        //         {
        //             name: 'links',
        //             items: ['Link', 'Unlink', 'Anchor']
        //         },
        //         {
        //             name: 'tools',
        //             items: ['Maximize', '-', 'About']
        //         },

        //     ],
        // });

        CKEDITOR.replace('short_description', {
            filebrowserUploadUrl: "<?php echo e(route('admin.imageUpload', ['_token' => csrf_token()])); ?>",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "200px",
            extraPlugins: 'colorbutton,colordialog',
            toolbar: [{
                    name: 'document',
                    items: ['Preview']
                },
                {
                    name: 'clipboard',
                    items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo']
                },
                {
                    name: 'editing',
                    items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt']
                },
                {
                    name: 'insert',
                    items: ['Image', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak']
                },
                '/',
                {
                    name: 'styles',
                    items: ['Styles', 'Format']
                },
                {
                    name: 'colors',
                    items: ['TextColor', 'BGColor']
                },
                {
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Strike', '-', 'RemoveFormat']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'list',
                        'blocks', 'align', 'bidi', 'paragraph', 'justify', 'left', 'right'
                    ]
                },
                {
                    name: 'links',
                    items: ['Link', 'Unlink', 'Anchor']
                },
                {
                    name: 'tools',
                    items: ['Maximize', '-', 'About']
                },

            ],
        });

        // var items=[];
        $('#product_title').keyup(function(e) {
            $('#slug').val(convertToSlug($(this).val()));
        });

        function convertToSlug(Text) {
            return Text.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        }


        function loadChildCategory(categoryId, childCategoryId, placeHolder) {
            var options = '<option value="">' + placeHolder + '</option>';
            $.ajax({
                url: '<?php echo e(route('admin.category.loadSubCategory')); ?>',
                method: 'GET',
                data: {
                    dataId: categoryId
                },
                success: function(data) {

                    data.forEach((dataInfo, dataIndex) => {
                        options += '<option value="' + dataInfo.id + '">' + dataInfo.name + '</option>';
                    });
                    $("#" + childCategoryId).html(options);
                },
                error: function(error) {
                    console.log(error);
                }
            });
            $("#" + childCategoryId).html(options);
        }
    </script>

    <script>
        CKEDITOR.plugins.add('simpleFileUpload', {
            icons: 'upload',
            init: function(editor) {
                editor.ui.addButton('SimpleFileUpload', {
                    label: 'Upload File (PDF/Word)',
                    command: 'openFileDialog',
                    toolbar: 'insert',
                    icon: 'https://cdn-icons-png.flaticon.com/512/724/724933.png'
                });

                editor.addCommand('openFileDialog', {
                    exec: function(editor) {
                        let input = document.createElement('input');
                        input.type = 'file';
                        input.accept = '.pdf,.doc,.docx';
                        input.onchange = function(e) {
                            let file = e.target.files[0];
                            let formData = new FormData();
                            formData.append('upload', file);
                            formData.append('_token', '<?php echo e(csrf_token()); ?>');

                            fetch("<?php echo e(route('admin.fileUpload')); ?>", {
                                    method: 'POST',
                                    body: formData
                                })
                                .then(res => res.json())
                                .then(data => {
                                    if (data.uploaded) {
                                        editor.insertHtml(
                                            `<a href="${data.url}" target="_blank">${file.name}</a>`
                                        );
                                    } else {
                                        alert('Upload failed!');
                                    }
                                });
                        };
                        input.click();
                    }
                });
            }
        });

        CKEDITOR.replace('downloads', {
            filebrowserUploadUrl: "<?php echo e(route('admin.imageUpload', ['_token' => csrf_token()])); ?>",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "400px",
            extraPlugins: 'colorbutton,colordialog,simpleFileUpload',
            toolbar: [{
                    name: 'document',
                    items: ['Preview']
                },
                {
                    name: 'clipboard',
                    items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo']
                },
                {
                    name: 'editing',
                    items: ['Find', 'Replace', '-', 'SelectAll']
                },
                {
                    name: 'insert',
                    items: ['Image', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak',
                        'SimpleFileUpload'
                    ]
                },
                '/',
                {
                    name: 'styles',
                    items: ['Styles', 'Format']
                },
                {
                    name: 'colors',
                    items: ['TextColor', 'BGColor']
                },
                {
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Strike', '-', 'RemoveFormat']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote',
                        'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock'
                    ]
                },
                {
                    name: 'links',
                    items: ['Link', 'Unlink', 'Anchor']
                },
                {
                    name: 'tools',
                    items: ['Maximize']
                }
            ],
        });
    </script>

    <script>
        // Remove Old Image (DB + Folder)
        document.addEventListener("click", function(e) {
            if (e.target.classList.contains("remove-old-img")) {
                let id = e.target.getAttribute("data-id");

                if (!confirm("Are you sure you want to delete this image?")) return;

                fetch("/admin/product-image/delete/" + id, {
                        method: "DELETE",
                        headers: {
                            "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>"
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById("old-img-" + id).remove();
                        } else {
                            alert("Failed to delete image");
                        }
                    });
            }
        });
    </script>

    
    <script>
        const imagesInput = document.getElementById("images");
        const previewContainer = document.getElementById("image_preview");
        let imageFiles = [];

        // imagesInput.addEventListener("change", function(e) {
        //     imageFiles = Array.from(imagesInput.files);
        //     renderImages();
        // });
         imagesInput.addEventListener("change", () => {
            const newFiles = Array.from(imagesInput.files);

            // পুরান + নতুন merge
            imageFiles = [...imageFiles, ...newFiles];

            // input.files পুনরায় update করুন
            const dataTransfer = new DataTransfer();
            imageFiles.forEach(file => dataTransfer.items.add(file));
            imagesInput.files = dataTransfer.files;

             renderImages();
        });

        function renderImages() {
            previewContainer.innerHTML = "";

            imageFiles.forEach((file, index) => {
                let reader = new FileReader();
                reader.onload = function(event) {
                    previewContainer.innerHTML += `
                <div class="col-md-3 mb-2">
                    <div style="position:relative;">
                        <img src="${event.target.result}" style="width:100%; height:83px; object-fit:cover; border:1px solid #ddd; border-radius:5px;">
                        <span class="remove-new-img" onclick="removeImage(${index})"
                              style="position:absolute; top:3px; right:3px; background:#e60000; color:#fff; padding:2px 6px; font-size:11px; border-radius:3px; cursor:pointer;">X</span>
                    </div>
                </div>
            `;
                };
                reader.readAsDataURL(file);
            });

            updateFileInput();
        }

        function removeImage(index) {
            imageFiles.splice(index, 1);
            updateFileInput();
            renderImages();
        }

        function updateFileInput() {
            const dt = new DataTransfer();
            imageFiles.forEach(f => dt.items.add(f));
            imagesInput.files = dt.files;
        }
    </script>




    <script>
        $('#pills-home-tab').on('click', function() {
            activeTab('pills-home');
        });
        $('#pills-profile-tab').on('click', function() {
            activeTab('pills-profile');
        });
        $('#pills-specifications-tab').on('click', function() {
            activeTab('pills-specifications');
        });
        $('#pills-includes-tab').on('click', function() {
            activeTab('pills-includes');
        });
        $('#pills-accessories-tab').on('click', function() {
            activeTab('pills-accessories');
        });
        $('#pills-downloads-tab').on('click', function() {
            activeTab('pills-downloads');
        });

        function activeTab(params) {
            $('button').removeClass('active');
            $('#' + params + '-tab').addClass('active');
            $('#pills-home').removeClass('show active');
            $('#pills-profile').removeClass('show active');
            $('#pills-specifications').removeClass('show active');
            $('#pills-includes').removeClass('show active');
            $('#pills-accessories').removeClass('show active');
            $('#pills-downloads').removeClass('show active');
            $('#' + params).addClass('show active');
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/products/edit.blade.php ENDPATH**/ ?>