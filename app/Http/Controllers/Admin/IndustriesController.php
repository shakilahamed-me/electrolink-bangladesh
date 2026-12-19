<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Traits\SystemTrait;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\IndustryRequest;
use App\Repositories\IndustryRepository;
use App\Repositories\CategoryRepository;

class IndustriesController extends Controller
{
    use SystemTrait;
    protected $repository;
    protected $categoryRepository;

    public function __construct(IndustryRepository $repository, CategoryRepository $categoryRepository)
    {
        $this->repository = $repository;
        $this->categoryRepository = $categoryRepository;
    }

    public function index()
    {
        $tableHeaders = ['Sl/No', 'Image', 'Title', 'Main Category', 'Sub Category', 'Status', 'Action'];
        $dataFields = [
            ['fieldName' => 'image', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
            ['fieldName' => 'title', 'class' => 'text-center'],
            ['fieldName' => 'category', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],
            ['fieldName' => 'subCategory', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];

        $categories = $this->categoryRepository->mainCategories('Industry');
        $query = $this->repository->list()->with(['category', 'subCategory']);

        if (request()->filled('title')) {
            $query->where('title', 'like', '%' . request()->title . '%');
        }
        if (request()->filled('category_id')) {
            $query->where('category_id', request()->category_id);
        }

        $datas = $query->orderBy('sorting', 'asc')->orderBy('id', 'desc')->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes = [
                [
                    'route' => route('admin.industries.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.industries.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon' => 'edit-2',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.industries.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.industries.index', compact('datas', 'tableHeaders', 'dataFields', 'categories'));
    }

    public function create()
    {
        $mainCategories = $this->categoryRepository->mainCategories('Industry');
        return view('admins.industries.create', compact('mainCategories'));
    }

    public function store(IndustryRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $data['status'] = $data['status'] ?? 'Active';
            if (!isset($data['sorting']) || is_null($data['sorting']) || $data['sorting'] === '') {
                $data['sorting'] = 0;
            }
            if (empty($data['slug'])) {
                $data['slug'] = \Illuminate\Support\Str::slug($data['title']);
            }
            if (empty($data['meta_title'])) {
                $data['meta_title'] = $data['title'];
            }
            if (empty($data['meta_description']) && !empty($data['description'])) {
                $data['meta_description'] = \Illuminate\Support\Str::limit(trim(strip_tags($data['description'])), 160, '');
            }
            if ($request->hasFile('image')) {
                $data['image'] = $this->imageUpload($request->file('image'), 'images/industries');
            }

            $dataInfo = $this->repository->create($data);

            if ($dataInfo) {
                $message = 'Industry Created Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'industries', $message);
                $url = route('admin.industries.index');
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Create Industry.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'IndustriesController', 'store', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur. Please Try Again.";
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function edit($id)
    {
        $dataInfo = $this->repository->find($id);
        if (!$dataInfo) {
            return redirect()->route('admin.industries.index')->with('error', 'Industry not found.');
        }
        $mainCategories = $this->categoryRepository->mainCategories('Industry');
        $subCategories = [];
        $childCategories = [];
        
        if($dataInfo->category_id){
             $subCategories = $this->categoryRepository->getSubCategoriesByParentId($dataInfo->category_id) ?? [];
        }
        if($dataInfo->sub_category_id){
             $childCategories = $this->categoryRepository->getChildCategoriesByParentId($dataInfo->sub_category_id) ?? [];
        }

        return view('admins.industries.edit', compact('dataInfo', 'mainCategories', 'subCategories', 'childCategories'));
    }

    public function update(IndustryRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $oldInfo = $this->repository->find(request()->id);
            if (!$oldInfo) {
                DB::rollBack();
                return response()->json($this->warningResponse('Industry not found.', route('admin.industries.index'), null), 200);
            }
            $data['status'] = $data['status'] ?? 'Active';
            if (!isset($data['sorting']) || is_null($data['sorting']) || $data['sorting'] === '') {
                $data['sorting'] = 0;
            }
            if (empty($data['slug'])) {
                $data['slug'] = \Illuminate\Support\Str::slug($data['title']);
            }
            if (empty($data['meta_title'])) {
                $data['meta_title'] = $data['title'];
            }
            if (empty($data['meta_description']) && !empty($data['description'])) {
                $data['meta_description'] = \Illuminate\Support\Str::limit(trim(strip_tags($data['description'])), 160, '');
            }
            if ($request->hasFile('image')) {
                $this->fileDelete($oldInfo->getRawOriginal('image'));
                $data['image'] = $this->imageUpload($request->file('image'), 'images/industries');
            }

            $dataInfo = $this->repository->update($data, request()->id);

            if ($dataInfo) {
                $message = 'Industry Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'industries', $message);
                $url = route('admin.industries.index');
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Update Industry.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'IndustriesController', 'update', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur. Please Try Again.";
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function destroy($id): JsonResponse
    {
        DB::beginTransaction();
        try {
            $oldInfo = $this->repository->find($id);
            if ($oldInfo) {
                $this->fileDelete($oldInfo->getRawOriginal('image'));
            }
            if ($this->repository->delete($id)) {
                $message = 'Industry Deleted Successfully';
                $this->storeAdminWorkLog($id, 'industries', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Industry.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'IndustriesController', 'destroy', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur. Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function changeStatus(): JsonResponse
    {
        DB::beginTransaction();
        try {
            $dataInfo = $this->repository->find(request()->id);
            if (!$dataInfo) {
                return response()->json($this->errorResponse('Industry not found.', null, null), 404);
            }

            $dataInfo->status = request()->status;
            if ($dataInfo->save()) {
                $message = 'Industry Status Changed Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'industries', $message);
                DB::commit();
                return response()->json($this->successResponse($message, url()->previous(), null), 200);
            } else {
                DB::rollBack();
                return response()->json($this->warningResponse('Failed to change industry status.', null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'IndustriesController', 'changeStatus', substr($err, 0, 1000));
            DB::commit();
            return response()->json($this->errorResponse('Server Errors Occur. Please Try Again.', url()->previous(), null), 200);
        }
    }
}
