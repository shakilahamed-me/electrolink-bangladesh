<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Exception;
use Illuminate\View\View;
use App\Traits\SystemTrait;
use Illuminate\Http\Request;
use App\Http\Requests\HomeFaqRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Repositories\HomeFaqRepository;

class HomeFaqController extends Controller
{
    use SystemTrait;
    protected $repository;

    public function __construct(HomeFaqRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index(): View
    {
        $tableHeaders = ['Sl/No', 'Question', 'Answer', 'Status', 'Action'];
        $dataFields = [
            ['fieldName' => 'question', 'class' => 'text-center'],
             // Limit answer length for display
            ['fieldName' => 'answer', 'class' => 'text-center', 'limit' => 50],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];

        $query = $this->repository->list();

        if (request()->filled('question'))
            $query->where('question', 'like', request()->question . '%');

        $datas = $query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes = [
                [
                    'route' => route('admin.homeFaq.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.homeFaq.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon' => 'edit-2',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.homeFaq.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                ],
            ];
            return $data;
        });

        return view('admins.home_faq.index', compact('datas', 'dataFields', 'tableHeaders'));
    }

    public function create()
    {
        return view('admins.home_faq.create');
    }

    public function store(HomeFaqRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $dataInfo = $this->repository->create($data);
            
            if ($dataInfo) {
                $message = 'Home FAQ Created Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'home_faqs', $message);
                $url = route('admin.homeFaq.create');
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                return response()->json($this->warningResponse("Failed To Create FAQ.", null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'HomeFaqController', 'store', substr($err, 0, 1000));
             DB::commit(); 
            return response()->json($this->errorResponse("Server Errors Occur. Please Try Again.", url()->previous(), null), 200);
        }
    }

    public function edit()
    {
        $dataInfo = $this->repository->find(request()->id);
        return view('admins.home_faq.edit', compact('dataInfo'));
    }

    public function update(HomeFaqRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $dataInfo = $this->repository->update($data, request()->id);

            if ($dataInfo) {
                $message = 'Home FAQ Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'home_faqs', $message);
                $url = route('admin.homeFaq.index');
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                return response()->json($this->warningResponse("Failed To Update FAQ.", null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'HomeFaqController', 'update', substr($err, 0, 1000));
             DB::commit();
            return response()->json($this->errorResponse("Server Error", url()->previous(), null), 200);
        }
    }

    public function destroy($id): JsonResponse
    {
        DB::beginTransaction();
        try {
            if ($this->repository->delete($id)) {
                $message = 'Home FAQ Deleted Successfully';
                $this->storeAdminWorkLog($id, 'home_faqs', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                return response()->json($this->warningResponse("Failed To Delete FAQ.", null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'HomeFaqController', 'destroy', substr($err, 0, 1000));
            DB::commit();
            return response()->json($this->errorResponse("Server Error", url()->previous(), null), 200);
        }
    }

    public function changeStatus(): JsonResponse
    {
        DB::beginTransaction();
        try {
            $dataInfo = $this->repository->changeStatus(request());
            if ($dataInfo->wasChanged()) {
                $message = 'Home FAQ Status Changed Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'home_faqs', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                return response()->json($this->warningResponse("Failed To Change Status.", null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'HomeFaqController', 'changeStatus', substr($err, 0, 1000));
            DB::commit();
            return response()->json($this->errorResponse("Server Error", url()->previous(), null), 200);
        }
    }
}
