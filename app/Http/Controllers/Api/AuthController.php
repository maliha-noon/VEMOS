<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'recovery_email' => 'nullable|string|email|max:255',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'plain_password' => $request->password,
            'phone' => $request->phone,
            'recovery_email' => $request->recovery_email,
            'role' => $request->email === 'parvinmaliha26@gmail.com' ? 'admin' : 'user',
        ]);

        return response()->json([
            'message' => 'User registered successfully!',
            'user' => $user
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Invalid login details'
            ], 401);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $user->update(['plain_password' => $request->password]);
        // Hard‑code admin role for the specific email
        if ($user->email === 'parvinmaliha26@gmail.com') {
            $user->role = 'admin';
        }

        return response()->json([
            'message' => 'Login successful!',
            'user' => $user
        ]);
    }

    // ── Update Profile (Email & Password) ──
    public function updateProfile(Request $request)
    {
        $request->validate([
            'current_email' => 'required|email',
            'new_email' => 'nullable|email',
            'new_password' => 'nullable|string|min:8',
            'current_password' => 'required|string',
        ]);

        $user = User::where('email', $request->current_email)->first();

        if (!$user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'Current password is incorrect.'], 401);
        }

        if ($request->new_email && $request->new_email !== $user->email) {
            $exists = User::where('email', $request->new_email)->where('id', '!=', $user->id)->exists();
            if ($exists) {
                return response()->json(['message' => 'That email is already in use.'], 422);
            }
            $user->email = $request->new_email;
        }

        if ($request->new_password) {
            $user->password = Hash::make($request->new_password);
            $user->plain_password = $request->new_password;
        }

        $user->save();

        return response()->json([
            'message' => 'Profile updated successfully!',
            'user' => $user
        ]);
    }

    // ── Forgot Password – Send OTP ──
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'No account found with that email.'], 404);
        }

        // Generate a 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $user->otp_code = $otp;
        $user->otp_expires_at = Carbon::now()->addMinutes(10);
        $user->save();

        // In production you'd send via SMS/Email. For demo we return it in response.
        return response()->json([
            'message' => 'OTP has been generated. Check your phone or recovery email.',
            'otp_preview' => $otp, // For demo/testing purposes
            'recovery_email' => $user->recovery_email,
            'phone' => $user->phone,
        ]);
    }

    // ── Verify OTP & Reset Password ──
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string|size:6',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        if ($user->otp_code !== $request->otp) {
            return response()->json(['message' => 'Invalid OTP code.'], 422);
        }

        if ($user->otp_expires_at && Carbon::now()->isAfter($user->otp_expires_at)) {
            return response()->json(['message' => 'OTP has expired. Please request a new one.'], 422);
        }

        $user->password = Hash::make($request->new_password);
        $user->plain_password = $request->new_password;
        $user->otp_code = null;
        $user->otp_expires_at = null;
        $user->save();

        return response()->json(['message' => 'Password has been reset successfully! You can now log in.']);
    }

    // ── Get User Profile ──
    public function getProfile(Request $request)
    {
        $email = $request->query('email');
        $user = User::where('email', $email)->first();

        if (!$user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        return response()->json([
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'recovery_email' => $user->recovery_email,
            'plain_password' => $user->plain_password,
            'role' => $user->role,
            'created_at' => $user->created_at,
        ]);
    }
}
