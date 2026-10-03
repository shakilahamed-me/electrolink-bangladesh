<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Illuminate\View\View;
use App\Traits\SystemTrait;
use Illuminate\Http\Request;
use App\Http\Requests\FaqRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Repositories\FaqRepository;
use App\Http\Controllers\Controller;
use App\Repositories\CategoryRepository;

class FaqController extends Controller
{
    use SystemTrait;
    protected $repository;
    protected $categoryRepository;

    public function __construct(FaqRepository $repository, CategoryRepository $categoryRepository)
    {
        $this->repository = $repository;
        $this->categoryRepository = $categoryRepository;
    }

    function index(): View
    {

        $tableHeaders = ['Sl/No', 'Module', 'Category', 'Question', 'Answer', 'Status', 'Action'];

        $dataFields = [
            ['fieldName' => 'module', 'class' => 'text-center'],
            ['fieldName' => 'category', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],
            ['fieldName' => 'question', 'class' => 'text-center'],
            ['fieldName' => 'answer', 'class' => 'text-center'],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];


        $query = $this->repository->list()->with('category');

        if (request()->filled('question'))
            $query->whereLike('question', request()->question . '%');

        if (request()->filled('answer'))
            $query->whereLike('answer', request()->answer . '%');

        $datas = $query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes = [
                [
                    'route' => route('admin.faq.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.faq.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon' => 'edit-2',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.faq.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                    'title' => null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.faq.index', compact('datas', 'dataFields', 'tableHeaders'));
    }

    public function create()
    {
        $mainCategories = $this->categoryRepository->mainCategories();
        $subCategories  = $this->categoryRepository->subCategories();
        $childCategories = $this->categoryRepository->childCategories();
        return view('admins.faq.create', compact('childCategories', 'subCategories', 'mainCategories'));
    }
    public function store(FaqRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            
            $data['module'] = $request->type; // Save the selected Type as module

            // Determine the specific category ID to attach to
            $targetCategoryId = null;
            if ($request->filled('sub_category_id')) {
                $targetCategoryId = $request->sub_category_id;
            } elseif ($request->filled('category_id')) {
                $targetCategoryId = $request->category_id;
            } elseif ($request->filled('main_category_id')) {
                $targetCategoryId = $request->main_category_id;
            }

            $data['category_id'] = $targetCategoryId;
            $data['sub_category_id'] = null; // Ensure we don't use this ambiguously, everything goes to category_id
            
            $dataInfo = $this->repository->create($data);
            if ($dataInfo) {
                $message = 'FAQ Created Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'faqs', $message);
                $url = route('admin.faq.create');
                // $url = (auth('admin')->user()->can('FAQ-List')) ? route('admin.faq.index') : null;

                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();

                $message = "Failed To Create Size.";

                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();

            $this->storeSystemError('Admin', 'FaqController', 'store', substr($err, 0, 1000));

            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function edit(): View
    {
        $dataInfo = $this->repository->find(request()->id);

        // find the main category of this FAQ
        $mainCategoryId = null;

        if ($dataInfo->sub_category_id) {
            $subCategory = $this->categoryRepository->find($dataInfo->sub_category_id); // This implies sub_cat holds CHILD
            // Correction: If dataInfo->sub_category_id is set, it's the CHILD. 
            // Then dataInfo->category_id is the SUB.
            // So Main is parent of SUB.
            if ($dataInfo->category_id) {
                 $subCatObj = $this->categoryRepository->find($dataInfo->category_id);
                 if ($subCatObj) {
                     $mainCategoryId = $subCatObj->parent_id;
                 }
            }
        } elseif ($dataInfo->category_id) {
             // It could be Sub (with no Child) OR Main (with no Sub)
             $catObj = $this->categoryRepository->find($dataInfo->category_id);
             if ($catObj) {
                 if ($catObj->type == 'Sub') {
                     $mainCategoryId = $catObj->parent_id;
                 } elseif ($catObj->type == 'Main') {
                     $mainCategoryId = $catObj->id;
                 }
             }
        }
        
        // Determine Module
        $module = $dataInfo->module ?? 'Product'; // Default to dataInfo->module if set, else Product
        if (isset($mainCategoryId)) {
             $mainCat = $this->categoryRepository->find($mainCategoryId);
             if($mainCat) {
                 $module = $mainCat->module;
             }
        }

        // Fetch categories based on module
        $mainCategories = $this->categoryRepository->mainCategories($module);
        $subCategories = $this->categoryRepository->subCategories($module);

        return view('admins.faq.edit', compact('dataInfo', 'subCategories', 'mainCategories', 'mainCategoryId', 'module'));
    }

    public function update(FaqRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            
            $data['module'] = $request->type; // Save the selected Type as module

            // Determine the specific category ID to attach to
            $targetCategoryId = null;
            if ($request->filled('sub_category_id')) {
                $targetCategoryId = $request->sub_category_id;
            } elseif ($request->filled('category_id')) {
                $targetCategoryId = $request->category_id;
            } elseif ($request->filled('main_category_id')) {
                $targetCategoryId = $request->main_category_id;
            }

            $data['category_id'] = $targetCategoryId;
            $data['sub_category_id'] = null; // Ensure we don't use this ambiguously, everything goes to category_id
            
            $dataInfo = $this->repository->update($data, request()->id);

            if ($dataInfo) {
                $message = 'FAQ Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'faqs', $message);
                $url = route('admin.faq.index');
                // $url = (auth('admin')->user()->can('FAQ-List')) ? route('admin.faq.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Updated Size.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'FaqController', 'update', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function destroy($id): JsonResponse
    {
        DB::beginTransaction();
        try {
            if ($this->repository->delete($id)) {
                $message = 'faq Deleted Successfully';
                $this->storeAdminWorkLog($id, 'Sizes', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Size.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'FaqController', 'destroy', substr($err, 0, 1000));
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
                $message = 'FAQ ' . request()->status . ' Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'FAQs', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To " . request()->status . " Size.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'FaqController', 'changeStatus', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}
