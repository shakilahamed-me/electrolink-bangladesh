<?php

namespace App\Http\Controllers\Website;

use Illuminate\View\View;
use App\Traits\SystemTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Repositories\ServiceRequestRepository;

class ServiceRequestController extends Controller
{
    use SystemTrait;
    protected $repository;
    /**
     * ServiceRequestController constructor.
     *
     * @param  \App\Repositories\ServiceRequestRepository  $repository
     */
    // Constructor to inject the repository
    // and initialize the repository property

    public function __construct(ServiceRequestRepository  $repository)
    {
        $this->repository = $repository;
    }

    public function serviceRequest()
    {
        $tableHeaders = ['Sl/No', 'Full Name', 'Phone', 'Email', 'Company', 'Address', 'Status', 'Action'];

        $dataFields = [
            ['fieldName' => 'full_name', 'class' => 'text-center'],
            ['fieldName' => 'phone', 'class' => 'text-center'],
            ['fieldName' => 'email', 'class' => 'text-center'],
            ['fieldName' => 'company', 'class' => 'text-center'],
            ['fieldName' => 'address', 'class' => 'text-center'],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];

        $query=$this->repository->list();


        if(request()->filled('full_name'))
            $query->whereLike('full_name',request()->full_name.'%');

        $datas=$query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes=[
                [
                    'route'=>route('admin.serviceRequest.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Active' : 'Inactive']),
                    'class'=>getStatusChangeBtn($data->status).' btn- status_change',
                    'icon'=>getStatusChangeIcon($data->status),
                    'text'=>null,
                    'title'=>'Status Change',
                ],
                [
                    'route'=>route('admin.serviceRequest.delete', ['id' => $data->id]),
                    'class'=>'btn-danger text-center text-light delete',
                    'icon'=>'trash-2',
                    'title'=>null,
                ],
            ];
            return $data;
        });

        $datas=regeneratePagination($formatedDatas,$datas->total(),$datas->perPage(),$datas->currentPage());

        return view('admins.services.index', compact('datas','dataFields','tableHeaders'));
    }



    public function requestForServices(): View
    {
        try {

            return view('website.pages.request_service');
        } catch (Exception $err) {
            $this->storeSystemError('Website', 'ServiceRequestController', $err->getMessage());
            abort(404);
        }
    }
    /**
     * Store a new service request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'company' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'problem_details' => 'required|string|max:1000',
            'problem_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        $data['status'] = 'Inactive'; // Default status
        if ($request->hasFile('problem_image')) {
            $data['problem_image'] = $request->file('problem_image')->store('service-requests');
        }

        $serviceRequest = app('App\Repositories\ServiceRequestRepository')->create($data);

        return redirect()->back()->with('success', 'Service request submitted successfully.');
    }
    /**
     * Show the form for editing the specified service request.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

     public function changeStatus()
     {
         DB::beginTransaction();
         try {
             $dataInfo = $this->repository->changeStatus(request());

             $status = ucfirst(strtolower(request()->status)); // Formatting status text

             if ($dataInfo->wasChanged()) {
                 $message = "Service Request status changed to {$status} successfully.";
                 $this->storeAdminWorkLog($dataInfo->id, 'Services Request', $message);
                 $url = url()->previous();
                 DB::commit();
                 return response()->json($this->successResponse($message, $url, null), 200);
             } else {
                 DB::rollBack();
                 $message = "Failed to change status to {$status} for the Service Request.";
                 return response()->json($this->warningResponse($message, null, null), 200);
             }
         } catch (Exception $err) {
             DB::rollBack();
             $this->storeSystemError('Admin', 'ServiceRequestController', 'changeStatus', substr($err->getMessage(), 0, 1000));
             $message = "Server error occurred. Please try again.";
             return response()->json($this->errorResponse($message, null, null), 200);
         }
     }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            if ($this->repository->delete($id)) {
                $message = 'Services Request Deleted & Deactivated Successfully';
                $this->storeAdminWorkLog($id, 'Products', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Services Request.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ServiceRequestController', 'destroy', substr($err->getMessage(), 0, 1000));
            $message = "Server Errors Occur. Please Try Again.";
            return response()->json($this->errorResponse($message, null, null), 200);
        }
    }

}
