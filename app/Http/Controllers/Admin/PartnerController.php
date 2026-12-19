<?php

namespace App\Http\Controllers\Admin;

use App\Traits\SystemTrait;
use Illuminate\Routing\Controller as BaseController;
use App\Repositories\PartnerRepository;
use App\Http\Requests\PartnerRequest;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class PartnerController extends BaseController
{
    use SystemTrait;
    protected $repository;

    public function __construct(PartnerRepository $repository)
    {
        $this->repository = $repository;
    }

    function index() : View {
        $tableHeaders=['Sl/No','Logo','Name','Link','Status','Action'];

        $dataFields=[
            ['fieldName'=>'logo','class'=>'text-center','isImage'=>true,'height'=>30,'width'=>100],
            ['fieldName'=>'name','class'=>'text-center'],
            ['fieldName'=>'link','class'=>'text-center'],
            ['fieldName'=>'status','class'=>'text-center'],
        ];

        $query = $this->repository->list();

        if(request()->filled('name'))
            $query->where('name','like',request()->name.'%');

        /** @var \Illuminate\Pagination\LengthAwarePaginator $datas */
        $datas = $query->paginate(20);

        $formatedDatas = $datas->getCollection()->map(function ($data) {
            $data->hasRoute = true;
            $data->routes=[
                [
                    'route'=>route('admin.partner.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class'=>getStatusChangeBtn($data->status).' btn- status_change',
                    'icon'=>getStatusChangeIcon($data->status),
                    'text'=>null,
                    'title'=>'Status Change',
                ],
                [
                    'route'=>route('admin.partner.edit', ['id' => $data->id]),
                    'class'=>'text-center text-light btn-dark',
                    'icon'=>'edit-2',
                    'text'=>null,
                    'title'=>'Edit',
                ],
                [
                    'route'=>route('admin.partner.delete', ['id' => $data->id]),
                    'class'=>'btn-danger text-center text-light delete',
                    'icon'=>'trash',
                    'title'=>null,
                ],
            ];
            return $data;
        });

        $datas=regeneratePagination($formatedDatas,$datas->total(),$datas->perPage(),$datas->currentPage());

        return view('admins.partner.index',compact('datas','dataFields','tableHeaders'));
    }

    public function create()
    {
        return view('admins.partner.create');
    }

    public function store(PartnerRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            if ($request->hasFile('logo'))
                $data['logo'] = $this->imageUpload($request->file('logo'), 'partner');

            $dataInfo = $this->repository->create($data);

            if ($dataInfo) {
                $message = 'Partner Created Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'partners',$message);
                $url = route('admin.partner.index');
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Create Partner.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (\Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','PartnerController','store',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occured. Please Try Again.";
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function edit($id):View
    {
        $dataInfo=$this->repository->find($id);
        return view('admins.partner.edit',compact('dataInfo'));
    }

    public function update(PartnerRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            if ($request->hasFile('logo'))
                $data['logo'] = $this->imageUpload($request->file('logo'), 'partner');

            $dataInfo = $this->repository->update($data, $id);

            if ($dataInfo) {
                $message = 'Partner Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'partners',$message);
                $url = route('admin.partner.index');
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Update Partner.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (\Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','PartnerController','update',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occured. Please Try Again.";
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
                $message = 'Partner Deleted Successfully';
                $this->storeAdminWorkLog($id,'partners',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Partner.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (\Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','PartnerController','destroy',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occured. Please Try Again.";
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
                $message = 'Partner '.request()->status.' Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'partners',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To ".request()->status." Partner.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (\Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','PartnerController','changeStatus',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occured. Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}
