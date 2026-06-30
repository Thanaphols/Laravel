<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Validation\ValidationException;
class Authcontroller extends Controller
{   
    function loginUser (Request $request){
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);
        $user = User::where('email',$request->email)->first();
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'อีเมลหรือรหัสผ่านไม่ถูกต้อง'
            ], 401); 
        }
        
        // $token = $user->createToken('auth_token')->plainTextToken;
        $accessToken = $user->createToken('access_token', ['access'], now()->addMinutes(3))->plainTextToken;
        $refreshToken = $user->createToken('refresh_token', ['refresh'], now()->addDays(7))->plainTextToken;
        return response()->json([
            'status' => 'success',
            'message' => 'เข้าสู่ระบบสำเร็จ',
            'access_token' => $accessToken,
            'refresh_token'=> $refreshToken,
            'token_type' => 'Bearer',
            'user' => $user
        ], 200);
    }
    
    function logoutUser (Request $request){
        $user = $request->user(); 
        if (!$user) {
            return response()->json(['message' => 'ไม่พบข้อมูลผู้ใช้งานหรือเซสชันหมดอายุ'], 401);
        }
        $user->tokens()->delete();
            return response()->json([
                'status' => 'success',
                'message' => 'ออกจากระบบสำเร็จเรียบร้อยแล้ว'
            ], 200);
    }

    function refreshToken (Request $request){
        $request->validate(['refresh_token' => 'required|string']);

        $token = PersonalAccessToken::findToken($request->refresh_token);

    if (!$token || !$token->can('refresh') || ($token->expires_at && $token->expires_at->isPast())) {
            return response()->json(['message' => 'Invalid or expired refresh token'], 401);
        }

        $user = $token->tokenable;
        $token->delete(); 

        $accessToken = $user->createToken('access_token', ['access'], now()->addMinutes(3))->plainTextToken;
        $newRefreshToken = $user->createToken('refresh_token', ['refresh'], now()->addDays(7))->plainTextToken;

        return response()->json([
            'access_token' => $accessToken,
            'refresh_token' => $newRefreshToken,
        ]);
    }

}
