<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Illuminate\View\View;
use App\Traits\SystemTrait;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\GalleryRequest;
use App\Repositories\GalleryRepository;

class GalleryController extends Controller
{
     use SystemTrait;
    protected $repository;
    public function __construct(GalleryRepository $repository)
    {
        $this->repository = $repository;
    }
    function index() : View {

        $tableHeaders=['Sl/No','Image','Sort Order','Status','Action'];

        $dataFields=[
            ['fieldName'=>'image','class'=>'text-center','isImage'=>true,'height'=>40,'width'=>40],
            ['fieldName'=>'sorting','class'=>'text-center'],
            ['fieldName'=>'status','class'=>'text-center'],
        ];


        $query=$this->repository->list()->orderBy('sorting','asc');

        if(request()->filled('name'))
            $query->where('name','like',request()->name.'%');

        $datas=$query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes=[
                [
                    'route'=>route('admin.gallery.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class'=>getStatusChangeBtn($data->status).' btn- status_change',
                    'icon'=>getStatusChangeIcon($data->status),
                    'text'=>null,
                    'title'=>'Status Change',
                ],
                [
                    'route'=>route('admin.gallery.edit', ['id' => $data->id]),
                    'class'=>'text-center text-light btn-dark',
                    'icon'=>'edit-2',
                    'text'=>null,
                    'title'=>'Edit',
                ],
                [
                    'route'=>route('admin.gallery.delete', ['id' => $data->id]),
                    'class'=>'btn-danger text-center text-light delete',
                    'icon'=>'trash',
                    'title'=>null,
                ],
            ];
            return $data;
        });

        $datas=regeneratePagination($formatedDatas,$datas->total(),$datas->perPage(),$datas->currentPage());

        return view('admins.gallery.index',compact('datas','dataFields','tableHeaders'));
    }

    public function create()
    {
        return view('admins.gallery.create');
    }
    public function store(GalleryRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            if ($request->hasFile('image'))
                $data['image']     = $this->imageUpload($request->file('image'), 'gallery');

            $dataInfo = $this->repository->create($data);

            if ($dataInfo) {
                $message = 'Gallery Added Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'gallery',$message);
                $url = route('admin.gallery.create');
                // $url = (auth('admin')->user()->can('Brand-List')) ? route('admin.brand.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();

                $message = "Failed To Create Gallery.";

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

        return view('admins.gallery.edit',compact('dataInfo'));
    }

    public function update(GalleryRequest $request)
    {
        DB::beginTransaction();
        try {

            $data = $request->validated();

            if ($request->hasFile('image'))
                $data['image']     = $this->imageUpload($request->file('image'), 'gallery');

            $dataInfo = $this->repository->update($data,request()->id);

            if ($dataInfo) {

                $message = 'Gallery Updated Successfully';

                $this->storeAdminWorkLog($dataInfo->id,'gallery',$message);

                $url = route('admin.gallery.index');
                // $url = (auth('admin')->user()->can('Brand-List')) ? route('admin.brand.index') : null;

                DB::commit();

                return response()->json($this->successResponse($message, $url, null), 200);

            } else {
                DB::rollBack();

                $message = "Failed To Update Gallery.";

                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();

            $this->storeSystemError('Admin','GalleryController','update',substr($err,0,1000));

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
                $message = 'Gallery Deleted Successfully';
                $this->storeAdminWorkLog($id,'Gallery',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Gallery.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','GalleryController','destroy',substr($err,0,1000));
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
                $message = 'Gallery '.request()->status.' Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'Gallery',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To ".request()->status." Gallery.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','GalleryController','changeStatus',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}
