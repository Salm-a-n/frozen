<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\GameSession;
use App\Models\Member;
use carbon\carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;

class AutheticateController extends Controller
{
   public function view(Request $request)
    {
        return view("auth.register");
    }
    
    public function signin(Request $request)
    {
        return view("auth.login");
    }
    
    public function register(Request $request)
    {
        $data = $request->except('_token', 'number', 'login_id');
        $data['password'] = bcrypt($data['password']);
        $data['usertype'] = 1;
        $data['uuid']=Str::uuid();
        $login = DB::table('users')->insertGetId($data);
        DB::table('register')->insert([
            'name' => $request->name,
            'number' => $request->number,
            'login_id' => $login,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return redirect('/')->with('success', '');
    }
    
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        $user = DB::table('users')->where('email', $credentials['email'])->first();
        if ($user && Hash::check($credentials['password'], $user->password)) {
            session([
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'usertype' => $user->usertype,
                    'uuid' => $user->uuid,
                ]
            ]);
            Auth::loginUsingId($user->id);
            if ($user->usertype == 1) {
                return redirect('/admin-dashboard')->with('success', 'Login Successful'); 
            }
            else {
                return redirect('/')->with('error', 'Unauthorized Access');
            }
        } else {
            return back()->with('error', 'Invalid credentials');
        }
    }

   public function logout()
{
    Auth::logout();              
    request()->session()->invalidate();   
    request()->session()->regenerateToken(); 
    return redirect('/')->with('success', 'Logged out successfully');
}

public function register_member(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email_or_phone' => 'required|string|max:255',
            'password' => 'required|min:6|confirmed',
        ]);

        $existingUser = User::where('email', $request->email_or_phone)
                            ->orWhere('phone', $request->email_or_phone)
                            ->first();

        if ($existingUser) {
            return response()->json([
                'success' => false,
                'message' => 'Email or phone already registered.',
            ], 409);
        }

       
       $user = User::create([
    'name' => $request->full_name, 
    'email' => filter_var($request->email_or_phone, FILTER_VALIDATE_EMAIL)
        ? $request->email_or_phone
        : null,
    'phone' => !filter_var($request->email_or_phone, FILTER_VALIDATE_EMAIL)
        ? $request->email_or_phone
        : null,
    'password' => Hash::make($request->password),
    'usertype' => 2,
]);


        // Create related member record
        Member::create([
            'login_id' => $user->id,
            'name' => $request->full_name,
            'balance' => 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully.',
        ]);
    }
    
public function loginMember(Request $request)
{
    $credentials = $request->validate([
        'email_or_phone' => 'required|string',
        'password' => 'required|string',
    ]);

    $member = User::where('email', $credentials['email_or_phone'])
                    ->orWhere('phone', $credentials['email_or_phone'])
                    ->first();

    if (!$member || !Hash::check($credentials['password'], $member->password)) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid email/phone or password'
        ], 401);
    }

    $tokens = Str::random(40); 

    return response()->json([
        'success' => true,
        'tokens-login' => $tokens,
        'tokens_login' => $tokens,
        'user' => [
        'id' => $member->id,
        'name' => $member->name,
        'email' => $member->email
    ],
        'message' => 'Login successful'
    ]);
}

//save game level
public function saveProgress(Request $request)
{
    $userId = $request->user_id;
    $expireTime = now()->addHours(24);
    DB::table('users')->where('id', $userId)->update([
        'game_level' => $request->game_level,
        'reward_name' => $request->reward_name,
        'reward_claimed_at' => now(),
        'expired' => $expireTime,
        'progress' => $request->progress
    ]);

    return response()->json([
        'message' => 'Progress saved successfully'
    ]);
}

public function getProgress($id)
{
    
    $user = DB::table('users')->where('id', $id)->orderBy('id', 'desc')->first();

    if (!$user) {
        return response()->json(['error' => 'User not found'], 404);
    }


if ($user->reward_claimed_at) {

     $claimedAt = Carbon::parse($user->reward_claimed_at);
    $now = Carbon::now();
    $within24Hr = $claimedAt->diffInMinutes(now()) <= 1440;
if (!$within24Hr) {
    // more than 24 hr → restart
    $action = 'RESTART';
} elseif ($user->progress === 'fail' || $user->claim_status == 'true') {
    // within 24 hr but failed OR claimed
    $action = 'NOT_ALLOW';
} elseif ($user->progress === 'win' && $user->claim_status == 'false') {
    // only allowed case
    $action = 'CONTINUE';
} else {
    $action = 'RESTART';
}


 //print_r($expired); 
    return response()->json([
        'name' => $user->name,
        'game_level' => $user->game_level,
       // 'reward_name' => $user->reward_name,
        'reward_claimed_at' => $user->reward_claimed_at,
        //'expired' => $expired,
        'claim'=>$user->claim_status,
        'progress' =>$user->progress,
           'action' => $action
    ]);
}
}

