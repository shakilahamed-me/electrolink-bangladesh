<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller as BaseController;
use App\Repositories\AdminRepository;
use App\Http\Requests\AdminRequest;
use App\Http\Requests\ProfileUpdateRequest;
use App\Repositories\RoleRepository;
use App\Models\Admin;
use App\Traits\SystemTrait;
use Exception;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends BaseController
{
    use SystemTrait;
    protected $repository, $roleRepository;
    public function __construct(AdminRepository $repository, RoleRepository $roleRepository)
    {
        $this->repository = $repository;
        $this->roleRepository = $roleRepository;
    }
    function index(): View
    {

        $tableHeaders = ['Sl/No', 'photo', 'Name', 'Email', 'Phone', 'Role', 'Status', 'Action'];

        $dataFields = [
            ['fieldName' => 'photo', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
            ['fieldName' => 'full_name', 'class' => 'text-center'],
            ['fieldName' => 'email', 'class' => 'text-center'],
            ['fieldName' => 'phone', 'class' => 'text-center'],
            ['fieldName' => 'role', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];

        $roles = $this->roleRepository->all();

        $query = $this->repository->list()->with('role');

        if (request()->filled('name'))
            $query->where('name', 'like', request()->name . '%');

        if (request()->filled('email'))
            $query->whereLike('email', request()->email . '%');

        if (request()->filled('phone'))
            $query->whereLike('phone', request()->phone . '%');

        if (request()->filled('role_id'))
            $query->where('role_id', request()->role_id);

        $datas = $query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes = [
                [
                    'route' => route('admin.admin.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.admin.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon' => 'edit-2',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.admin.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.admin.index', compact('datas', 'dataFields', 'tableHeaders', 'roles'));
    }

    function create(): View
    {

        $roles = $this->roleRepository->list()
            ->get();

        return view('admins.admin.create', compact('roles'));
    }

    function edit($id): View
    {

        $dataInfo = $this->repository->find($id);

        if (empty($dataInfo))
            abort(404);

        $roles = $this->roleRepository->list()
            ->get();

        return view('admins.admin.edit', compact('dataInfo', 'roles'));
    }

    public function store(AdminRequest $request): JsonResponse
    {
        DB::beginTransaction();

        try {

            $data = $request->validated();

            if ($request->hasFile('photo'))
                $data['photo'] = $this->imageUpload($request->file('photo'), 'admins');

            if ($request->filled('password')) {
                // Admin model's setPasswordAttribute hashes the value
                $data['password'] = $request->password;
            } else {
                unset($data['password']);
            }

            $dataInfo = $this->repository->create($data);

            if ($dataInfo) {

                $message = "User Created Successfully.";

                $this->storeAdminWorkLog($dataInfo->id, 'admins', $message);

                /** @var Admin|null $admin */
                $admin = auth('admin')->user();
                $url = ($admin && $admin->can('Admin-List')) ? route('admin.admin.index') : null;

                DB::commit();

                return response()->json($this->successResponse($message, null, null), 200);
            } else {

                DB::rollBack();

                $message = "Failed To Create User.";

                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {

            DB::rollBack();

            $this->storeSystemError('Admin', 'AdminController', 'store', substr($err, 0, 1000));

            DB::commit();

            $message = "Server Errors Occur.Please Try Again.";

            $url = url()->previous();

            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function update(AdminRequest $request): JsonResponse
    {

        DB::beginTransaction();

        try {

            $data = $request->validated();

            if ($request->hasFile('photo'))
                $data['photo'] = $this->imageUpload($request->file('photo'), 'admins');

            if (!$request->filled('password')) {
                unset($data['password']);
            }

            $dataInfo = $this->repository->update($data, $request->id);

            if ($dataInfo) {

                $message = "User Updated Successfully.";

                $this->storeAdminWorkLog($dataInfo->id, 'admins', $message);

                /** @var Admin|null $admin */
                $admin = auth('admin')->user();
                $url = ($admin && $admin->can('Admin-List')) ? route('admin.admin.index') : null;

                DB::commit();

                return response()->json($this->successResponse($message, null, null), 200);
            } else {

                DB::rollBack();

                $message = "Failed To Update User.";

                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {

            DB::rollBack();

            $this->storeSystemError('Admin', 'AdminController', 'update', substr($err, 0, 1000));

            DB::commit();

            $message = "Server Errors Occur.Please Try Again.";

            $url = url()->previous();

            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function destroy($id): JsonResponse
    {
        if ((int) $id === (int) auth('admin')->id()) {
            return response()->json($this->warningResponse('You cannot delete your own active account.', null, null), 200);
        }

        DB::beginTransaction();
        try {
            if ($this->repository->delete($id)) {
                $message = 'Admin Deleted Successfully';
                $this->storeAdminWorkLog($id, 'admins', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Admin.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'AdminController', 'destroy', substr($err, 0, 1000));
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
                $message = 'Admin ' . request()->status . ' Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'banners', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To " . request()->status . " Admin.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'AdminController', 'changeStatus', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }



    public function profileDetails(): View
    {
        $dataInfo = $this->repository->find(auth('admin')->user()->id ?? null);
        if (empty($dataInfo))
            abort(404);
        return view('admins.admin.profile', compact('dataInfo'));
    }

    public function updateProfile(ProfileUpdateRequest $request)
    {
        $data = $request->validated();
        $dataInfo = $this->repository->update($data, auth('admin')->user()->id);
        $message = auth('admin')->user()->first_name . ' Successfully update your profile info';
        $this->storeAdminWorkLog($dataInfo->id, 'admins', $message);
        $url = url()->previous();
        return response()->json($this->successResponse($message, $url, null), 200);
    }


    public function changePasswordForm(): View
    {
        return view('admins.admin.change_password');
    }

    public function changePassword(Request $request): JsonResponse
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        /** @var Admin|null $admin */
        $admin = auth('admin')->user();

        if (!$admin || !Hash::check($request->current_password, $admin->password)) {
            return response()->json(['status' => false, 'warningMessage' => 'Current password is incorrect.'], 200);
        }

        // Admin model's setPasswordAttribute hashes the value
        $admin->password = $request->password;
        $admin->save();

        return response()->json(['status' => true, 'message' => 'Password changed successfully.'], 200);
    }

    public function updateAvater(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        /** @var Admin|null $admin */
        $admin = auth('admin')->user();
        if (!empty($admin->photo)) {
            $this->fileDelete($admin->photo);
        }

        $data = [
            'photo' => $this->imageUpload($request->file('photo'), 'profile/admin'),
        ];
        $dataInfo = $this->repository->update($data, $admin->id);

        $message = $admin->first_name . ' Successfully update your profile picture';
        $this->storeAdminWorkLog($dataInfo->id, 'admins', $message);

        if ($request->ajax() || $request->expectsJson()) {
            return response()->json([
                'status' => true,
                'message' => $message,
                'photo' => $dataInfo->photo,
            ], 200);
        }

        return back()->with('message', $message);
    }
}
