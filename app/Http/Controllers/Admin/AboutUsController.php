<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller as BaseController;
use App\Repositories\AboutUsRepository;
use App\Http\Requests\AboutUsRequest;
use Illuminate\Http\JsonResponse;
use App\Models\Admin;
use App\Traits\SystemTrait;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AboutUsController extends BaseController
{

    use SystemTrait;

    protected $repository;

    public function __construct(AboutUsRepository $repository)
    {
        $this->repository = $repository;
    }
    
    function index() : View {
        $type = request('type', 'Who We Are');
        
        $dataInfo = $this->repository->findByType($type);
        
        // If no record exists for this type, create an empty one
        if (!$dataInfo) {
            $dataInfo = new \App\Models\AboutUs();
            $dataInfo->type = $type;
        }

        return view('admins.aboutUs.index', compact('dataInfo'));
    }

    public function store(AboutUsRequest $request) : JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            
            if ($request->hasFile('image')) {
                $data['image'] = $this->imageUpload($request->file('image'), 'images/about-us');
            }
            
            $dataInfo=$this->repository->createOrUpdate($data);

            if ($dataInfo) {
                $message = 'About Us '.(($dataInfo->wasChanged())?'Updated':'Created').' Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'about_us',$message);
                /** @var Admin|null $admin */
                $admin = auth('admin')->user();
                $url = ($admin && $admin->can('about-us')) ? route('admin.aboutUs.index', ['type' => $dataInfo->type]) : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);

            } else {
                DB::rollBack();
                $message = "Failed To Create About Us.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','AboutUsController','store',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = url()->previous();

            return response()->json($this->errorResponse($message, $url, null), 200);
        }

    }

}
