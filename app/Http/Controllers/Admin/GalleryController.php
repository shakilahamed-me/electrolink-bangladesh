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
        $items = $this->repository->list()
            ->orderBy('sorting', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return view('admins.gallery.index', compact('items'));
    }

    public function bulkUpload(Request $request): JsonResponse
    {
        $request->validate([
            'images'   => 'required|array|min:1',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:15360',
        ]);

        DB::beginTransaction();
        try {
            $maxSort = (int) (\App\Models\Gallery::whereNull('deleted_at')->max('sorting') ?? 0);
            $uploaded = 0;

            foreach ($request->file('images') as $file) {
                $path = $this->imageUpload($file, 'gallery');
                $maxSort++;
                $this->repository->create([
                    'name'    => 'Photo #' . $maxSort,
                    'image'   => $path,
                    'sorting' => $maxSort,
                    'status'  => 'Active',
                ]);
                $uploaded++;
            }

            $this->storeAdminWorkLog(0, 'gallery', "Uploaded {$uploaded} gallery photo(s)");
            DB::commit();

            return response()->json($this->successResponse("{$uploaded} photo(s) uploaded successfully.", route('admin.gallery.index'), null), 200);
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'GalleryController', 'bulkUpload', substr($err->getMessage(), 0, 1000));
            return response()->json($this->errorResponse('Failed to upload photos. Please try again.', null, null), 200);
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
                \App\Models\Gallery::where('id', $id)->update(['sorting' => $position + 1]);
            }
            DB::commit();
            return response()->json(['status' => true, 'message' => 'Gallery order updated.'], 200);
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'GalleryController', 'reorder', substr($err->getMessage(), 0, 1000));
            return response()->json(['status' => false, 'message' => 'Failed to update order.'], 500);
        }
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
