<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller as BaseController;
use App\Repositories\BannerRepository;
use App\Http\Requests\BannerRequest;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use App\Models\Admin;
use App\Traits\SystemTrait;
use Exception;
use Illuminate\Support\Facades\DB;

class BannerController extends BaseController
{
    use SystemTrait;
    protected $repository;
    public function __construct(BannerRepository $repository)
    {
        $this->repository = $repository;
    }
    function index() : View {

        $tableHeaders=['Sl/No','Banner','Title','Url','Status','Action'];

        $dataFields=[
            ['fieldName'=>'banner','class'=>'text-center','isImage'=>true,'height'=>30,'width'=>50],
            ['fieldName'=>'title','class'=>'text-center'],
            ['fieldName'=>'target_url','class'=>'text-center'],
            ['fieldName'=>'status','class'=>'text-center'],
        ];


        $query=$this->repository->list();

        if(request()->filled('title'))
            $query->where('title','like',request()->title.'%');

        $datas=$query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes=[
                [
                    'route'=>route('admin.banner.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class'=>getStatusChangeBtn($data->status).' btn- status_change',
                    'icon'=>getStatusChangeIcon($data->status),
                    'text'=>null,
                    'title'=>'Status Change',
                ],
                [
                    'route'=>route('admin.banner.edit', ['id' => $data->id]),
                    'class'=>'text-center text-light btn-dark',
                    'icon'=>'edit-2',
                    'text'=>null,
                    'title'=>'Edit',
                ],
                [
                    'route'=>route('admin.banner.delete', ['id' => $data->id]),
                    'class'=>'btn-danger text-center text-light delete',
                    'icon'=>'trash',
                    'title'=>null,
                ],
            ];
            return $data;
        });

        $datas=regeneratePagination($formatedDatas,$datas->total(),$datas->perPage(),$datas->currentPage());


        return view('admins.banner.index',compact('datas','dataFields','tableHeaders'));
    }
    public function store(BannerRequest $request):JsonResponse
    {
        DB::beginTransaction();
        try {

            $data = $request->validated();
            $data['target_url'] = BannerRepository::normalizeTargetUrl($data['target_url'] ?? '');

            if ($request->hasFile('banner'))
                $data['banner']     = $this->imageUpload($request->file('banner'), 'banner');

            $dataInfo = $this->repository->create($data);

            if ($dataInfo) {

                $message = 'Banner Created Successfully';

                $this->storeAdminWorkLog($dataInfo->id,'banners',$message);

                /** @var Admin|null $admin */
                $admin = auth('admin')->user();
                $url = ($admin && $admin->can('Banner-List')) ? route('admin.banner.index') : null;

                DB::commit();

                return response()->json($this->successResponse($message, $url, null), 200);

            } else {
                DB::rollBack();

                $message = "Failed To Create Banner.";

                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();

            $this->storeSystemError('Admin','BannerController','store',substr($err,0,1000));

            DB::commit();

            $message = "Server Errors Occur.Please Try Again.";

            $url = url()->previous();

            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function create()
    {
        return view('admins.banner.create');
    }

    public function edit():View
    {
        $dataInfo=$this->repository->find(request()->id);
        return view('admins.banner.edit', compact('dataInfo'));

    }

    public function update(BannerRequest $request):JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $data['target_url'] = BannerRepository::normalizeTargetUrl($data['target_url'] ?? '');
            if ($request->hasFile('banner'))
                $data['banner'] = $this->imageUpload($request->file('banner'), 'banner');

            $data['updated_at'] = currentTimeStamp();

            $dataInfo = $this->repository->update($data,$request->id);

            if ($dataInfo->wasChanged())
            {
                $message = 'Banner Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'banners',$message);
                /** @var Admin|null $admin */
                $admin = auth('admin')->user();
                $url = ($admin && $admin->can('Banner-List')) ? route('admin.banner.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Updated Banner.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','BannerController','update',substr($err,0,1000));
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
                $message = 'Banner Deleted Successfully';
                $this->storeAdminWorkLog($id,'banners',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Banner.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','BannerController','destroy',substr($err,0,1000));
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
                $message = 'Banner '.request()->status.' Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'banners',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To ".request()->status." Banner.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','BannerController','changeStatus',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}
