<?php

namespace App\Http\Controllers\Customer;

use Exception;
use Carbon\Carbon;
use App\Models\Customer;
use Illuminate\View\View;
use App\Traits\SystemTrait;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redis;
use App\Repositories\CustomerRepository;
use App\Http\Requests\CustomerRegistrationRequest;
use Illuminate\Routing\Controller as BaseController;

class LoginController extends BaseController
{
    use SystemTrait;

    protected $repository;
    public function __construct(CustomerRepository $repository)
    {
        $this->repository = $repository;
    }
    function loginPage(): View
    {
        return view('customers.login');
    }
    function loginAction()
    {

        $userInfo = $this->repository->customerExists(request()->userName);

        if (!empty($userInfo)) {

            if ($userInfo->status != "Active") {
                session()->flash('errorMessage', "Your Account Temporary Blocked.Please Contact To Administrator.");
                return response()->json([
                    'status' => false,
                    'errorMessage' => 'Your Account Temporary Blocked.Please Contact To Administrator.'
                ]);
            }
            if (Hash::check(request()->password, $userInfo->password)) {

                Auth::guard('customer')->login($userInfo);


                session()->flash('message', "Logged In Successfully");

                return response()->json([
                    'status' => true,
                    'message' => 'Logged In Successfully',
                    'redirectUrl' => route('customer.dashboard')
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

    function logout(): RedirectResponse
    {

        auth('customer')->logout();

        session()->flush('message', "Successfully Logged Out.");

        return redirect()->route('home');
    }

    function registerPage(): View
    {
        return view('customers.registration');
    }

    function registered(CustomerRegistrationRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            $dataInfo = $this->repository->create($data);

            if ($dataInfo) {
                DB::commit();
                // dd($dataInfo);
                // $this->loginAfterRegister($dataInfo);
                $url = route('support.myhioki.login');
                $message = "Registration Successfully Done.";

                return response()->json($this->successResponse($message, $url, null), 200);
            } else {

                DB::rollBack();

                $url = null;

                $message = "Failed To Registration.";

                return response()->json($this->successResponse($message, $url, null), 200);
            }
        } catch (Exception $err) {

            DB::rollBack();

            $this->storeSystemError('Customer', 'LoginController', 'registered', substr($err, 0, 1000));

            DB::commit();

            $message = "Server Errors Occur.Please Try Again.";

            $url = url()->previous();

            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }


    public function forgetForm(): View
    {
        return view('customers.forget_form');
    }

    public function otpForm(): View
    {
        return view('customers.forget_otp_form');
    }

    public function showResetPasswordForm($token): View
    {
        return view('customers.passwordResetForm', ['token' => $token]);
    }
    public function submitResetPasswordForm(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:customers',
            'password' => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required'
        ]);

        $updatePassword = DB::table('password_resets')
            ->where([
                'email' => $request->email,
                'token' => $request->token
            ])
            ->first();

        if (!$updatePassword) {
            return back()->withInput()->with('error', 'Invalid token!');
        }

        $user = Customer::where('email', $request->email)
            ->update(['password' => Hash::make($request->password)]);

        DB::table('password_resets')->where(['email' => $request->email])->delete();

        return redirect('/customer/login')->with('message', 'Your password has been changed!');
    }

    public function forget(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:customers',
        ]);

        $token = Str::random(64);
        DB::table('password_resets')->where(['email' => $request->email])->delete();
        $otp = random_int(100000, 999999);
        DB::table('password_resets')->insert([
            'email' => $request->email,
            'otp' => $otp,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);

        $data = ['token' => $token, 'otp' => $otp];

        $MailData = [
            'subject' => 'Reset Password',
            'view'    => 'customers.forgetPassword',
            'mail'    => $request->email,
            'data'    => $data
        ];

        if ($this->mailSend($MailData))
            return redirect()->route("customer.forget.otpForm")->with('message', 'Check your mail');
        else
            return back()->with('warningMessage', 'Failed To Send Verification Code.Please Try Again.');
    }



    public function checkoutLogin()
    {
        return view('customers.checkout_signin');
    }
    public function checkoutLoggedin()
    {

        $userInfo = $this->repository->customerExists(request()->userName);

        if (!empty($userInfo)) {

            if ($userInfo->status != "Active") {

                session()->flash('errorMessage', "Your Account Temporary Blocked.Please Contact To Administrator.");

                return response()->json([
                    'status' => false,
                    'errorMessage' => 'Your Account Temporary Blocked.Please Contact To Administrator.'
                ]);
            }

            if (Hash::check(request()->password, $userInfo->password)) {



                Auth::guard('customer')->login($userInfo);

                session()->flash('message', "Logged In Successfully");

                return response()->json([
                    'status' => true,
                    'message' => 'Logged In Successfully',
                    'redirectUrl' => route('customer.dashboard'),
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

    public function submitResetPasswordOtp(Request $request)
    {
        $validatedData = $request->validate([
            'otp' => 'required|numeric|exists:password_resets',
        ]);

        $updatePassword = DB::table('password_resets')->where('otp', $request->otp)->first();

        return view('customers.passwordResetForm', ['token' => $updatePassword->token]);
    }
}
