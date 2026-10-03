<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PasswordResetController extends BaseController
{
    private const EXPIRE_MINUTES = 60;

    public function forgotForm()
    {
        return view('admins.forgot_password');
    }

    public function sendLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $admin = Admin::where('email', $request->email)->where('status', 'Active')->first();

        if ($admin) {
            try {
                $token = Str::random(64);

                DB::table('password_resets')->where('email', $admin->email)->delete();
                DB::table('password_resets')->insert([
                    'email' => $admin->email,
                    'token' => Hash::make($token),
                    'created_at' => now(),
                ]);

                $link = route('admin.password.reset.form', ['token' => $token, 'email' => $admin->email]);

                Mail::raw(
                    "Hello,\n\nUse the link below to reset your admin password. It expires in "
                    . self::EXPIRE_MINUTES . " minutes.\n\n{$link}\n\nIf you did not request this, ignore this email.",
                    function ($message) use ($admin) {
                        $message->to($admin->email)->subject('Reset your admin password');
                    }
                );
            } catch (\Throwable $e) {
                Log::error('Admin password reset mail failed: ' . $e->getMessage());
            }
        }

        // Same response either way so emails cannot be probed
        return back()->with('status', 'If that email belongs to an admin account, a password reset link has been sent.');
    }

    public function resetForm(Request $request, $token)
    {
        return view('admins.reset_password', ['token' => $token, 'email' => $request->email]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $record = DB::table('password_resets')->where('email', $request->email)->first();

        $valid = $record
            && Hash::check($request->token, $record->token)
            && now()->subMinutes(self::EXPIRE_MINUTES)->lessThanOrEqualTo(\Carbon\Carbon::parse($record->created_at));

        $admin = $valid ? Admin::where('email', $request->email)->first() : null;

        if (!$admin) {
            return back()->withErrors(['email' => 'This reset link is invalid or has expired.']);
        }

        // Admin model's setPasswordAttribute hashes the value
        $admin->password = $request->password;
        $admin->save();

        DB::table('password_resets')->where('email', $request->email)->delete();

        return redirect()->route('admin.login')->with('status', 'Password reset successfully. Please sign in.');
    }
}
