<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Illuminate\View\View;
use App\Traits\SystemTrait;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Http\Requests\CategoryRequest;
use App\Repositories\CategoryRepository;
use Illuminate\Routing\Controller as BaseController;

class CategoryController extends BaseController
{
    use SystemTrait;

    protected $repository;

    public function __construct(CategoryRepository $repository)
    {
        $this->repository = $repository;
        $this->middleware(function ($request, $next) {
            if ($request->isMethod('get') && $request->routeIs('*.index')) {
                session(['category_index_url' => $request->fullUrl()]);
            }
            return $next($request);
        });
    }

    function indexMain(): View
    {

        $tableHeaders = ['Sl/No', 'Image', 'Main Category Name', 'Category Type', 'Status', 'Action'];

        $dataFields = [
            ['fieldName' => 'image', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
            ['fieldName' => 'name', 'class' => 'text-center'],
            ['fieldName' => 'type', 'class' => 'text-center'],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];

        $categories = $this->repository->mainCategory();

        $query = $this->repository->mainActiveList();

        if (request()->filled('name'))
            $query->where('name', 'like', request()->name . '%');

        $datas = $query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes = [
                [
                    'route' => route('admin.category.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.category.main.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon' => 'edit-2',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.category.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.category.main.index', compact('datas', 'dataFields', 'tableHeaders', 'categories'));
    }

    function indexSub(): View
    {

        $tableHeaders = ['Sl/No', 'Image', 'Sub Category Name', 'Parent Category', 'Category Type', 'Status', 'Action'];

        $dataFields = [
            ['fieldName' => 'image', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
            ['fieldName' => 'name', 'class' => 'text-center'],
            ['fieldName' => 'parent', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],
            ['fieldName' => 'type', 'class' => 'text-center'],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];

        $mainCategories = $this->repository->mainCategory();
        $subCategories = $this->repository->subActiveList();

        $query = $this->repository->subActiveList()->with('parent');

        if (request()->filled('name'))
            $query->where('name', 'like', request()->name . '%');

        if (request()->filled('parent_id'))
            $query->where('parent_id', request()->parent_id);

        $datas = $query->paginate(30);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes = [
                [
                    'route' => route('admin.category.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.category.sub.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon' => 'edit-2',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.category.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.category.sub.index', compact('datas', 'dataFields', 'tableHeaders', 'mainCategories', 'subCategories'));
    }

    function indexChild(): View
    {

        $tableHeaders = ['Sl/No', 'Image', 'Child Category Name', 'Parent Category', 'Category Type', 'Status', 'Action'];

        $dataFields = [
            ['fieldName' => 'image', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
            ['fieldName' => 'name', 'class' => 'text-center'],
            ['fieldName' => 'parent', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],
            ['fieldName' => 'type', 'class' => 'text-center'],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];

        $mainCategories = $this->repository->mainCategory();

        $query = $this->repository->childActiveList()->with('parent');

        if (request()->filled('name'))
            $query->where('name', 'like', request()->name . '%');

        if (request()->filled('parent_id'))
            $query->where('parent_id', request()->parent_id);

        $datas = $query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes = [
                [
                    'route' => route('admin.category.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.category.child.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon' => 'edit-2',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.category.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.category.child.index', compact('datas', 'dataFields', 'tableHeaders', 'mainCategories'));
    }


    public function store(CategoryRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $data['meta_title'] = $data['name'];
            $data['status'] = $data['status'] ?? 'Active';
            if (empty($data['slug'])) {
                $data['slug'] = \Illuminate\Support\Str::slug($data['name']);
            }
            if (!isset($data['sorting']) || is_null($data['sorting']) || $data['sorting'] === '') {
                $data['sorting'] = 0;
            }
            if ($request->hasFile('image'))
                $data['image'] = $this->imageUpload($request->file('image'), 'category');

            $dataInfo = $this->repository->create($data);
            
            if ($dataInfo) {
                $message = 'Category Created Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'categories', $message);

                $module = $request->module ?? 'Product';
                $prefix = 'admin'; // Default (Product)
                if($module == 'Industry') $prefix = 'admin.industry';
                if($module == 'Solution') $prefix = 'admin.solution';
                if($module == 'Resource') $prefix = 'admin.resource';

                if ($request->type === 'Main') {
                    $url = session('category_index_url', route($prefix . '.category.main.index'));
                } elseif ($request->type === 'Sub') {
                    $url = session('category_index_url', route($prefix . '.category.sub.index'));
                } elseif ($request->type === 'Child') {
                    $url = session('category_index_url', route($prefix . '.category.child.index'));
                } else {
                    $url = url()->previous(); 
                }
                
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Create Category.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error("CategoryController store error: " . $err->getMessage(), ['trace' => $err->getTraceAsString()]);
            $this->storeSystemError('Admin', 'CategoryController', 'store', substr($err->getMessage() . ' | ' . $err->getFile() . ':' . $err->getLine(), 0, 1000));
            DB::commit();
            $message = "Server Errors Occur: " . $err->getMessage();

            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function createMain()
    {
        return view('admins.category.main.create');
    }

    public function createSub()
    {
        $mainCategories = $this->repository->mainCategories();
        return view('admins.category.sub.create', compact('mainCategories'));
    }

    public function createChild()
    {
        $mainCategories = $this->repository->mainCategories();
        $subCategories  = $this->repository->subCategories();
        return view('admins.category.child.create', compact('mainCategories', 'subCategories'));
    }

    public function editMain(): View
    {
        $mainCategories = $this->repository->mainActiveList();
        $subCategories = $this->repository->subActiveList();
        $dataInfo = $this->repository->find(request()->id);
        return view('admins.category.main.edit', compact('mainCategories', 'dataInfo', 'subCategories'));
    }
    public function editSub(): View
    {
        $mainCategories = $this->repository->mainCategories();
        $dataInfo = $this->repository->find(request()->id);
        return view('admins.category.sub.edit', compact('mainCategories', 'dataInfo'));
    }

    public function editChilde(): View
    {
        $dataInfo = $this->repository->find(request()->id);
        $parentSubCategory = $this->repository->find($dataInfo->parent_id);

        $mainCategoryId = null;
        if ($parentSubCategory) {
            $mainCategoryId = $parentSubCategory->parent_id;
        }

        $mainCategories = $this->repository->mainCategories();

        return view('admins.category.child.edit', compact('mainCategories', 'dataInfo', 'mainCategoryId'));
    }


    public function update(CategoryRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $data['meta_title'] = $data['name'];
            $data['status'] = $data['status'] ?? 'Active';
            if (isset($data['sorting']) && ($data['sorting'] === '' || is_null($data['sorting']))) {
                $data['sorting'] = 0;
            }
            if ($request->hasFile('image'))
                $data['image'] = $this->imageUpload($request->file('image'), 'category');

            $data['updated_at'] = currentTimeStamp();

            $dataInfo = $this->repository->update($data, request()->id);
            if ($dataInfo) {
                $message = 'Category Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'categories', $message);
                
                $module = $dataInfo->module ?? 'Product';
                $prefix = 'admin'; // Default (Product)
                if($module == 'Industry') $prefix = 'admin.industry';
                if($module == 'Solution') $prefix = 'admin.solution';
                if($module == 'Resource') $prefix = 'admin.resource';

                if ($request->type === 'Main') {
                    $url = session('category_index_url', route($prefix . '.category.main.index'));
                } elseif ($request->type === 'Sub') {
                    $url = session('category_index_url', route($prefix . '.category.sub.index'));
                } elseif ($request->type === 'Child') {
                    $url = session('category_index_url', route($prefix . '.category.child.index'));
                } else {
                    $url = url()->previous();
                }
                
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Update Category.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error("CategoryController update error: " . $err->getMessage(), ['trace' => $err->getTraceAsString()]);
            $this->storeSystemError('Admin', 'CategoryController', 'update', substr($err->getMessage() . ' | ' . $err->getFile() . ':' . $err->getLine(), 0, 1000));
            DB::commit();
            $message = "Server Errors Occur: " . $err->getMessage();
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function destroy($id): JsonResponse
    {
        DB::beginTransaction();
        try {
            if ($this->repository->delete($id)) {
                $message = 'Category Deleted Successfully';
                $this->storeAdminWorkLog($id, 'categories', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Category.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'CategoryController', 'destroy', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    function changeStatus(): JsonResponse
    {

        DB::beginTransaction();
        try {

            $dataInfo = $this->repository->changeStatus(request());

            if ($dataInfo->wasChanged()) {
                $message = 'Category ' . request()->status . ' Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'Categorys', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To " . request()->status . " Category.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'CategoryController', 'changeStatus', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
    function loadChildCategory(): JsonResponse
    {

        $dataList = $this->repository->getChildCategories(request()->dataId);
        return response()->json($dataList);
    }

    public function getSubCategories(Request $request)
    {
        $parentId = $request->parent_id;

        $subCategories = $this->repository->getSubCategoriesByParentId($parentId);

        return response()->json($subCategories);
    }

    public function getChildCategories(Request $request)
    {
        $parentId = $request->parent_id;

        $childCategories = $this->repository->getChildCategoriesByParentId($parentId);

        return response()->json($childCategories);
    }

    // --- Generic Helpers ---

    protected function genericIndexMain($module, $routePrefix)
    {
        $tableHeaders = ['Sl/No', 'Image', 'Main Category Name', 'Category Type', 'Status', 'Action'];
        $dataFields = [
            ['fieldName' => 'image', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
            ['fieldName' => 'name', 'class' => 'text-center'],
            ['fieldName' => 'type', 'class' => 'text-center'],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];

        $categories = $this->repository->mainCategory($module);
        $query = $this->repository->mainActiveList($module);

        if (request()->filled('name'))
            $query->where('name', 'like', request()->name . '%');

        $datas = $query->paginate(20);

        $formatedDatas = $datas->map(function ($data) use ($routePrefix) {
            $data->hasRoute = true;
            $data->routes = [
                [
                    'route' => route('admin.category.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route($routePrefix . '.category.main.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon' => 'edit-2',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.category.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.category.main.index', compact('datas', 'dataFields', 'tableHeaders', 'categories'))->with('module', $module)->with('routePrefix', $routePrefix);
    }

    protected function genericCreateMain($module)
    {
        $routePrefix = ($module == 'Product') ? 'admin' : 'admin.' . strtolower($module);
        return view('admins.category.main.create')->with('module', $module)->with('routePrefix', $routePrefix);
    }

    protected function genericEditMain($id, $module, $routePrefix)
    {
        $mainCategories = $this->repository->mainActiveList($module);
        $subCategories = $this->repository->subActiveList($module);
        $dataInfo = $this->repository->find($id);
        return view('admins.category.main.edit', compact('mainCategories', 'dataInfo', 'subCategories'))->with('module', $module)->with('routePrefix', $routePrefix);
    }

    // --- Industry Methods ---

    public function indexIndustryMain() { return $this->genericIndexMain('Industry', 'admin.industry'); }
    public function createIndustryMain() { return $this->genericCreateMain('Industry'); }
    public function editIndustryMain($id) { return $this->genericEditMain($id, 'Industry', 'admin.industry'); }

    public function indexIndustrySub() { 
         // logic for sub index
         $tableHeaders = ['Sl/No', 'Image', 'Sub Category Name', 'Parent Category', 'Category Type', 'Status', 'Action'];
         $dataFields = [
             ['fieldName' => 'image', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
             ['fieldName' => 'name', 'class' => 'text-center'],
             ['fieldName' => 'parent', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],
             ['fieldName' => 'type', 'class' => 'text-center'],
             ['fieldName' => 'status', 'class' => 'text-center'],
         ];
 
         $mainCategories = $this->repository->mainCategory('Industry');
         $subCategories = $this->repository->subActiveList('Industry');
         $query = $this->repository->subActiveList('Industry')->with('parent');
 
         if (request()->filled('name')) $query->where('name', 'like', request()->name . '%');
         if (request()->filled('parent_id')) $query->where('parent_id', request()->parent_id);
 
         $datas = $query->paginate(30);
         $routePrefix = 'admin.industry';
         
         $formatedDatas = $datas->map(function ($data) use ($routePrefix) {
             $data->hasRoute = true;
             $data->routes = [
                 ['route' => route('admin.category.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']), 'class' => getStatusChangeBtn($data->status) . ' btn- status_change', 'icon' => getStatusChangeIcon($data->status), 'text' => null, 'title' => 'Status Change'],
                 ['route' => route($routePrefix . '.category.sub.edit', ['id' => $data->id]), 'class' => 'text-center text-light btn-dark', 'icon' => 'edit-2', 'text' => null, 'title' => 'Edit'],
                 ['route' => route('admin.category.delete', ['id' => $data->id]), 'class' => 'btn-danger text-center text-light delete', 'icon' => 'trash', 'title' => null],
             ];
             return $data;
         });
         $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());
         return view('admins.category.sub.index', compact('datas', 'dataFields', 'tableHeaders', 'mainCategories', 'subCategories'))->with('module', 'Industry')->with('routePrefix', 'admin.industry');
    }
    public function createIndustrySub() { 
        $mainCategories = $this->repository->mainCategories('Industry');
        return view('admins.category.sub.create', compact('mainCategories'))->with('module', 'Industry')->with('routePrefix', 'admin.industry');
    }
    public function editIndustrySub($id) { 
        $mainCategories = $this->repository->mainCategories('Industry');
        $dataInfo = $this->repository->find($id);
        if (!$dataInfo) return redirect()->route('admin.industry.category.sub.index')->with('error', 'Sub Category not found.');
        return view('admins.category.sub.edit', compact('mainCategories', 'dataInfo'))->with('module', 'Industry')->with('routePrefix', 'admin.industry');
    }

    public function indexIndustryChild() {
         $tableHeaders = ['Sl/No', 'Image', 'Child Category Name', 'Parent Category', 'Category Type', 'Status', 'Action'];
         $dataFields = [
             ['fieldName' => 'image', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
             ['fieldName' => 'name', 'class' => 'text-center'],
             ['fieldName' => 'parent', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],
             ['fieldName' => 'type', 'class' => 'text-center'],
             ['fieldName' => 'status', 'class' => 'text-center'],
         ];
         $mainCategories = $this->repository->mainCategory('Industry');
         $query = $this->repository->childActiveList('Industry')->with('parent');
         if (request()->filled('name')) $query->where('name', 'like', request()->name . '%');
         if (request()->filled('parent_id')) $query->where('parent_id', request()->parent_id);
         $datas = $query->paginate(20);
         $routePrefix = 'admin.industry';
         $formatedDatas = $datas->map(function ($data) use ($routePrefix) {
             $data->hasRoute = true;
             $data->routes = [
                 ['route' => route('admin.category.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']), 'class' => getStatusChangeBtn($data->status) . ' btn- status_change', 'icon' => getStatusChangeIcon($data->status), 'text' => null, 'title' => 'Status Change'],
                 ['route' => route($routePrefix . '.category.child.edit', ['id' => $data->id]), 'class' => 'text-center text-light btn-dark', 'icon' => 'edit-2', 'text' => null, 'title' => 'Edit'],
                 ['route' => route('admin.category.delete', ['id' => $data->id]), 'class' => 'btn-danger text-center text-light delete', 'icon' => 'trash', 'title' => null],
             ];
             return $data;
         });
         $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());
         return view('admins.category.child.index', compact('datas', 'dataFields', 'tableHeaders', 'mainCategories'))->with('module', 'Industry')->with('routePrefix', 'admin.industry');
    }
    public function createIndustryChild() {
        $mainCategories = $this->repository->mainCategories('Industry');
        $subCategories  = $this->repository->subCategories('Industry');
        return view('admins.category.child.create', compact('mainCategories', 'subCategories'))->with('module', 'Industry')->with('routePrefix', 'admin.industry');
    }
    public function editIndustryChild($id) {
        $dataInfo = $this->repository->find($id);
        if (!$dataInfo) return redirect()->route('admin.industry.category.child.index')->with('error', 'Child Category not found.');
        $parentSubCategory = $this->repository->find($dataInfo->parent_id);
        $mainCategoryId = $parentSubCategory ? $parentSubCategory->parent_id : null;
        $mainCategories = $this->repository->mainCategories('Industry');
        return view('admins.category.child.edit', compact('mainCategories', 'dataInfo', 'mainCategoryId'))->with('module', 'Industry')->with('routePrefix', 'admin.industry');
    }

    // --- Solution Methods (Similar to Industry) ---
    public function indexSolutionMain() { return $this->genericIndexMain('Solution', 'admin.solution'); }
    public function createSolutionMain() { return $this->genericCreateMain('Solution'); }
    public function editSolutionMain($id) { return $this->genericEditMain($id, 'Solution', 'admin.solution'); }

    public function indexSolutionSub() { 
         // Reuse logic but module='Solution'
         $tableHeaders = ['Sl/No', 'Image', 'Sub Category Name', 'Parent Category', 'Category Type', 'Status', 'Action'];
         $dataFields = [
             ['fieldName' => 'image', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
             ['fieldName' => 'name', 'class' => 'text-center'],
             ['fieldName' => 'parent', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],
             ['fieldName' => 'type', 'class' => 'text-center'],
             ['fieldName' => 'status', 'class' => 'text-center'],
         ];
         $mainCategories = $this->repository->mainCategory('Solution');
         $subCategories = $this->repository->subActiveList('Solution');
         $query = $this->repository->subActiveList('Solution')->with('parent');
         if (request()->filled('name')) $query->where('name', 'like', request()->name . '%');
         if (request()->filled('parent_id')) $query->where('parent_id', request()->parent_id);
         $datas = $query->paginate(30);
         $routePrefix = 'admin.solution';
         $formatedDatas = $datas->map(function ($data) use ($routePrefix) {
             $data->hasRoute = true;
             $data->routes = [
                 ['route' => route('admin.category.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']), 'class' => getStatusChangeBtn($data->status) . ' btn- status_change', 'icon' => getStatusChangeIcon($data->status), 'text' => null, 'title' => 'Status Change'],
                 ['route' => route($routePrefix . '.category.sub.edit', ['id' => $data->id]), 'class' => 'text-center text-light btn-dark', 'icon' => 'edit-2', 'text' => null, 'title' => 'Edit'],
                 ['route' => route('admin.category.delete', ['id' => $data->id]), 'class' => 'btn-danger text-center text-light delete', 'icon' => 'trash', 'title' => null],
             ];
             return $data;
         });
         $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());
         return view('admins.category.sub.index', compact('datas', 'dataFields', 'tableHeaders', 'mainCategories', 'subCategories'))->with('module', 'Solution')->with('routePrefix', 'admin.solution');
    }
    public function createSolutionSub() { 
        $mainCategories = $this->repository->mainCategories('Solution');
        return view('admins.category.sub.create', compact('mainCategories'))->with('module', 'Solution')->with('routePrefix', 'admin.solution');
    }
    public function editSolutionSub($id) { 
        $mainCategories = $this->repository->mainCategories('Solution');
        $dataInfo = $this->repository->find($id);
        if (!$dataInfo) return redirect()->route('admin.solution.category.sub.index')->with('error', 'Sub Category not found.');
        return view('admins.category.sub.edit', compact('mainCategories', 'dataInfo'))->with('module', 'Solution')->with('routePrefix', 'admin.solution');
    }

    public function indexSolutionChild() {
         $tableHeaders = ['Sl/No', 'Image', 'Child Category Name', 'Parent Category', 'Category Type', 'Status', 'Action'];
         $dataFields = [
             ['fieldName' => 'image', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
             ['fieldName' => 'name', 'class' => 'text-center'],
             ['fieldName' => 'parent', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],
             ['fieldName' => 'type', 'class' => 'text-center'],
             ['fieldName' => 'status', 'class' => 'text-center'],
         ];
         $mainCategories = $this->repository->mainCategory('Solution');
         $query = $this->repository->childActiveList('Solution')->with('parent');
         if (request()->filled('name')) $query->where('name', 'like', request()->name . '%');
         if (request()->filled('parent_id')) $query->where('parent_id', request()->parent_id);
         $datas = $query->paginate(20);
         $routePrefix = 'admin.solution';
         $formatedDatas = $datas->map(function ($data) use ($routePrefix) {
             $data->hasRoute = true;
             $data->routes = [
                 ['route' => route('admin.category.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']), 'class' => getStatusChangeBtn($data->status) . ' btn- status_change', 'icon' => getStatusChangeIcon($data->status), 'text' => null, 'title' => 'Status Change'],
                 ['route' => route($routePrefix . '.category.child.edit', ['id' => $data->id]), 'class' => 'text-center text-light btn-dark', 'icon' => 'edit-2', 'text' => null, 'title' => 'Edit'],
                 ['route' => route('admin.category.delete', ['id' => $data->id]), 'class' => 'btn-danger text-center text-light delete', 'icon' => 'trash', 'title' => null],
             ];
             return $data;
         });
         $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());
         return view('admins.category.child.index', compact('datas', 'dataFields', 'tableHeaders', 'mainCategories'))->with('module', 'Solution')->with('routePrefix', 'admin.solution');
    }
    public function createSolutionChild() {
        $mainCategories = $this->repository->mainCategories('Solution');
        $subCategories  = $this->repository->subCategories('Solution');
        return view('admins.category.child.create', compact('mainCategories', 'subCategories'))->with('module', 'Solution')->with('routePrefix', 'admin.solution');
    }
    public function editSolutionChild($id) {
        $dataInfo = $this->repository->find($id);
        if (!$dataInfo) return redirect()->route('admin.solution.category.child.index')->with('error', 'Child Category not found.');
        $parentSubCategory = $this->repository->find($dataInfo->parent_id);
        $mainCategoryId = $parentSubCategory ? $parentSubCategory->parent_id : null;
        $mainCategories = $this->repository->mainCategories('Solution');
        return view('admins.category.child.edit', compact('mainCategories', 'dataInfo', 'mainCategoryId'))->with('module', 'Solution')->with('routePrefix', 'admin.solution');
    }


    public function getMainCategoriesByModule(Request $request) {
        $module = $request->module ?? 'Product';
        $categories = $this->repository->mainCategories($module);
        return response()->json($categories);
    }

    // --- Resource Methods ---
    public function indexResourceMain() { return $this->genericIndexMain('Resource', 'admin.resource'); }
    public function createResourceMain() { return $this->genericCreateMain('Resource'); }
    public function editResourceMain($id) { return $this->genericEditMain($id, 'Resource', 'admin.resource'); }

    public function indexResourceSub() { 
         $tableHeaders = ['Sl/No', 'Image', 'Sub Category Name', 'Parent Category', 'Category Type', 'Status', 'Action'];
         $dataFields = [
             ['fieldName' => 'image', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
             ['fieldName' => 'name', 'class' => 'text-center'],
             ['fieldName' => 'parent', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],
             ['fieldName' => 'type', 'class' => 'text-center'],
             ['fieldName' => 'status', 'class' => 'text-center'],
         ];
         $mainCategories = $this->repository->mainCategory('Resource');
         $subCategories = $this->repository->subActiveList('Resource');
         $query = $this->repository->subActiveList('Resource')->with('parent');
         if (request()->filled('name')) $query->where('name', 'like', request()->name . '%');
         if (request()->filled('parent_id')) $query->where('parent_id', request()->parent_id);
         $datas = $query->paginate(30);
         $routePrefix = 'admin.resource';
         $formatedDatas = $datas->map(function ($data) use ($routePrefix) {
             $data->hasRoute = true;
             $data->routes = [
                 ['route' => route('admin.category.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']), 'class' => getStatusChangeBtn($data->status) . ' btn- status_change', 'icon' => getStatusChangeIcon($data->status), 'text' => null, 'title' => 'Status Change'],
                 ['route' => route($routePrefix . '.category.sub.edit', ['id' => $data->id]), 'class' => 'text-center text-light btn-dark', 'icon' => 'edit-2', 'text' => null, 'title' => 'Edit'],
                 ['route' => route('admin.category.delete', ['id' => $data->id]), 'class' => 'btn-danger text-center text-light delete', 'icon' => 'trash', 'title' => null],
             ];
             return $data;
         });
         $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());
         return view('admins.category.sub.index', compact('datas', 'dataFields', 'tableHeaders', 'mainCategories', 'subCategories'))->with('module', 'Resource')->with('routePrefix', 'admin.resource');
    }

    public function createResourceSub() { 
        $mainCategories = $this->repository->mainCategories('Resource');
        return view('admins.category.sub.create', compact('mainCategories'))->with('module', 'Resource')->with('routePrefix', 'admin.resource');
    }

    public function editResourceSub($id) { 
        $mainCategories = $this->repository->mainCategories('Resource');
        $dataInfo = $this->repository->find($id);
        if (!$dataInfo) return redirect()->route('admin.resource.category.sub.index')->with('error', 'Sub Category not found.');
        return view('admins.category.sub.edit', compact('mainCategories', 'dataInfo'))->with('module', 'Resource')->with('routePrefix', 'admin.resource');
    }

    public function indexResourceChild() {
         $tableHeaders = ['Sl/No', 'Image', 'Child Category Name', 'Parent Category', 'Category Type', 'Status', 'Action'];
         $dataFields = [
             ['fieldName' => 'image', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
             ['fieldName' => 'name', 'class' => 'text-center'],
             ['fieldName' => 'parent', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],
             ['fieldName' => 'type', 'class' => 'text-center'],
             ['fieldName' => 'status', 'class' => 'text-center'],
         ];
         $mainCategories = $this->repository->mainCategory('Resource');
         $query = $this->repository->childActiveList('Resource')->with('parent');
         if (request()->filled('name')) $query->where('name', 'like', request()->name . '%');
         if (request()->filled('parent_id')) $query->where('parent_id', request()->parent_id);
         $datas = $query->paginate(20);
         $routePrefix = 'admin.resource';
         $formatedDatas = $datas->map(function ($data) use ($routePrefix) {
             $data->hasRoute = true;
             $data->routes = [
                 ['route' => route('admin.category.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']), 'class' => getStatusChangeBtn($data->status) . ' btn- status_change', 'icon' => getStatusChangeIcon($data->status), 'text' => null, 'title' => 'Status Change'],
                 ['route' => route($routePrefix . '.category.child.edit', ['id' => $data->id]), 'class' => 'text-center text-light btn-dark', 'icon' => 'edit-2', 'text' => null, 'title' => 'Edit'],
                 ['route' => route('admin.category.delete', ['id' => $data->id]), 'class' => 'btn-danger text-center text-light delete', 'icon' => 'trash', 'title' => null],
             ];
             return $data;
         });
         $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());
         return view('admins.category.child.index', compact('datas', 'dataFields', 'tableHeaders', 'mainCategories'))->with('module', 'Resource')->with('routePrefix', 'admin.resource');
    }
    public function createResourceChild() {
        $mainCategories = $this->repository->mainCategories('Resource');
        $subCategories  = $this->repository->subCategories('Resource');
        return view('admins.category.child.create', compact('mainCategories', 'subCategories'))->with('module', 'Resource')->with('routePrefix', 'admin.resource');
    }
    public function editResourceChild($id) {
        $dataInfo = $this->repository->find($id);
        if (!$dataInfo) return redirect()->route('admin.resource.category.child.index')->with('error', 'Child Category not found.');
        $parentSubCategory = $this->repository->find($dataInfo->parent_id);
        $mainCategoryId = $parentSubCategory ? $parentSubCategory->parent_id : null;
        $mainCategories = $this->repository->mainCategories('Resource');
        return view('admins.category.child.edit', compact('mainCategories', 'dataInfo', 'mainCategoryId'))->with('module', 'Resource')->with('routePrefix', 'admin.resource');
    }
}

