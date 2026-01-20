<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\LoginSession;

class MyAuthenticationController extends Controller
{
    public function staffLogin(Request $request){
 try {
     $request->validate([
            // Validate input
            'username' => 'required',
            'password' => 'required',
        ]);

        // Find staff
        $staff = User::where('username', $request->username)
                     ->where('status', 1)
                     ->first();

        $user_ip = $request->ip();
        $user_agent = $request->header('User-Agent');
        $browser_name = $this->getBrowserName($user_agent);

        // Check credentials
        if ($staff && Hash::check($request->password, $staff->password)) {
            
            // ✅ Generate Sanctum token
            $token = $staff->createToken('staff-token')->plainTextToken;

            // Log successful login
            // LoginSession::create([
            //     'user_id'      => $staff->id,
            //     'ip_address'   => $user_ip,
            //     'user_agent'   => $user_agent,
            //     'browser_name' => $browser_name,
            //     'status'       => 'success',
            // ]);

            // ✅ Return JSON response with token
            return response()->json([
                'message' => 'Login successful',
                'user'    => $staff,
                'token'   => $token
            ], 200); // HTTP 200 OK
        }

        // Log failed login
        // LoginSession::create([
        //     'user_id'      => $staff ? $staff->id : null,
        //     'ip_address'   => $user_ip,
        //     'user_agent'   => $user_agent,
        //     'browser_name' => $browser_name,
        //     'status'       => 'fail',
        // ]);

        // Invalid credentials
        return response()->json([
            'message' => 'Invalid username or password',
        ], 401); // HTTP 401 Unauthorized

    } catch (\Exception $e) {
        // Catch unexpected errors
        return response()->json([
            'message' => 'An error occurred during login',
            'error'   => $e->getMessage()
        ], 500); // HTTP 500 Internal Server Error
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
}
