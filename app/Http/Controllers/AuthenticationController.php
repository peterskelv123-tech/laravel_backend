<?php

namespace App\Http\Controllers;

use App\Models\LoginSession;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthenticationController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'admissionNo' => 'required',
            'password' => 'required',
        ]);

        $student = Student::where('admissionNo', $request->admissionNo)->where('password', $request->password)->where('status', '=', null)->first();

        if ($student &&  $student->password) {
            Auth::guard('student')->login($student);
            return redirect()->route('student.dashboard');
            //return redirect()->intended('/student/dashboard');
        }

        return redirect()->back()->with('error', 'Invalid credentials');
    }

    // student logout
    public function studentLogout(Request $request)
    {
        Auth::guard('student')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/student/login');
    }

    // staff login
    public function staffLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $staff = User::where('username', $request->username)->where('status', 1)->first();

        $user_ip = $request->ip();
        $user_agent = $request->header('User-Agent');
        $browser_name = $this->getBrowserName($user_agent);

        if ($staff && Hash::check($request->password, $staff->password)) {
            Auth::guard('user')->login($staff);
            $me = Auth::guard('user')->user();

            // Log successful login
            LoginSession::create([
                'user_id'      => $me->id,
                'ip_address'   => $user_ip,
                'user_agent'   => $user_agent,
                'browser_name' => $browser_name,
                'status'       => 'success',
            ]);
            return redirect()->route('welcome');
        } else {
            // Log failed login (user_id may be null if user not found)
            LoginSession::create([
                'user_id'      => $staff ? $staff->id : null,
                'ip_address'   => $user_ip,
                'user_agent'   => $user_agent,
                'browser_name' => $browser_name,
                'status'       => 'fail',
            ]);
            return redirect()->back()->with('error', 'Invalid credentials');
        }
    }


    private function getBrowserName($user_agent)
    {
        if (strpos($user_agent, 'Edge') !== false || strpos($user_agent, 'Edg') !== false) {
            return 'Edge';
        } elseif (strpos($user_agent, 'OPR') !== false || strpos($user_agent, 'Opera') !== false) {
            return 'Opera';
        } elseif (strpos($user_agent, 'Firefox') !== false) {
            return 'Firefox';
        } elseif (strpos($user_agent, 'Chrome') !== false) {
            return 'Chrome';
        } elseif (strpos($user_agent, 'Safari') !== false) {
            return 'Safari';
        } elseif (strpos($user_agent, 'MSIE') !== false || strpos($user_agent, 'Trident') !== false) {
            return 'Internet Explorer';
        }

        return 'Unknown';
    }

    // staff logout

    public function staffLogout(Request $request)
    {
        Auth::guard('user')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('staff.login');
    }
}
