<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\ContactUsRequest;
use App\Repositories\ContactUsRepository;
use Illuminate\Routing\Controller as BaseController;

class ContactUsController extends BaseController
{
    protected $repository;

    public function __construct(ContactUsRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index(): View
    {
        $tableHeaders = [
            'Sl/No',
            'Contact Name',
            'Inquiry Category',
            'Telephone',
            'Business Email',
            'Country',
            'Company',
            'Department',
            'Address',
            'Inquiry Message',
            'Status',
            'Action'
        ];

        $dataFields = [
            ['fieldName' => 'contact_name', 'class' => 'text-center'],
            ['fieldName' => 'contact_telephone', 'class' => 'text-center'],
            ['fieldName' => 'contact_email', 'class' => 'text-center'],
            ['fieldName' => 'contact_subject', 'class' => 'text-center'],
            ['fieldName' => 'inquiry_message', 'class' => 'text-center'],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];

        $query = $this->repository->list();

        if (request()->filled('contact_name')) {
            $query->where('contact_name', 'like', request()->contact_name . '%');
        }

        if (request()->filled('contact_email')) {
            $query->where('contact_email', 'like', request()->contact_email . '%');
        }

        if (request()->filled('contact_telephone')) {
            $query->where('contact_telephone', 'like', request()->contact_telephone . '%');
        }

        $datas = $query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes = [
                [
                    'route' => route('admin.contactUs.status.change', [
                        'id' => $data->id,
                        'status' => ($data->status == 'Active') ? 'Inactive' : 'Active'
                    ]),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.contactUs.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.contactUs.index', compact('datas', 'dataFields', 'tableHeaders'));
    }



    public function store(ContactUsRequest $request)
    {
        $data = $request->validated();
        $dataInfo = $this->repository->create($data);
        // Redirect or return response
    }

    public function update(ContactUsRequest $request, $id)
    {
        $data = $request->validated();
        $dataInfo = $this->repository->update($data, $id);
        // Redirect or return response
    }

    public function destroy($id): JsonResponse
    {
        DB::beginTransaction();
        try {
            if ($this->repository->delete($id)) {
                $message = 'ContactUs Deleted Successfully';
                $this->storeAdminWorkLog($id, 'ContactUs', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete ContactUs.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ContactUsController', 'destroy', substr($err, 0, 1000));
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
                $message = 'ContactUs ' . request()->status . ' Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'ContactUs', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To " . request()->status . " ContactUs.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ContactUsController', 'changeStatus', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}
