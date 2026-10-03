<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Illuminate\View\View;
use App\Traits\SystemTrait;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\FeatureRequest;
use App\Repositories\FeatureRepository;

class WhyItMatterController extends Controller
{
    use SystemTrait;
    protected $repository;
    
    public function __construct(FeatureRepository $repository)
    {
        $this->repository = $repository;
    }

    function index(): View
    {
        $tableHeaders = ['Sl/No', 'Icon', 'Title', 'Status', 'Action'];

        $dataFields = [
            ['fieldName'=>'image','class'=>'text-center','isImage'=>true,'height'=>30,'width'=>30],
            ['fieldName' => 'title', 'class' => 'text-center'],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];

        $query = $this->repository->list()->where('type', 'Matters');

        if (request()->filled('name'))
            $query->where('title', 'like', request()->name . '%');

        $datas = $query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes = [
                [
                    'route' => route('admin.why-it-matter.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.why-it-matter.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon' => 'edit-2',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.why-it-matter.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.why-it-matter.index', compact('datas', 'dataFields', 'tableHeaders'));
    }

    public function create()
    {
        return view('admins.why-it-matter.create');
    }

    public function store(FeatureRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $data['type'] = 'Matters'; // Force type to Matters
            
            if ($request->hasFile('image'))
                $data['image'] = $this->imageUpload($request->file('image'), 'features');
                
            $dataInfo = $this->repository->create($data);

            if ($dataInfo && $this->storeDescription($dataInfo->id, 'features', $request->description ?? '', 'feature')) {
                $message = 'Why It Matter Item Created Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'features', $message);
                $url = route('admin.why-it-matter.index');
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Create item.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'WhyItMatterController', 'store', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur. Please Try Again.";
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function edit(): View
    {
        $dataInfo = $this->repository->find(request()->id);
        return view('admins.why-it-matter.edit', compact('dataInfo'));
    }

    public function update(FeatureRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $data['type'] = 'Matters'; // Force type to Matters

            if ($request->hasFile('image'))
                $data['image'] = $this->imageUpload($request->file('image'), 'features');

            $dataInfo = $this->repository->update($data, request()->id);
            $this->deleteDescription($dataInfo->id, 'features', 'feature');

            if ($dataInfo && $this->storeDescription($dataInfo->id, 'features', $request->description ?? '', 'feature')) {
                $message = 'Why It Matter Item Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'features', $message);
                $url = route('admin.why-it-matter.index');

                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Update item.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'WhyItMatterController', 'update', substr($err, 0, 1000));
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
            if ($this->repository->delete($id)) {
                $message = 'Item Deleted Successfully';
                $this->storeAdminWorkLog($id, 'features', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete item.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'WhyItMatterController', 'destroy', substr($err, 0, 1000));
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
                $message = 'Item ' . request()->status . ' Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'features', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To " . request()->status . " item.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'WhyItMatterController', 'changeStatus', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}
