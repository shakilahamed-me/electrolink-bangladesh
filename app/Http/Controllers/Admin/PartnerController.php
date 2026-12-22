<?php

namespace App\Http\Controllers\Admin;

use App\Traits\SystemTrait;
use Illuminate\Routing\Controller as BaseController;
use App\Repositories\PartnerRepository;
use App\Http\Requests\PartnerRequest;
use Illuminate\View\View;
use Illuminate\Http\Request;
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
        $items = $this->repository->list()
            ->orderBy('sorting', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return view('admins.partner.index', compact('items'));
    }

    public function bulkUpload(Request $request): JsonResponse
    {
        $request->validate([
            'logos'   => 'required|array|min:1',
            'logos.*' => 'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:15360',
        ]);

        DB::beginTransaction();
        try {
            $maxSort = (int) (\App\Models\Partner::max('sorting') ?? 0);
            $uploaded = 0;

            foreach ($request->file('logos') as $file) {
                $path = $this->imageUpload($file, 'partners');
                $maxSort++;
                $this->repository->create([
                    'name'    => 'Partner #' . $maxSort,
                    'logo'    => $path,
                    'sorting' => $maxSort,
                    'status'  => 'Active',
                ]);
                $uploaded++;
            }

            $this->storeAdminWorkLog(0, 'partners', "Uploaded {$uploaded} partner logo(s)");
            DB::commit();

            return response()->json($this->successResponse("{$uploaded} logo(s) uploaded successfully.", route('admin.partner.index'), null), 200);
        } catch (\Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'PartnerController', 'bulkUpload', substr($err->getMessage(), 0, 1000));
            return response()->json($this->errorResponse('Failed to upload logos. Please try again.', null, null), 200);
        }
    }

    public function reorder(Request $request): JsonResponse
    {
        $request->validate([
            'order'   => 'required|array',
            'order.*' => 'integer',
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->order as $position => $id) {
                \App\Models\Partner::where('id', $id)->update(['sorting' => $position + 1]);
            }
            DB::commit();
            return response()->json(['status' => true, 'message' => 'Partner order updated.'], 200);
        } catch (\Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'PartnerController', 'reorder', substr($err->getMessage(), 0, 1000));
            return response()->json(['status' => false, 'message' => 'Failed to update order.'], 500);
        }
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
