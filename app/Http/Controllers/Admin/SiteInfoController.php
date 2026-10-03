<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller as BaseController;
use App\Repositories\SiteInfoRepository;
use App\Http\Requests\SiteInfoRequest;
use App\Traits\SystemTrait;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use DB;

class SiteInfoController extends BaseController
{
    use SystemTrait;
    protected $repository;

    public function __construct(SiteInfoRepository $repository)
    {
        $this->repository = $repository;
    }
    function index(): View
    {

        $dataInfo = $this->repository->find();

        return view('admins.siteInfo.index', compact('dataInfo'));
    }

    public function store(SiteInfoRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('logo', 'public');
                $data['logo'] = $logoPath;
            }

            if ($request->hasFile('favicon')) {
                $faviconPath = $request->file('favicon')->store('favicon', 'public');
                $data['favicon'] = $faviconPath;
            }

            $dataInfo = $this->repository->createOrUpdate($data);

            if ($dataInfo) {
                $message = 'Company Info ' . (($dataInfo->wasChanged()) ? 'Updated' : 'Created') . ' Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'site_infos', $message);
                $url = (auth('admin')->user()->can('site-info')) ? route('admin.aboutUs.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Create Siteminfo.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'SiteInfoController', 'store', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = url()->back();

            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
    // public function store(SiteInfoRequest $request) : JsonResponse
    // {
    //     DB::beginTransaction();
    //     try {
    //         $data = $request->validated();
    //         $dataInfo=$this->repository->createOrUpdate($data);

    //         if ($dataInfo) {
    //             $message = 'Company Info '.(($dataInfo->wasChanged())?'Updated':'Created').' Successfully';
    //             $this->storeAdminWorkLog($dataInfo->id,'site_infos',$message);
    //             $url = (auth('admin')->user()->can('site-info')) ? route('admin.aboutUs.index') : null;
    //             DB::commit();
    //             return response()->json($this->successResponse($message, $url, null), 200);

    //         } else {
    //             DB::rollBack();
    //             $message = "Failed To Create Siteminfo.";
    //             return response()->json($this->warningResponse($message, null, null), 200);
    //         }
    //     } catch (Exception $err) {
    //         DB::rollBack();
    //         $this->storeSystemError('Admin','SiteInfoController','store',substr($err,0,1000));
    //         DB::commit();
    //         $message = "Server Errors Occur.Please Try Again.";
    //         $url = url()->back();

    //         return response()->json($this->errorResponse($message, $url, null), 200);
    //     }

    // }

}
