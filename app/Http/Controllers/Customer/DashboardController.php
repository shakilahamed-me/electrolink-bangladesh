<?php

namespace App\Http\Controllers\Customer;

use App\Http\Requests\PasswordChangeRequest;
use App\Repositories\CustomerRepository;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\View\View;
use App\Traits\SystemTrait;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use PDF;


class DashboardController extends BaseController
{
    use SystemTrait;

    protected  $repository;

    public function __construct(
        CustomerRepository $repository,
    ) {
        $this->repository = $repository;
    }
    function dashboard(): View
    {
        $totalFavoriteProducts = $this->getTotalFavoriteProducts();
        return view('customers.dashboard', compact('totalOrders', 'totalFavoriteProducts'));
    }



    public function profileDetails(): View
    {
        // dd('Profile');
        $dataInfo = auth('customer')->user() ?? null;
        if (empty($dataInfo))
            abort(404);

        return view('customers.profile', compact('dataInfo'));
    }


    public function changePassword(): View
    {
        // dd('Profile');
        $dataInfo = auth('customer')->user() ?? null;
        if (empty($dataInfo))
            abort(404);

        return view('customers.changePassword', compact('dataInfo'));
    }
    public function changePasswordUpdate(PasswordChangeRequest $request)
    {
        try {
            $user = auth('customer')->user();

            if (!Hash::check($request->current_password, $user->password)) {

                return response()->json($this->warningResponse('Current Password Is Incorrect.', null, null), 200);
            }

            $user->update(['password' =>$request->password]);

            $message = $user->name . ' successfully updated your password';

            $url = url()->previous();

            return response()->json($this->successResponse($message, $url, null), 200);

        } catch (Exception $err) {

            $this->storeSystemError('Customer', 'DashboardController', 'store', substr($err->getMessage(), 0, 1000));

            $message = "Server Errors Occurred. Please Try Again.";

            $url = null;

            return response()->json($this->errorResponse($message, $url, null), $err->status??200);
        }
    }



    public function updateProfile(Request $request)
    {
        $id = auth('customer')->user()->id;

        $data = $request->validate([
            'name' => 'required|string',
            'email' => [
                'required',
                'email',
                Rule::unique('customers')->ignore($id),
            ],
            'phone' => [
                'nullable',
                'numeric',
                Rule::unique('customers')->ignore($id),
            ],
            'password' => 'nullable|string',
            'social_id' => 'nullable|string',
            'dob' => 'nullable|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'customer_id' => 'nullable',
            'mobile' => 'nullable|array',
            'address' => 'nullable|array',
            'address_type' => 'nullable|array',
            'address_id' => 'nullable|array',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->imageUpload($request->file('photo'), 'profile/admin');
        }

        DB::beginTransaction();

        try {
            $dataInfo = $this->repository->update($data, $id);


            $message = auth('customer')->user()->first_name . ' successfully updated your profile info';
            // $this->storeAdminWorkLog($dataInfo->id, 'profile update', $message);

            DB::commit();

            $url = url()->previous();
            return response()->json($this->successResponse($message, $url, null), 200);
        } catch (Exception $err) {
            DB::rollBack();

            $this->storeSystemError('Admin', 'DashboardController', 'store', substr($err, 0, 1000));

            DB::commit();

            $message = "Server Errors Occur.Please Try Again.";

            $url = url()->previous();

            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }



}