public function claimWinReward(Request $request)
{
    $userId = $request->user_id;
    $expireTime = now()->addHours(24);

    DB::transaction(function () use ($userId, $request, $expireTime) {

        // 1️⃣ Get required data from users table
        $user = DB::table('users')
            ->select('id', 'game_level', 'reward_name')
            ->where('id', $userId)
            ->first();

        if (!$user) {
            abort(404, 'User not found');
        }

        // 2️⃣ Update users table
        DB::table('users')
            ->where('id', $userId)
            ->update([
                'claim_status' => $request->status,
                'reward_claimed_at' => now(),
            ]);

        // 3️⃣ Insert into user_game_reward table using users data
        DB::table('user_game_rewards')->insert([
            'user_id'     => $user->id,
            'game_level'  => $user->game_level,
            'reward_name' => $user->reward_name,
            'reward_claimed_at'  => now(),
            'expired'  => $expireTime
        ]);
    });

    return response()->json([
        'userID'       => $userId,
        'claim_status' => $request->status,
        'message'      => 'Reward claimed and saved successfully'
    ]);
}

public function gameStatus($userId)
{
    $user = DB::table('users')->where('id', $userId)->first();

    if (!$user) {
        return response()->json([
            'start_level' => 1,
            'expired' => true,
            'message' => 'User not found'
        ]);
    }

    // If no reward ever claimed → start fresh
    if (!$user->expired) {
        return response()->json([
            'start_level' => 1,
            'expired' => true,
            'message' => 'No previous game data'
        ]);
    }

    // Check expiry
    if (now()->greaterThan($user->expired)) {
        return response()->json([
            'start_level' => 1,
            'expired' => true,
            'message' => 'Reward expired → restarting'
        ]);
    }

    // Reward still valid → continue
    return response()->json([
        'start_level' => $user->game_level ?? 1,
        'expired' => false,
        'reward' => $user->reward_name,
        'expires_at' => $user->expired
    ]);
}

public function GameSession(Request $request)
    {
    $uuid = $request->uuid;
    $expireTime = now()->addHours(24);
      $user = GameSession::create([
    'uuid' => $request->uuid,
    'game_level' => $request->game_level,  
    'reward_name' => $request->reward_name, 
    //'reward_claimed_at' => $request->reward_claimed_at,
    'reward_claimed_at' => now(),
    'expired' =>  $expireTime,
   // 'session_id' => $request->session_id
]);


        return response()->json([
            'success' => true,
            'message' => 'User registered successfully.',
        ]);
   
}

    // ==================== ADMIN PASSWORD FUNCTIONS ====================

    /**
     * Show forgot password form
     */
    public function showForgotForm()
    {
        return view('auth.password');
    }

    /**
     * Send password reset link to admin email
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ], [
            'email.exists' => 'No account found with this email address.'
        ]);

        // Check if user is admin (usertype = 1)
        $user = DB::table('users')->where('email', $request->email)->where('usertype', 1)->first();
        
        if (!$user) {
            return back()->withErrors(['email' => 'This email is not associated with an admin account.']);
        }

        // Generate token
        $token = Str::random(60);
        
        // Save token to password_resets table
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            ['token' => $token, 'created_at' => now()]
        );

        // Send email
        try {
            Mail::send('emails.password-reset', [
                'token' => $token,
                'email' => $request->email
            ], function ($message) use ($request) {
                $message->to($request->email)
                        ->subject('Admin Password Reset Request');
            });

            return back()->with('status', 'Password reset link sent to your email!');
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Failed to send email. Please try again.']);
        }
    }

    /**
     * Show reset password form
     */
    public function showResetForm($token)
    {
        return view('auth.password', ['token' => $token]);
    }

    /**
     * Reset password
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
            'token' => 'required'
        ]);

        // Verify token
        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$resetRecord) {
            return back()->withErrors(['email' => 'Invalid or expired reset link.']);
        }

        // Check if token is not expired (1 hour)
        if (now()->diffInMinutes($resetRecord->created_at) > 60) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors(['email' => 'Reset link has expired. Please request a new one.']);
        }

        // Update password
        DB::table('users')->where('email', $request->email)->update([
            'password' => Hash::make($request->password)
        ]);

        // Delete token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();
  return redirect('/')->with('status', 'Password reset successfully! Please login with your new password.');
}
    

    /**
     * Show change password form for logged-in admin
     */
    public function showChangePasswordForm()
    {
        return view('auth.password');
    }

    /**
     * Change password for logged-in admin
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed'
        ]);

        $admin = Auth::user();

        // Verify admin role (usertype = 1)
        if ($admin->usertype != 1) {
            return back()->withErrors(['error' => 'Unauthorized access.']);
        }

        // Check current password
        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        // Update password
        DB::table('users')->where('id', $admin->id)->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Password changed successfully!');
    }
}