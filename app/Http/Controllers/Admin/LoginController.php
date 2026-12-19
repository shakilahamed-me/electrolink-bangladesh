<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\RedirectResponse;
use App\Repositories\AdminRepository;
use App\Http\Requests\AdminRequest;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class LoginController extends BaseController
{
    protected $repository;

    public function __construct(AdminRepository $repository)
    {
        $this->repository = $repository;
    }
    function loginPage(): View
    {
        return view('admins.login');
    }

    function loginAction()
    {

        $userInfo = $this->repository->adminExists(request()->userName);

        if (!empty($userInfo)) {

            if ($userInfo->status != "Active") {
                session()->flash('errorMessage', "Your Account Temporary Blocked.Please Contact To Administrator.");
                return response()->json([
                    'status' => false,
                    'errorMessage' => 'Your Account Temporary Blocked.Please Contact To Administrator.'
                ]);
            }
            if (Hash::check(request()->password, $userInfo->password)) {

                Auth::guard('admin')->login($userInfo);
                request()->session()->regenerate();

                session()->flash('message', "Logged In Successfully");

                return response()->json([
                    'status' => true,
                    'message' => 'Logged In Successfully',
                    'redirectUrl' => route('admin.dashboard')
                ]);

            } else {

                session()->flash('warningMessage', "Wrong Password.Please Enter Valid Password.");

                return response()->json([
                    'status' => false,
                    'warningMessage' => 'Wrong Password.Please Enter Valid Password.'
                ]);
            }
        } else {

            session()->flash('warningMessage', "Invalid Username.Please Enter Valid Username.");

            return response()->json([
                'status' => false,
                'warningMessage' => 'Invalid Username.Please Enter Valid Username.'
            ]);
        }
    }

    function logout() : RedirectResponse  {

        auth('admin')->logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('admin.login')->with('message', 'Successfully Logged Out.');
    }
}
