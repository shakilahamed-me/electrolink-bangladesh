<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Http\Requests\UnitRequest;
use App\Repositories\UnitRepository;
use App\Traits\SystemTrait;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UnitController extends Controller
{
    use SystemTrait;

    protected $repository;

    public function __construct(UnitRepository $repository)
    {
        $this->repository = $repository;
    }
    function index() : View {

        $tableHeaders=['Sl/No', 'Name','Status','Action'];

        $dataFields=[
            ['fieldName'=>'name','class'=>'text-center'],
            ['fieldName'=>'status','class'=>'text-center'],
        ];

        $footer_menus  =$this->repository->list();

        $query=$this->repository->list();

        if(request()->filled('name'))
            $query->where('name','like',request()->name.'%');

        $datas=$query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes=[
                [
                    'route'=>route('admin.unit.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class'=>getStatusChangeBtn($data->status).' btn- status_change',
                    'icon'=>getStatusChangeIcon($data->status),
                    'text'=>null,
                    'title'=>'Status Change',
                ],
                [
                    'route'=>route('admin.unit.edit', ['id' => $data->id]),
                    'class'=>'text-center text-light btn-dark',
                    'icon'=>'edit-2',
                    'text'=>null,
                    'title'=>'Edit',
                ],
                [
                    'route'=>route('admin.unit.delete', ['id' => $data->id]),
                    'class'=>'btn-danger text-center text-light delete',
                    'icon'=>'trash',
                    'title'=>null,
                ],
            ];
            return $data;
        });


        $datas=regeneratePagination($formatedDatas,$datas->total(),$datas->perPage(),$datas->currentPage());

        return view('admins.unit.index',compact('datas','dataFields','tableHeaders', 'footer_menus'));
    }
    public function store(UnitRequest $request) : JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $dataInfo               = $this->repository->create($data);
            if ($dataInfo)
            {
                $message = 'Unit Created Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'footer_menus',$message);
                /** @var Admin|null $admin */
                $admin = auth('admin')->user();
                $url = ($admin && $admin->can('Unit-List')) ? route('admin.unit.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Create Unit.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','UnitController','store',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";

            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function create()
    {
        return view('admins.unit.create');
    }

    public function edit():View
    {
        $dataInfo=$this->repository->find(request()->id);
        return view('admins.unit.edit',compact('dataInfo'));
    }

    public function update(UnitRequest $request) : JsonResponse
    {
       DB::beginTransaction();
       try {
           $data = $request->validated();
           if ($request->hasFile('image'))
               $data['image'] = $this->imageUpload($request->file('image'), 'footer_menu');

            $data['updated_at'] = currentTimeStamp();

           $dataInfo = $this->repository->update($data,request()->id);
           if ($dataInfo->wasChanged())
           {
               $message = 'Unit Updated Successfully';
               $this->storeAdminWorkLog($dataInfo->id,'footer_menus',$message);
               /** @var Admin|null $admin */
               $admin = auth('admin')->user();
               $url = ($admin && $admin->can('Unit-List')) ? route('admin.unit.index') : null;
               DB::commit();
               return response()->json($this->successResponse($message, $url, null), 200);
           } else {
               DB::rollBack();
               $message = "Failed To Update Unit.";
               return response()->json($this->warningResponse($message, null, null), 200);
           }
       } catch (Exception $err) {
           DB::rollBack();
           $this->storeSystemError('Admin','UnitController','update',substr($err,0,1000));
           DB::commit();
           $message = "Server Errors Occur.Please Try Again.";
           $url = url()->previous();
           return response()->json($this->errorResponse($message, $url, null), 200);
       }
    }

    public function destroy($id):JsonResponse
    {
        DB::beginTransaction();
        try {
            if ($this->repository->delete($id))
            {
                $message = 'Unit Deleted Successfully';
                $this->storeAdminWorkLog($id,'footer_menus',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Unit.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','UnitController','destroy',substr($err,0,1000));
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
                $message = 'Unit '.request()->status.' Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'Units',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To ".request()->status." Unit.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','UnitController','changeStatus',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
    function loadChildUnit() : JsonResponse {

        $dataList=$this->repository->getChildCategories(request()->dataId);
        return response()->json($dataList);
    }
}
