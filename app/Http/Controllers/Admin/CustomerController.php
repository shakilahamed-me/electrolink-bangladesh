<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller as BaseController;
use App\Repositories\CustomerRepository;
use App\Http\Requests\CustomerRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use App\Traits\SystemTrait;
use DB;

class CustomerController extends BaseController
{
    use SystemTrait;

    public function __construct(CustomerRepository $repository)
    {
        $this->repository = $repository;
    }
    function index() : View {

        $tableHeaders=['Sl/No','Name','Email','Phone','Action'];

        $dataFields=[
            ['fieldName'=>'name','class'=>'text-center'],
            ['fieldName'=>'email','class'=>'text-center'],
            ['fieldName'=>'phone','class'=>'text-center'],
        ];


        $query=$this->repository->list();

        if(request()->filled('name'))
            $query->where('name','like',request()->name.'%');

        if(request()->filled('email'))
            $query->whereLike('email',request()->email.'%');

        if(request()->filled('phone'))
            $query->whereLike('phone',request()->phone.'%');

        $datas=$query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes=[
                [
                    'route'=>route('admin.customer.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class'=>getStatusChangeBtn($data->status).' btn- status_change',
                    'icon'=>getStatusChangeIcon($data->status),
                    'text'=>null,
                    'title'=>'Status Change',
                ],
                [
                    'route'=>route('admin.customer.edit', ['id' => $data->id]),
                    'class'=>'text-center text-light btn-dark',
                    'icon'=>'edit-2',
                    'text'=>null,
                    'title'=>'Edit',
                ],
                [
                    'route'=>route('admin.customer.delete', ['id' => $data->id]),
                    'class'=>'btn-danger text-center text-light delete',
                    'icon'=>'trash',
                    'title'=>null,
                ],
            ];
            return $data;
        });

        $datas=regeneratePagination($formatedDatas,$datas->total(),$datas->perPage(),$datas->currentPage());

        return view('admins.customer.index',compact('datas','dataFields','tableHeaders'));
    }

    public function create() : View
    {
        return view('admins.customer.create');
    }
    public function store(CustomerRequest $request) : JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            if ($request->hasFile('photo'))
                $data['photo']      = $this->imageUpload($request->file('photo'), 'customerPhoto');
            $data['created_at']     = currentTimeStamp();
            $data['password']       = Hash::make(request()->password);
            $dataInfo               = $this->repository->create($data);
            if ($dataInfo)
            {
                $message = 'Customer Created Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'customers',$message);
                $url = (auth('admin')->user()->can('Customer-List')) ? route('admin.customer.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Create Customer.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','CustomerController','store',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";

            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function edit() : View
    {
        $dataInfo = $this->repository->find(request()->id);
        return view('admins.customer.edit', compact('dataInfo'));
    }


    public function update(CustomerRequest $request) : JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            if ($request->hasFile('photo'))
                $data['photo']      = $this->imageUpload($request->file('photo'), 'customerPhoto');

            $dataInfo               = $this->repository->update($data, request()->id);
            if ($dataInfo->wasChanged())
            {
                $message = 'Customer Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'customers',$message);
                $url = (auth('admin')->user()->can('Customer-List')) ? route('admin.customer.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Updated Customer.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','CustomerController','store',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";

            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
//        $data = $request->validated();
//        $dataInfo = $this->repository->update($data, $id);
        // Redirect or return response
    }

    public function destroy($id):JsonResponse
    {
        DB::beginTransaction();
        try {
            if ($this->repository->delete($id))
            {
                $message = 'Customer Deleted Successfully';
                $this->storeAdminWorkLog($id,'Customers',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Customer.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','CustomerController','destroy',substr($err,0,1000));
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
                $message = 'Customer '.request()->status.' Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'Customers',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To ".request()->status." Customer.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','CustomerController','changeStatus',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}
