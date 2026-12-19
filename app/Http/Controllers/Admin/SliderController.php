<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller as BaseController;
use App\Repositories\SliderRepository;
use App\Http\Requests\SliderRequest;
use Illuminate\Http\JsonResponse;
use App\Traits\SystemTrait;
use App\Models\Admin;
use Exception;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class SliderController extends BaseController
{
    use SystemTrait;
   protected $repository;
    public function __construct(SliderRepository $repository)
    {
        $this->repository = $repository;
    }
    function index(): View
    {

        $tableHeaders=['Sl/No','Slider','Title','Url','Url Type','Status','Action'];

        $dataFields=[
            ['fieldName'=>'slider','class'=>'text-center','isImage'=>true,'height'=>30,'width'=>50],
            ['fieldName'=>'title','class'=>'text-center'],
            ['fieldName'=>'target_url','class'=>'text-center'],
            ['fieldName'=>'url_type','class'=>'text-center'],
            ['fieldName'=>'status','class'=>'text-center'],
        ];


        $query=$this->repository->list();

        if(request()->filled('title'))
            $query->whereLike('title',request()->title.'%');

        $datas=$query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes=[
                [
                    'route'=>route('admin.slider.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class'=>getStatusChangeBtn($data->status).' btn- status_change',
                    'icon'=>getStatusChangeIcon($data->status),
                    'text'=>null,
                    'title'=>'Status Change',
                ],
                [
                    'route'=>route('admin.slider.edit', ['id' => $data->id]),
                    'class'=>'text-center text-light btn-dark',
                    'icon'=>'edit-2',
                    'text'=>null,
                    'title'=>'Edit',
                ],
                [
                    'route'=>route('admin.slider.delete', ['id' => $data->id]),
                    'class'=>'btn-danger text-center text-light delete',
                    'icon'=>'trash',
                    'title'=>null,
                ],
            ];
            return $data;
        });

        $datas=regeneratePagination($formatedDatas,$datas->total(),$datas->perPage(),$datas->currentPage());

        return view('admins.slider.index',compact('datas','dataFields','tableHeaders'));
    }

    public function create() : View
    {
        return view('admins.slider.create');
    }

    public function store(SliderRequest $request) : JsonResponse
    {
        DB::beginTransaction();
        try {

            $data = $request->validated();

            if ($request->hasFile('slider'))
                $data['slider']     = $this->imageUpload($request->file('slider'), 'slider');



            $dataInfo = $this->repository->create($data);

            if ($dataInfo) {

                $message = 'Slider Created Successfully';

                $this->storeAdminWorkLog($dataInfo->id,'admins',$message);

                $url = route('admin.slider.create');
                // $url = (auth('admin')->user()->can('Slider-List')) ? route('admin.slider.index') : null;

                DB::commit();

                return response()->json($this->successResponse($message, $url, null), 200);

            } else {
                DB::rollBack();

                $message = "Failed To Create Slider.";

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
        // dd($dataInfo);
        return view('admins.slider.edit',compact('dataInfo'));
    }

    public function update(SliderRequest $request) : JsonResponse
    {
        DB::beginTransaction();
        try {

            $data = $request->validated();

            if ($request->hasFile('slider'))
                $data['slider']     = $this->imageUpload($request->file('slider'), 'slider');



            $dataInfo = $this->repository->update($data, request()->id);

            if ($dataInfo->wasChanged()) {

                $message = 'Slider Updated Successfully';

                $this->storeAdminWorkLog($dataInfo->id,'sliders',$message);

                /** @var Admin|null $admin */
                $admin = auth('admin')->user();
                $url = ($admin && $admin->can('Slider-List')) ? route('admin.slider.index') : null;

                DB::commit();

                return response()->json($this->successResponse($message, $url, null), 200);

            } else {
                DB::rollBack();

                $message = "Failed To Update Slider.";

                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();

            $this->storeSystemError('Admin','SliderController','update',substr($err,0,1000));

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
                $message = 'Slider Deleted Successfully';
                $this->storeAdminWorkLog($id,'Sliders',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Slider.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','SliderController','destroy',substr($err,0,1000));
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
                $message = 'Slider '.request()->status.' Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'Sliders',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To ".request()->status." Slider.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','SliderController','changeStatus',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}
