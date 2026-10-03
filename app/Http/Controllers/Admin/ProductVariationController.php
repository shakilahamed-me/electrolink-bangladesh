<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller as BaseController;
use App\Repositories\ProductVariationRepository;
use App\Http\Requests\ProductVariationRequest;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
class ProductVariationController extends BaseController
{

    public function __construct(ProductVariationRepository $repository)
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
            $data->editUrl = route('admin.productVariation.edit',['id'=>$data->id]);
            $data->statusChangeUrl = route('admin.productVariation.status.change',['id'=>$data->id,'status'=>($data->status=='Active')?'Inactive':'Active']);
            $data->deleteUrl = route('admin.productVariation.delete',['id'=>$data->id]);
            return $data;
        });

        $datas=regeneratePagination($formatedDatas,$datas->total(),$datas->perPage(),$datas->currentPage());

        return view('admins.productVariation.index',compact('datas','dataFields','tableHeaders'));
    }
    public function store(ProductVariationRequest $request)
    {
        $data = $request->validated();
        $dataInfo = $this->repository->create($data);
        // Redirect or return response
    }

    public function update(ProductVariationRequest $request, $id)
    {
        $data = $request->validated();
        $dataInfo = $this->repository->update($data, $id);
        // Redirect or return response
    }

    public function destroy($id):JsonResponse
    {
        DB::beginTransaction();
        try {
            if ($this->repository->delete($id))
            {
                $message = 'ProductVariation Deleted Successfully';
                $this->storeAdminWorkLog($id,'ProductVariations',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete ProductVariation.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','ProductVariationController','destroy',substr($err,0,1000));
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
                $message = 'ProductVariation '.request()->status.' Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'ProductVariations',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To ".request()->status." ProductVariation.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','ProductVariationController','changeStatus',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}
