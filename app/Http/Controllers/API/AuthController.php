<?php


namespace App\Http\Controllers\API;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller
{
    //

    public function register(Request $request)
    {
        $request->validate([
                'name' =>'required',
                'email' =>'required|email|unique:users',
                'password' =>'required|min:6']);

        $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password)
            ]);
        $token = $user->createToken('API Token')->plainTextToken;
        return response()->json([
                'token' => $token,
                'user' => $user
            ]);
    }
        public function login(Request $request)
        {
                if (!Auth::attempt($request->only('email', 'password'))) {
                    return response()->json([
                        'message' => 'Invalid credentials'
                    ], 401);
                }

                $user = Auth::user();

                $token = $user->createToken('API Token')->plainTextToken;

                return response()->json([
                    'token' => $token,
                    'user' => $user
                ]);
       }

        public function logout(Request $request)
        {
                $request->user()->tokens()->delete();

                return response()->json([
                    'message' => 'Logged out successfully'
                ]);
        }
}
