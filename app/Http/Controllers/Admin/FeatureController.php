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

class FeatureController extends Controller
{
    use SystemTrait;
    protected $repository;
    public function __construct(FeatureRepository $repository)
    {
        $this->repository = $repository;
    }
    function index(): View
    {

        $tableHeaders = ['Sl/No', 'Image', 'Title', 'Type', 'Status', 'Action'];

        $dataFields = [
            ['fieldName'=>'image','class'=>'text-center','isImage'=>true,'height'=>30,'width'=>30],
            ['fieldName' => 'title', 'class' => 'text-center'],
            ['fieldName' => 'type', 'class' => 'text-center'],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];


        $query = $this->repository->list();

        if (request()->filled('name'))
            $query->where('name', 'like', request()->name . '%');

        $datas = $query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes = [
                [
                    'route' => route('admin.feature.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.feature.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon' => 'edit-2',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.feature.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.feature.index', compact('datas', 'dataFields', 'tableHeaders'));
    }

    public function create()
    {
        return view('admins.feature.create');
    }

    public function store(FeatureRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            if ($request->hasFile('image'))
                $data['image']     = $this->imageUpload($request->file('image'), 'features');
            $dataInfo = $this->repository->create($data);
            // dd($dataInfo);

            if ($dataInfo && $this->storeDescription($dataInfo->id, 'features', $request->description ?? '', 'feature')) {
                $message = 'Feature Created Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'features', $message);
                $url = route('admin.feature.create') ;
                // $url = (auth('admin')->user()->can('feature-List')) ? route('admin.feature.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Create feature.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'FeatureController', 'store', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur. Please Try Again.";
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function edit(): View
    {
        $dataInfo = $this->repository->find(request()->id);

        return view('admins.feature.edit', compact('dataInfo'));
    }

    public function update(FeatureRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            if ($request->hasFile('image'))
                $data['image']     = $this->imageUpload($request->file('image'), 'features');

            $dataInfo = $this->repository->update($data, request()->id);
            // dd($dataInfo);
            $deletePreContent = $this->deleteDescription($dataInfo->id, 'features', 'feature');

            if ($dataInfo && $this->storeDescription($dataInfo->id, 'features', $request->content ?? '', 'feature')) {
                $message = 'Feature Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'features', $message);
                $url =  route('admin.feature.index');
                // $url = (auth('admin')->user()->can('feature-List')) ? route('admin.feature.index') : null;

                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Update feature.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'FeatureController', 'update', substr($err, 0, 1000));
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
                $message = 'feature Deleted Successfully';
                $this->storeAdminWorkLog($id, 'features', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete feature.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'FeatureController', 'destroy', substr($err, 0, 1000));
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
                $message = 'feature ' . request()->status . ' Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'features', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To " . request()->status . " feature.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'FeatureController', 'changeStatus', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}
