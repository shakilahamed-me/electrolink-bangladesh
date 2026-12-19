<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Psy\Util\Json;
use App\Traits\SystemTrait;
use Illuminate\Http\Request;
use App\Models\ServiceRequest;
use Illuminate\Http\JsonResponse;
use PhpParser\Node\Stmt\TryCatch;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\ServicesRequest;
use App\Repositories\ServicesRepository;

class ServicesController extends Controller
{
    use SystemTrait;
    protected $repository;

    public function __construct(ServicesRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index()
    {
        $tableHeaders = ['Sl/No', 'Image', 'Title', 'Status', 'Action'];

        $dataFields = [
            ['fieldName' => 'image', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
            ['fieldName' => 'title', 'class' => 'text-center'],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];

        $query = $this->repository->list();

        if (request()->filled('title')) {
            $query->where('title', 'like', '%' . request()->title . '%');
        }

        $datas = $query->orderBy('id', 'desc')->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes = [
                [
                    'route'=>route('admin.service.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class'=>getStatusChangeBtn($data->status).' btn- status_change',
                    'icon'=>getStatusChangeIcon($data->status),
                    'text'=>null,
                    'title'=>'Status Change',
                ],
                [
                    'route'=>route('admin.service.edit', ['id' => $data->id]),
                    'class'=>'text-center text-light btn-dark',
                    'icon'=>'edit-2',
                    'text'=>null,
                    'title'=>'Edit',
                ],
                [
                    'route'=>route('admin.service.delete', ['id' => $data->id]),
                    'class'=>'btn-danger text-center text-light delete',
                    'icon'=>'trash',
                    'title'=>null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.services.index', compact('datas', 'tableHeaders', 'dataFields'));
    }
    public function create()
    {
        return view('admins.services.create');
    }

    public function store(ServicesRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            if (empty($data['slug']) && !empty($data['title'])) {
                $data['slug'] = \Illuminate\Support\Str::slug($data['title']);
            }
            if (empty($data['meta_title']) && !empty($data['title'])) {
                $data['meta_title'] = $data['title'];
            }
            if (empty($data['meta_description']) && !empty($request->content)) {
                $data['meta_description'] = \Illuminate\Support\Str::limit(trim(strip_tags($request->content)), 160, '');
            }

            if ($request->hasFile('image')){
                $data['image'] = $this->imageUpload($request->file('image'), 'images/services');
            }

            $dataInfo = $this->repository->create($data);

            if ($dataInfo && $this->storeDescription($dataInfo->id, 'services', $request->content ?? '', 'service')) {
                $message = 'Service Created Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'services', $message);
                $url = route('admin.service.index');
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Create Services.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ServicesController', 'store', substr($err, 0, 1000));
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
            return redirect()->route('admin.service.index')->with('error', 'Service not found.');
        }
        return view('admins.services.edit', compact('dataInfo'));
    }

 public function update(ServicesRequest $request) : JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $oldInfo = $this->repository->find(request()->id);
            if (!$oldInfo) {
                DB::rollBack();
                return response()->json($this->warningResponse('Service not found.', route('admin.service.index'), null), 200);
            }
            if (empty($data['slug']) && !empty($data['title'])) {
                $data['slug'] = \Illuminate\Support\Str::slug($data['title']);
            }
            if (empty($data['meta_title']) && !empty($data['title'])) {
                $data['meta_title'] = $data['title'];
            }
            if (empty($data['meta_description']) && !empty($request->content)) {
                $data['meta_description'] = \Illuminate\Support\Str::limit(trim(strip_tags($request->content)), 160, '');
            }

            if ($request->hasFile('image')) {
                $this->fileDelete($oldInfo->image);
                $data['image'] = $this->imageUpload($request->file('image'), 'images/services');
            }

            $dataInfo = $this->repository->update($data,request()->id);
            $this->deleteDescription($dataInfo->id,'services','service');

            if ($dataInfo && $this->storeDescription($dataInfo->id,'services',$request->content??'','service')) {
                $message = 'Service Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'services',$message);

                $url = route('admin.service.index');
                // $url = (auth('admin')->user()->can('services-List')) ? route('admin.service.index') : null;

                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Update Service.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','ServicesController','update',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur. Please Try Again.";
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

 public function destroy($id):JsonResponse
    {
        DB::beginTransaction();
        try {
            $oldInfo = $this->repository->find($id);
            if ($oldInfo) {
                $this->fileDelete($oldInfo->image);
            }
            $this->deleteDescription($id, 'services', 'service');
            if ($this->repository->delete($id))
            {
                $message = 'Service Deleted Successfully';
                $this->storeAdminWorkLog($id,'services',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Service.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','ServicesController','destroy',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }

    }

    public function changeStatus($id, $status): JsonResponse
    {
        DB::beginTransaction();
        try {
            $dataInfo = $this->repository->find($id);
            if (!$dataInfo) {
                return response()->json($this->errorResponse('Service not found.', null, null), 404);
            }

            $dataInfo->status = $status;
            if ($dataInfo->save()) {
                $message = 'Service Status Changed Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'services', $message);
                DB::commit();
                return response()->json($this->successResponse($message, url()->previous(), null), 200);
            } else {
                DB::rollBack();
                return response()->json($this->warningResponse('Failed to change service status.', null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ServicesController', 'changeStatus', substr($err, 0, 1000));
            DB::commit();
            return response()->json($this->errorResponse('Server Errors Occur. Please Try Again.', url()->previous(), null), 200);
        }
    }
}
