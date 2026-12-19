<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\BlogRequest;
use App\Repositories\BlogRepository;
use App\Traits\SystemTrait;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogController extends BaseController
{
    use SystemTrait;
    protected $repository;
    public function __construct(BlogRepository $repository)
    {
        $this->repository = $repository;
    }
    function index(): View
    {

        $tableHeaders = ['Sl/No', 'Image', 'Title', 'Status', 'Action'];

        $dataFields = [
            ['fieldName' => 'image', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
            ['fieldName' => 'title', 'class' => 'text-center'],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];

        $query = $this->repository->list();

        if (request()->filled('title'))
            $query->where('title', 'like', '%' . request()->title . '%');

        $datas = $query->orderBy('id', 'desc')->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes = [
                [
                    'route' => route('admin.blog.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.blog.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon' => 'edit-2',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.blog.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                ],
            ];
            if ($data->type == 'Projects') {
                $data->type = 'Other Activities';
            } elseif ($data->type == 'Blog') {
                 $data->type = 'Blog';
            }

            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.blog.index', compact('datas', 'dataFields', 'tableHeaders'));
    }

    public function create()
    {
        $categoryRepo = app(\App\Repositories\CategoryRepository::class);
        $mainCategories = $categoryRepo->mainCategories('Resource');
        return view('admins.blog.create', compact('mainCategories'));
    }

    public function store(BlogRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $data['type'] = $data['type'] ?? 'Blog';
            $data['status'] = $data['status'] ?? 'Active';
            if (!isset($data['sorting']) || is_null($data['sorting']) || $data['sorting'] === '') {
                $data['sorting'] = 1;
            }
            if (empty($data['slug'])) {
                $data['slug'] = \Illuminate\Support\Str::slug($data['title']);
            }
            if (empty($data['meta_title'])) {
                $data['meta_title'] = $data['title'];
            }
            if (empty($data['meta_description']) && !empty($request->content)) {
                $data['meta_description'] = \Illuminate\Support\Str::limit(trim(strip_tags($request->content)), 160, '');
            }

            if ($request->hasFile('image'))
                $data['image']     = $this->imageUpload($request->file('image'), 'images/blog');


            $dataInfo = $this->repository->create($data);

            if ($dataInfo && $this->storeDescription($dataInfo->id, 'blogs', $request->content ?? '', 'blog')) {
                $message = 'Blog Created Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'blogs', $message);
                $url = route('admin.blog.index');
                // $url = (auth('admin')->user()->can('blog-List')) ? route('admin.blog.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Create blog.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'BlogController', 'store', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur. Please Try Again.";
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function edit()
    {
        $dataInfo = $this->repository->find(request()->id);
        if (!$dataInfo) {
            return redirect()->route('admin.blog.index')->with('error', 'Blog not found.');
        }
        $categoryRepo = app(\App\Repositories\CategoryRepository::class);
        $mainCategories = $categoryRepo->mainCategories('Resource');
        $subCategories = [];
        if($dataInfo->category_id) {
            $subCategories = $categoryRepo->getSubCategoriesByParentId($dataInfo->category_id);
        }

        return view('admins.blog.edit', compact('dataInfo', 'mainCategories', 'subCategories'));
    }

    public function update(BlogRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $data['type'] = $data['type'] ?? 'Blog';
            $data['status'] = $data['status'] ?? 'Active';
            if (!isset($data['sorting']) || is_null($data['sorting']) || $data['sorting'] === '') {
                $data['sorting'] = 1;
            }
            if (empty($data['slug'])) {
                $data['slug'] = \Illuminate\Support\Str::slug($data['title']);
            }
            if (empty($data['meta_title'])) {
                $data['meta_title'] = $data['title'];
            }
            if (empty($data['meta_description']) && !empty($request->content)) {
                $data['meta_description'] = \Illuminate\Support\Str::limit(trim(strip_tags($request->content)), 160, '');
            }

            $blogOldInfo = $this->repository->find(request()->id);
            if (!$blogOldInfo) {
                DB::rollBack();
                return response()->json($this->warningResponse('Blog not found.', route('admin.blog.index'), null), 200);
            }
            if ($request->hasFile('image')) {
                $this->fileDelete($blogOldInfo->image);
                $data['image'] = $this->imageUpload($request->file('image'), 'images/blog');
            }


            $dataInfo = $this->repository->update($data, request()->id);
            $this->deleteDescription($dataInfo->id, 'blogs', 'blog');

            if ($dataInfo && $this->storeDescription($dataInfo->id, 'blogs', $request->content ?? '', 'blog')) {
                $message = 'Blog Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'blogs', $message);
                $url = route('admin.blog.index');
                // $url = (auth('admin')->user()->can('blog-List')) ? route('admin.blog.index') : null;

                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Update blog.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'BlogController', 'update', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur. Please Try Again.";
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function destroy($id): JsonResponse
    {
        DB::beginTransaction();
        try {

            $blogOldInfo = $this->repository->find($id);
            if (!$blogOldInfo) {
                return response()->json($this->warningResponse("blog not found.", null, null), 200);
            }
            $this->fileDelete($blogOldInfo->image);
            $this->deleteDescription($id, 'blogs', 'blog');

            if ($this->repository->delete($id)) {
                $message = 'Blog Deleted Successfully';
                $this->storeAdminWorkLog($id, 'blogs', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete blog.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'BlogController', 'destroy', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    function changeStatus(): JsonResponse
    {

        DB::beginTransaction();
        try {

            $dataInfo = $this->repository->changeStatus(request());

            if ($dataInfo->wasChanged()) {
                $message = 'blog ' . request()->status . ' Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'blogs', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To " . request()->status . " blog.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'BlogController', 'changeStatus', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}
