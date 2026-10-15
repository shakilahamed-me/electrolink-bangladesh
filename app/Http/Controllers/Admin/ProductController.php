<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Illuminate\View\View;
use App\Traits\SystemTrait;
use Illuminate\Http\Request;
use App\Models\ProductAttribute;
use App\Models\ProductVariation;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\RedirectResponse;
use App\Models\Admin;
use App\Repositories\UnitRepository;
use App\Http\Requests\ProductRequest;
use App\Repositories\BrandRepository;
use App\Repositories\ProductRepository;
use App\Repositories\CategoryRepository;
use App\Http\Requests\ProductUpdateRequest;
use App\Models\ProductImage;
use App\Repositories\ProductRatingRepository;
use App\Repositories\ProductVariationRepository;
use App\Repositories\ProductAttributesRepository;
use Illuminate\Routing\Controller as BaseController;

class ProductController extends BaseController
{
    use SystemTrait;

    protected $repository, $productService,
        $brandRepository, $unitRepository,
        $categoryRepository, $productAttributesRepository, $productVariationRepository, $productRatingRepository;

    public function __construct(
        ProductRepository $repository,
        BrandRepository $brandRepository,
        CategoryRepository $categoryRepository,
        UnitRepository $unitRepository,
        ProductAttributesRepository $productAttributesRepository,
        ProductVariationRepository $productVariationRepository,
        ProductRatingRepository $productRatingRepository,
        ProductService $productService
    ) {
        $this->repository = $repository;
        $this->brandRepository = $brandRepository;
        $this->categoryRepository = $categoryRepository;
        $this->unitRepository = $unitRepository;
        $this->productAttributesRepository = $productAttributesRepository;
        $this->productVariationRepository = $productVariationRepository;
        $this->productRatingRepository = $productRatingRepository;
        $this->productService = $productService;
    }
    function index(): View
    {

        $tableHeaders = ['Sl/No', 'Image', 'Product Title', 'Category', 'Sub Category', 'Child Category', 'Status', 'Action'];

        $dataFields = [
            ['fieldName' => 'thumbnail', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
            ['fieldName' => 'name', 'class' => 'text-center'],
            ['fieldName' => 'category', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],
            ['fieldName' => 'subCategory', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],
            ['fieldName' => 'normalCategory', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];


        $categories = $this->categoryRepository->mainCategories();

        $brands = $this->brandRepository->activeList();

        $query = $this->repository->list();

        if (request()->filled('name'))
            $query->where('name', 'like', '%' . request()->name . '%');

        if (request()->filled('category_id'))
            $query->where('category_id', request()->category_id);

        if (request()->filled('sub_category_id'))
            $query->where('sub_category_id', request()->sub_category_id);

        if (request()->filled('normal_category_id'))
            $query->where('normal_category_id', request()->normal_category_id);

        if (request()->filled('brand_id'))
            $query->where('brand_id', request()->brand_id);

        $datas = $query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes = [
                // [
                //     'route' => route('admin.stock.addModal', ['id' => $data->id]),
                //     'class' => 'btn btn-info btn_modal',
                //     'icon' => 'plus',
                //     'text' => null,
                //     'title' => 'Product Stock Change',
                // ],
                [
                    'route' => route('admin.product.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.product.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon' => 'edit-2',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.product.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                ],
                [
                    'route' => route('dynamicUrl', ['slug' => $data->slug]),
                    'class' => 'btn btn-success',
                    'icon'  => 'eye',
                    'text'  => null,
                    'title' => 'View Product',
                    'target' => '_blank',
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.products.index', compact('datas', 'dataFields', 'tableHeaders', 'categories', 'brands'));
    }

    public function create(): View
    {
        $brands     = $this->brandRepository->activeList();
        $categories = $this->categoryRepository->mainCategories();
        $subCategories = $this->categoryRepository->subCategories();
        $childCategories = $this->categoryRepository->childCategories();
        $units      = $this->unitRepository->activeList();

        return view('admins.products.create', compact('brands', 'categories', 'units', 'subCategories', 'childCategories'));
    }

    public function store(ProductRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            if ($request->hasFile('thumbnail')) {
                $data['thumbnail']      = $this->imageUpload($request->file('thumbnail'), 'product');
            }

            if ($request->hasFile('catalog')) {
                $data['catalog'] = $this->pdfUpload($request->file('catalog'), 'product/catalog');
            }

            if ($request->hasFile('manual')) {
                $data['manual'] = $this->pdfUpload($request->file('manual'), 'product/manual');
            }


            $dataInfo  = $this->repository->create($data);

            if ($request->hasFile('images')) {
                $this->__multiImageCreate($request->file('images'), 'product', $dataInfo->id);
            }

            $variationInfo = $this->productVariationRepository->firstOrCreateVariation([
                'product_id' => $dataInfo->id,
                'color_id' => null,
                'size_id' => null,
            ]);


            if (!empty($request->attribute_name) && !empty($request->attribute_value)) {
                foreach ($request->attribute_name as $key => $attribute_name) {
                    $this->productAttributesRepository->create([
                        'product_id' => $dataInfo->id,
                        'attribute_name' => $attribute_name,
                        'attribute_value' => $request->attribute_value[$key]
                    ]);
                }
            }

            $descriptionFlag = (request()->filled('description')) ? $this->storeDescription($dataInfo->id, 'products', request()->description, 'description') : true;
            $featureFlag = (request()->filled('features')) ? $this->storeDescription($dataInfo->id, 'products', request()->features, 'features') : true;
            $specificationFlag = (request()->filled('specifications')) ? $this->storeDescription($dataInfo->id, 'products', request()->specifications, 'specifications') : true;
            $includeFlag = (request()->filled('includes')) ? $this->storeDescription($dataInfo->id, 'products', request()->includes, 'includes') : true;
            $accessoriesFlag = (request()->filled('accessories')) ? $this->storeDescription($dataInfo->id, 'products', request()->accessories, 'accessories') : true;
            $downloadsFlag = (request()->filled('downloads')) ? $this->storeDescription($dataInfo->id, 'products', request()->downloads, 'downloads') : true;

            if ($dataInfo && $descriptionFlag && $featureFlag && $specificationFlag && $includeFlag && $accessoriesFlag && $downloadsFlag) {
                $message = 'Product Created Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'products', $message);
                /** @var Admin|null $admin */
                $admin = auth('admin')->user();
                $url = ($admin && $admin->can('Products-List')) ? route('admin.product.index') : url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Create Products.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ProductController', 'store', substr($err->getMessage(), 0, 1000));
            DB::commit();
            $message = "Server Errors Occur. Please Try Again.";

            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function edit($id): View|RedirectResponse
    {
        $brands     = $this->brandRepository->activeList();
        $categories = $this->categoryRepository->mainCategories();
        $subCategories = $this->categoryRepository->subCategories();
        $childCategories = $this->categoryRepository->childCategories();
        $units      = $this->unitRepository->activeList();

        $dataInfo = $this->repository->with([
            'productAttributes',
            'productImage',
            'descriptions',
            'features',
            'specifications',
            'includes',
            'accessories',
            'downloads'
        ])->find($id);

        if (!$dataInfo) {
            return redirect()->route('admin.product.index')->with('error', 'Product not found.');
        }

        $purchaseData = $this->productService->purchaseDetailService($id);

        return view('admins.products.edit', compact('dataInfo', 'brands', 'categories', 'units', 'subCategories', 'childCategories', 'purchaseData'));
    }

    public function update(ProductUpdateRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            // if ($request->hasFile('thumbnailNew')) {
            //     $data['thumbnail'] = $this->imageUpload($request->file('thumbnailNew'), 'product');
            // }
            // if ($request->hasFile('catalog')) {
            //     $data['catalog'] = $this->pdfUpload($request->file('catalog'), 'product/catalog');
            // }
            // if ($request->hasFile('manual')) {
            //     $data['manual'] = $this->pdfUpload($request->file('manual'), 'product/manual');
            // }
            // if ($request->hasFile('images')) {
            //     $this->__multiImageUpload($request->file('images'), 'product', request()->id);
            // }
            $productOldInfo = $this->repository->find(request()->id);

            if ($request->hasFile('thumbnailNew')) {
                $this->fileDelete($productOldInfo->thumbnail);
                $data['thumbnail'] = $this->imageUpload($request->file('thumbnailNew'), 'product');
            } else {
                unset($data['thumbnail']);
            }

            if ($request->hasFile('catalog')) {
                $this->fileDelete($productOldInfo->catalog);
                $data['catalog'] = $this->pdfUpload($request->file('catalog'), 'product/catalog');
            } else {
                unset($data['catalog']);
            }

            if ($request->hasFile('manual')) {
                $this->fileDelete($productOldInfo->manual);
                $data['manual'] = $this->pdfUpload($request->file('manual'), 'product/manual');
            } else {
                unset($data['manual']);
            }

            if ($request->hasFile('images')) {
                $this->__multiImageUpload($request->file('images'), 'product', request()->id);
            }

            $dataInfo = $this->repository->update($data, request()->id);

            $purchaseDetail = $this->productService->purchaseDetailService(request()->id);

            $variationInfo = ProductVariation::where(['product_id' => request()->id])->first();


            if (!empty($request->attribute_name) && !empty($request->attribute_value)) {
                ProductAttribute::where('product_id', $dataInfo->id)->delete();

                foreach ($request->attribute_name as $key => $attribute_name) {
                    $this->productAttributesRepository->create([
                        'product_id' => $dataInfo->id,
                        'attribute_name' => $attribute_name,
                        'attribute_value' => $request->attribute_value[$key]
                    ]);
                }
            }


            if (request()->filled('description')) {
                $this->deleteDescription($dataInfo->id, 'products', 'description');
                $descriptionFlag = $this->storeDescription($dataInfo->id, 'products', request()->description, 'description');
            } else {
                $descriptionFlag = true;
            }

            if (request()->filled('features')) {
                $this->deleteDescription($dataInfo->id, 'products', 'features');
                $featureFlag = $this->storeDescription($dataInfo->id, 'products', request()->features, 'features');
            } else {
                $featureFlag = true;
            }

            if (request()->filled('specifications')) {
                $this->deleteDescription($dataInfo->id, 'products', 'specifications');
                $specificationFlag = $this->storeDescription($dataInfo->id, 'products', request()->specifications, 'specifications');
            } else {
                $specificationFlag = true;
            }

            if (request()->filled('includes')) {
                $this->deleteDescription($dataInfo->id, 'products', 'includes');
                $includeFlag = $this->storeDescription($dataInfo->id, 'products', request()->includes, 'includes');
            } else {
                $includeFlag = true;
            }

            if (request()->filled('accessories')) {
                $this->deleteDescription($dataInfo->id, 'products', 'accessories');
                $accessoriesFlag = $this->storeDescription($dataInfo->id, 'products', request()->accessories, 'accessories');
            } else {
                $accessoriesFlag = true;
            }

            if (request()->filled('downloads')) {
                $this->deleteDescription($dataInfo->id, 'products', 'downloads');
                $downloadsFlag = $this->storeDescription($dataInfo->id, 'products', request()->downloads, 'downloads');
            } else {
                $downloadsFlag = true;
            }

            if ($dataInfo && $descriptionFlag && $featureFlag && $specificationFlag && $includeFlag && $accessoriesFlag && $downloadsFlag) {
                $message = 'Product Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'products', $message);
                $url = route('admin.product.index');
                // $url = (auth('admin')->user()->can('Products-List')) ? route('admin.product.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Update Product.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            Log::error('ProductController@update: ' . $err->getMessage() . ' | ' . $err->getFile() . ':' . $err->getLine());
            $this->storeSystemError('Admin', 'ProductController', 'update', substr($err->getMessage(), 0, 1000));
            $message = "Server Errors Occur.Please Try Again.";
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }


    public function upload(Request $request)
    {
        if ($request->hasFile('upload')) {
            $file = $request->file('upload');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/files'), $filename);

            $url = asset('uploads/files/' . $filename);

            return response()->json([
                'uploaded' => 1,
                'fileName' => $filename,
                'url' => $url
            ]);
        }

        return response()->json(['uploaded' => 0, 'error' => ['message' => 'File upload failed']]);
    }


    // public function destroy($id): JsonResponse
    // {
    //     DB::beginTransaction();
    //     try {
    //         if ($this->repository->delete($id)) {
    //             $message = 'Product Deleted Successfully';
    //             $this->storeAdminWorkLog($id, 'Products', $message);
    //             $url = url()->previous();
    //             DB::commit();
    //             return response()->json($this->successResponse($message, $url, null), 200);
    //         } else {
    //             DB::rollBack();
    //             $message = "Failed To Delete Product.";
    //             return response()->json($this->warningResponse($message, null, null), 200);
    //         }
    //     } catch (Exception $err) {
    //         DB::rollBack();
    //         $this->storeSystemError('Admin', 'ProductController', 'destroy', substr($err, 0, 1000));
    //         DB::commit();
    //         $message = "Server Errors Occur.Please Try Again.";
    //         $url = null;
    //         return response()->json($this->errorResponse($message, $url, null), 200);
    //     }
    // }

    public function destroy($id): JsonResponse
    {
        DB::beginTransaction();
        try {
            $product = $this->repository->find($id);

            if (!$product) {
                return response()->json($this->warningResponse("Product not found.", null, null), 200);
            }

            $this->fileDelete($product->thumbnail);
            $this->fileDelete($product->catalog);
            $this->fileDelete($product->manual);

            $galleryImages = ProductImage::where('product_id', $id)->get();

            foreach ($galleryImages as $gallery) {
                $this->fileDelete($gallery->image);
                $gallery->delete();
            }

            if ($this->repository->delete($id)) {
                $message = 'Product and all associated files deleted successfully';
                $this->storeAdminWorkLog($id, 'Products', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Product.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            // Error Handling...
            return response()->json($this->errorResponse($err->getMessage(), null, null), 200);
        }
    }


    public function deleteImage($id)
    {
        $image = ProductImage::find($id);

        if (!$image) {
            return response()->json(['success' => false]);
        }

        // remove from folder
        if (file_exists(public_path($image->image))) {
            unlink(public_path($image->image));
        }

        // remove from DB
        $image->delete();

        return response()->json(['success' => true]);
    }

    function changeStatus(): JsonResponse
    {

        DB::beginTransaction();
        try {

            $dataInfo = $this->repository->changeStatus(request());

            if ($dataInfo->wasChanged()) {
                $message = 'Product ' . request()->status . ' Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'Products', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To " . request()->status . " Product.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ProductController', 'changeStatus', substr($err->getMessage(), 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    // product review function
    public function reviewList()
    {
        $query = $this->productRatingRepository->list();

        if (request()->filled('review'))
            $query->where('product_ratings.review', 'like', '%' . request()->review . '%');

        if (request()->filled('status'))
            $query->where('product_ratings.status', request()->status);

        $datas = $query->paginate(20);

        return view('admins.review.index', compact('datas'));
    }

    public function reviewStatusChange()
    {
        DB::beginTransaction();
        try {
            $review = $this->productRatingRepository->find(request()->id);

            if (!$review) {
                return redirect()->back()->with('error', 'Review not found.');
            }

            $review->status = request()->status;
            $review->save();

            $label = request()->status == 'Active' ? 'Approved' : 'Revoked';
            $message = 'Review ' . $label . ' Successfully';
            $this->storeAdminWorkLog($review->id, 'Products', $message);
            DB::commit();
            return redirect()->back()->with('success', $message);
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ProductController', 'reviewStatusChange', substr($err->getMessage(), 0, 1000));
            DB::commit();
            return redirect()->back()->with('error', 'Server error. Please try again.');
        }
    }

    public function destroyReview($id)
    {
        DB::beginTransaction();
        try {
            if ($this->productRatingRepository->delete($id)) {
                $message = 'Product Review Deleted & Deactivated Successfully';
                $this->storeAdminWorkLog($id, 'Products', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Product Review.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ProductController', 'destroyReview', substr($err->getMessage(), 0, 1000));
            $message = "Server Errors Occur. Please Try Again.";
            return response()->json($this->errorResponse($message, null, null), 200);
        }
    }
}
