<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Interfaces\HomeAboutInterface;
use Illuminate\Http\Request;
use App\Traits\SystemTrait;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use DB;
use Exception;

class HomeAboutController extends Controller
{
    use SystemTrait;

    protected $repository;

    public function __construct(HomeAboutInterface $repository)
    {
        $this->repository = $repository;
    }

    public function index(): View
    {
        $dataInfo = $this->repository->findFirst();
        return view('admins.homeAbout.index', compact('dataInfo'));
    }

    public function store(Request $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->only([
                'sub_title', 'title', 'description', 'button_text', 'button_link',
                'feature_1_title', 'feature_1_icon',
                'feature_2_title', 'feature_2_icon',
                'feature_3_title', 'feature_3_icon'
            ]);

            $dataInfo = $this->repository->createOrUpdate($data);

            // Handle Feature Icons
            $iconUpdates = [];
            for ($i = 1; $i <= 3; $i++) {
                if ($request->hasFile("feature_{$i}_icon")) {
                    $iconUpdates["feature_{$i}_icon"] = $this->imageUpload($request->file("feature_{$i}_icon"), 'images/home-about/icons');
                }
            }
            if (!empty($iconUpdates)) {
                $dataInfo->update($iconUpdates);
            }

            if ($request->hasFile('images')) {
                $imagePaths = [];
                foreach ($request->file('images') as $image) {
                    $imagePaths[] = $this->imageUpload($image, 'images/home-about');
                }
                $this->repository->saveImages($dataInfo->id, $imagePaths);
            }

            $message = 'Home About Content Updated Successfully';
            $this->storeAdminWorkLog($dataInfo->id, 'home_about_contents', $message);
            
            DB::commit();
            return response()->json($this->successResponse($message, route('admin.homeAbout.index'), null), 200);

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'HomeAboutController', 'store', substr($err, 0, 1000));
            $message = "Server Errors Occur. Please Try Again.";
            return response()->json($this->errorResponse($message, url()->previous(), null), 200);
        }
    }

    public function deleteImage($id): JsonResponse
    {
        try {
            if ($this->repository->deleteImage($id)) {
                return response()->json(['status' => 'success', 'message' => 'Image deleted successfully']);
            }
            return response()->json(['status' => 'error', 'message' => 'Failed to delete image'], 400);
        } catch (Exception $err) {
            return response()->json(['status' => 'error', 'message' => 'Server error'], 500);
        }
    }
}
