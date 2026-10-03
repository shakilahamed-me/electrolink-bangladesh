<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Illuminate\View\View;
use App\Traits\SystemTrait;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\FeedbackRequest;
use App\Repositories\FeedbackRepository;

class FeedbackController extends Controller
{
      use SystemTrait;
    protected $repository;
    public function __construct(FeedbackRepository $repository)
    {
        $this->repository = $repository;
    }
    function index() : View {

        $tableHeaders=['Sl/No','Image','Client Name','Designation','Status','Action'];

        $dataFields=[
            ['fieldName'=>'image','class'=>'text-center','isImage'=>true,'height'=>30,'width'=>30],
            ['fieldName'=>'name','class'=>'text-center'],
            ['fieldName'=>'designation','class'=>'text-center'],
            ['fieldName'=>'status','class'=>'text-center'],
        ];


        $query=$this->repository->list();

        if(request()->filled('name'))
            $query->where('name','like',request()->name.'%');

        $datas=$query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes=[
                [
                    'route'=>route('admin.feedback.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class'=>getStatusChangeBtn($data->status).' btn- status_change',
                    'icon'=>getStatusChangeIcon($data->status),
                    'text'=>null,
                    'title'=>'Status Change',
                ],
                [
                    'route'=>route('admin.feedback.edit', ['id' => $data->id]),
                    'class'=>'text-center text-light btn-dark',
                    'icon'=>'edit-2',
                    'text'=>null,
                    'title'=>'Edit',
                ],
                [
                    'route'=>route('admin.feedback.delete', ['id' => $data->id]),
                    'class'=>'btn-danger text-center text-light delete',
                    'icon'=>'trash',
                    'title'=>null,
                ],
            ];
            return $data;
        });

        $datas=regeneratePagination($formatedDatas,$datas->total(),$datas->perPage(),$datas->currentPage());

        return view('admins.feedback.index',compact('datas','dataFields','tableHeaders'));
    }

    public function create()
    {
        return view('admins.feedback.create');
    }
    public function store(FeedbackRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            if ($request->hasFile('image'))
                $data['image']     = $this->imageUpload($request->file('image'), 'feedback');

            $dataInfo = $this->repository->create($data);
            // dd($dataInfo);

            if ($dataInfo) {
                $message = 'Feedback Added Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'feedbacks',$message);
                $url =  route('admin.feedback.create');
                // $url = (auth('admin')->user()->can('Brand-List')) ? route('admin.brand.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();

                $message = "Failed To Create Feedback.";

                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();

            $this->storeSystemError('Admin','AdminController','store',substr($err,0,1000));

            DB::commit();

            $message = "Server Errors Occur.Please Try Again.";

            $url = url()->previous();

            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
    public function edit():View
    {
        $dataInfo=$this->repository->find(request()->id);

        return view('admins.feedback.edit',compact('dataInfo'));
    }
    public function update(FeedbackRequest $request)
    {
        DB::beginTransaction();
        try {

            $data = $request->validated();

            if ($request->hasFile('image'))
                $data['image']     = $this->imageUpload($request->file('image'), 'feedback');

            $dataInfo = $this->repository->update($data,request()->id);

            if ($dataInfo) {

                $message = 'Feedback Updated Successfully';

                $this->storeAdminWorkLog($dataInfo->id,'feedbacks',$message);

                $url = route('admin.feedback.index');
                // $url = (auth('admin')->user()->can('Brand-List')) ? route('admin.brand.index') : null;

                DB::commit();

                return response()->json($this->successResponse($message, $url, null), 200);

            } else {
                DB::rollBack();

                $message = "Failed To Update Feedback.";

                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();

            $this->storeSystemError('Admin','FeedbackController','update',substr($err,0,1000));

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
                $message = 'Feedback Deleted Successfully';
                $this->storeAdminWorkLog($id,'Feedbacks',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Brand.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','FeedbackController','destroy',substr($err,0,1000));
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
                $message = 'Brand '.request()->status.' Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'Brands',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To ".request()->status." Brand.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','FeedbackController','changeStatus',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}
