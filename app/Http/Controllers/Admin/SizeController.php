<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller as BaseController;
use App\Repositories\SizeRepository;
use App\Http\Requests\SizeRequest;
use Illuminate\View\View;
use App\Traits\SystemTrait;
use Illuminate\Http\JsonResponse;
use DB;

class SizeController extends BaseController
{
    use SystemTrait;
   protected $repository;
   
    public function __construct(SizeRepository $repository)
    {
        $this->repository = $repository;
    }
    function index() : View {

        $tableHeaders=['Sl/No','Size','Status','Action'];

        $dataFields=[
            ['fieldName'=>'size','class'=>'text-center'],
            ['fieldName'=>'status','class'=>'text-center'],
        ];


        $query=$this->repository->list();

        if(request()->filled('size'))
            $query->whereLike('size',request()->size.'%');

        $datas=$query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes=[
                [
                    'route'=>route('admin.size.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class'=>getStatusChangeBtn($data->status).' btn- status_change',
                    'icon'=>getStatusChangeIcon($data->status),
                    'text'=>null,
                    'title'=>'Status Change',
                ],
                [
                    'route'=>route('admin.size.edit', ['id' => $data->id]),
                    'class'=>'text-center text-light btn-dark',
                    'icon'=>'edit-2',
                    'text'=>null,
                    'title'=>'Edit',
                ],
                [
                    'route'=>route('admin.size.delete', ['id' => $data->id]),
                    'class'=>'btn-danger text-center text-light delete',
                    'icon'=>'trash',
                    'title'=>null,
                    'title'=>null,
                ],
            ];
            return $data;
        });

        $datas=regeneratePagination($formatedDatas,$datas->total(),$datas->perPage(),$datas->currentPage());

        return view('admins.size.index',compact('datas','dataFields','tableHeaders'));
    }

    public function create()
    {
        return view('admins.size.create');
    }
    public function store(SizeRequest $request) : JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            $dataInfo = $this->repository->create($data);
            if ($dataInfo) {
                $message = 'Size Created Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'sizes',$message);
                $url = (auth('admin')->user()->can('Size-List')) ? route('admin.size.index') : null;

                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);

            } else {
                DB::rollBack();

                $message = "Failed To Create Size.";

                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();

            $this->storeSystemError('Admin','SizeController','store',substr($err,0,1000));

            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function edit():View
    {
        $dataInfo=$this->repository->find(request()->id);

        return view('admins.size.edit',compact('dataInfo'));
    }

    public function update(SizeRequest $request) : JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();


            $dataInfo = $this->repository->update($data,request()->id);

            if ($dataInfo->wasChanged()) {
                $message = 'Size Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'sizes',$message);
                $url = (auth('admin')->user()->can('Size-List')) ? route('admin.size.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Updated Size.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','SizeController','update',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function destroy($id) : JsonResponse
    {
        DB::beginTransaction();
        try {
            if ($this->repository->delete($id))
            {
                $message = 'Size Deleted Successfully';
                $this->storeAdminWorkLog($id,'Sizes',$message);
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
            $this->storeSystemError('Admin','SizeController','destroy',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }

    }

    function changeStatus() : JsonResponse {

        DB::beginTransaction();
        try {

            $dataInfo = $this->repository->changeStatus(request());

            if ($dataInfo->wasChanged())
            {
                $message = 'Size '.request()->status.' Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'Sizes',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To ".request()->status." Size.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','SizeController','changeStatus',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}
