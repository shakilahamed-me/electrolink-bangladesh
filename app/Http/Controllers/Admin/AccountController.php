<?php

namespace App\Http\Controllers\Admin;

use App\Services\LibraryService;
use Illuminate\Routing\Controller as BaseController;
use App\Repositories\AccountRepository;
use App\Http\Requests\AccountRequest;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use App\Traits\SystemTrait;
use DB;

class AccountController extends BaseController
{
    use SystemTrait;
    protected $repository,$libraryService;
    public function __construct(AccountRepository $repository,LibraryService $libraryService)
    {
        $this->repository = $repository;
        $this->libraryService = $libraryService;
    }
    function index(): View
    {

        $tableHeaders = ['Sl/No','User Type','User Name', 'Account Holder Name','Account Number','Branch','Routing Number','Account Type', 'Status','Current Balance', 'Action'];

        $dataFields = [

            ['fieldName' => 'user_type', 'class' => 'text-center'],
            ['fieldName' => 'user_name', 'class' => 'text-center'],
            ['fieldName' => 'account_holder_name', 'class' => 'text-center'],
            ['fieldName' => 'account_number', 'class' => 'text-center'],
            ['fieldName' => 'branch', 'class' => 'text-center'],
            ['fieldName' => 'routing_number', 'class' => 'text-center'],
            ['fieldName' => 'account_type', 'class' => 'text-center'],
            ['fieldName' => 'status', 'class' => 'text-center'],
            ['fieldName' => 'current_balance', 'class' => 'text-right'],
        ];

        $query = $this->repository->list()
            ->with('customerInfo', 'adminInfo', 'sellerInfo');

        if (request()->filled('account_holder_name'))
            $query->where('account_holder_name', 'like', request()->account_holder_name . '%');

        if (request()->filled('account_number'))
            $query->where('account_number', 'like', request()->account_number . '%');

        if (request()->filled('branch'))
            $query->where('branch', 'like', request()->branch . '%');

        if (request()->filled('account_type'))
            $query->where('account_type', 'like', request()->account_type . '%');

        $datas = $query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {

            $data->current_balance=$data->opening_balance+$data->balance;

            if($data->user_type=='Admin')
                $data->user_name=$data->adminInfo?->name??'';
            elseif($data->user_type=='Seller')
                $data->user_name=$data->sellerInfo?->name??'';
            elseif($data->user_type=='Customer')
                $data->user_name=$data->customerInfo?->name??'';


            $data->hasRoute = true;
            $data->routes = [
                [
                    'route' => route('admin.account.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.account.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-warning',
                    'icon' => 'edit',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.account.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash-2',
                    'title' => null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.accounts.index', compact('datas', 'dataFields', 'tableHeaders'));
    }
    public function store(AccountRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {

            $data = $request->validated();

            $dataInfo = $this->repository->create($data);

            if ($dataInfo) {

                $message = 'Account Created Successfully';

                $this->storeAdminWorkLog($dataInfo->id, 'accounts', $message);

                $url = (auth('admin')->user()->can('Account-List')) ? route('admin.accounts.index') : null;

                DB::commit();

                return response()->json($this->successResponse($message, $url, null), 200);

            } else {
                DB::rollBack();

                $message = "Failed To Create Account.";

                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();

            $this->storeSystemError('Admin', 'AccountController', 'store', substr($err, 0, 1000));

            DB::commit();

            $message = "Server Errors Occur.Please Try Again.";

            $url = url()->previous();

            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function create()
    {
        $accountTypes=$this->libraryService->accountTypes();

        return view('admins.accounts.create',compact('accountTypes'));
    }

    public function edit(): View
    {
        $accountTypes=$this->libraryService->accountTypes();
        $dataInfo = $this->repository->find(request()->id);
        return view('admins.accounts.edit', compact('dataInfo','accountTypes'));

    }

    public function update(AccountRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            $dataInfo = $this->repository->update($data, request()->id);

            if ($dataInfo->wasChanged()) {
                $message = 'Account Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'accounts', $message);
                $url = (auth('admin')->user()->can('Account-List')) ? route('admin.accounts.index') : url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Updated Account.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'AccountController', 'update', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function destroy($id): JsonResponse
    {
        DB::beginTransaction();
        try {
            if ($this->repository->delete($id)) {
                $message = 'Account Deleted Successfully';
                $this->storeAdminWorkLog($id, 'accounts', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Account.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'AccountController', 'destroy', substr($err, 0, 1000));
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
                $message = 'Account ' . request()->status . ' Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'accounts', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To " . request()->status . " Account.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'AccountController', 'changeStatus', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}
