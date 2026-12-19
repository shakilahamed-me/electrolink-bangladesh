<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller as BaseController;
use App\Models\Admin;
use App\Repositories\ModuleRepository;
use App\Http\Requests\ModuleRequest;
use App\Repositories\PermissionRepository;
use App\Services\LibraryService;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;
use App\Traits\SystemTrait;

class ModuleController extends BaseController
{
    use SystemTrait;
    protected $libraryService,$repository,$permissionRepository;
    public function __construct(ModuleRepository $repository,PermissionRepository $permissionRepository,LibraryService $libraryService)
    {
        $this->repository = $repository;
        $this->permissionRepository = $permissionRepository;
        $this->libraryService = $libraryService;
    }
    function index() : View {

        $tableHeaders=['Sl/No','Module Name','Parent Module','Route Name','Permission','Sorting','Status','Action'];

        $dataFields=[
            ['fieldName'=>'name','class'=>'text-center'],

            ['fieldName'=>'parent','class'=>'text-center','hasSubField'=>true,'subFieldName'=>'name'],
            ['fieldName'=>'route','class'=>'text-center'],
            ['fieldName'=>'permission_name','class'=>'text-center'],
            ['fieldName'=>'sorting','class'=>'text-center'],
            ['fieldName'=>'status','class'=>'text-center'],
        ];

        $modules=$this->repository->parentModules();

        $query=$this->repository->list()
                ->with('parent')
                ->orderBy('sorting','asc');

        if(request()->filled('name'))
            $query->where('name','like',request()->name.'%');

        if(request()->filled('parent_id'))
            $query->where('parent_id',request()->parent_id);

        $datas=$query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes=[
                [
                    'route'=>route('admin.module.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class'=>getStatusChangeBtn($data->status).' btn-  status_change',
                    'icon'=>getStatusChangeIcon($data->status),
                    'text'=>null,
                    'title'=>'Status Change',
                ],
                [
                    'route'=>route('admin.module.edit', ['id' => $data->id]),
                    'class'=>'text-center text-light btn-dark',
                    'icon'=>'edit-2',
                    'text'=>null,
                    'title'=>'Edit',
                ],
                [
                    'route'=>route('admin.module.delete', ['id' => $data->id]),
                    'class'=>'btn-danger text-center text-light delete',
                    'icon'=>'trash',
                    'title'=>null,
                ],
            ];
            return $data;
        });

        $datas=regeneratePagination($formatedDatas,$datas->total(),$datas->perPage(),$datas->currentPage());

        return view('admins.module.index',compact('datas','dataFields','tableHeaders','modules'));
    }
    function create () : View {

        $modules=$this->repository->list()
                    ->whereNull('parent_id')
                    ->get();

        $icons=$this->libraryService->icons();

        $routes=$this->libraryService->addAndListRoutes();


        return view('admins.module.create',compact('modules','routes','icons'));
    }
    public function store(ModuleRequest $request):JsonResponse
    {
        DB::beginTransaction();

        try{

            $data = $request->validated();

            $permissionName=Str::slug($request->name);

            $data['permission_name']=$permissionName;

            $dataInfo = $this->repository->create($data);

            $permissionInfo=$this->permissionRepository->create(['name'=>$permissionName,'guard_name'=>'admin']);

            if($dataInfo && $permissionInfo){

                $message="Module Created Successfully.";

                $this->storeAdminWorkLog($dataInfo->id,'modules',$message);

                DB::commit();

                $url=route('admin.module.create');
                // $url=(auth('admin')->user()->can('Module-List')) ? route('module.index'):null;

                return response()->json($this->successResponse($message,null,null),200);
            }
            else{

                DB::rollBack();

                $message="Failed To Create Module.";

                return response()->json($this->warningResponse($message,null,null),200);

            }
        }
        catch(Exception $err){

            DB::rollBack();

            $this->storeSystemError('Admin','ModuleController','store',substr($err,0,1000));

            DB::commit();

            // $message="Server Errors Occur.Please Try Again.";
            $message=$err->getMessage();

            $url=null;//url()->previous();

            return response()->json($this->errorResponse($message,$url,null),200);

        }
    }

    public function edit():View
    {
        $modules=$this->repository->parentModules();

        $dataInfo=$this->repository->find(request()->id);

        $icons=$this->libraryService->icons();

        $routes=$this->libraryService->addAndListRoutes();

        return view('admins.module.edit',compact('modules','dataInfo','routes','icons'));
    }

    public function update(ModuleRequest $request):JsonResponse
    {
        DB::beginTransaction();

        try{

            $data = $request->validated();

            $permissionName=Str::slug($request->name);

            $data['permission_name']=$permissionName;

            $dataInfo = $this->repository->update($data,$request->id);

            // $permissionInfo = $this->permissionRepository->updateByName(['name'=>$permissionName,'guard_name'=>'admin'],$dataInfo->permission_name);

            if($dataInfo->wasChanged() ){

                $message="Module Updated Successfully.";

                $this->storeAdminWorkLog($dataInfo->id,'modules',$message);

                DB::commit();

                /** @var Admin|null $admin */
                $admin = auth('admin')->user();
                $url=($admin && $admin->can('Module-List')) ? route('admin.module.index'):null;

                return response()->json($this->successResponse($message,null,null),200);
            }
            else{

                DB::rollBack();

                $message="Failed To Update Module.";

                return response()->json($this->warningResponse($message,null,null),200);

            }
        }
        catch(Exception $err){

            DB::rollBack();

            $this->storeSystemError('Admin','ModuleController','update',substr($err,0,1000));

            DB::commit();

            $message="Server Errors Occur.Please Try Again.";

            $url=url()->previous();

            return response()->json($this->errorResponse($message,$url,null),200);

        }
    }

    public function destroy($id):JsonResponse
    {
        DB::beginTransaction();
        try {
            if ($this->repository->delete($id))
            {
                $message = 'Module Deleted Successfully';
                $this->storeAdminWorkLog($id,'Modules',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Module.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','ModuleController','destroy',substr($err,0,1000));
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
                $message = 'Module '.request()->status.' Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'Modules',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To ".request()->status." Module.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','ModuleController','changeStatus',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}
