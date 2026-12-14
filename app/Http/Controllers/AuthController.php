<?php

namespace App\Http\Controllers;

use App\Models\Society;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('username', $credentials['username'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'message' => 'Username atau password salah.',
            ], 401);
        }

        $token = $user->createToken('api-token')->plainTextToken;
        $validator = $user->validators()->first();

        return response()->json([
            'access_token' => $token,
            'role' => $validator?->role,
            'nama' => $validator?->name,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()->currentAccessToken();

        if (! $token instanceof PersonalAccessToken) {
            return response()->json([
                'message' => 'Invalid token',
            ], 401);
        }

        $token->delete();

        return response()->json([
            'message' => 'Logout success',
        ]);
    }

    public function loginuser(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'id_card_number' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::guard('society')->attempt($credentials)) {
            return response()->json([
                'message' => 'ID Card Number atau password salah.',
            ], 401);
        }

        $request->session()->regenerate();

        return response()->json([
            'redirect' => route('dashboard.society'),
        ]);
    }
}


// public function loginuser(Request $request): JsonResponse
//     {
//         $credentials = $request->validate([
//             'id_card_number' => ['required', 'string'],
//             'password' => ['required', 'string'],
//         ]);

//         $user = Society::where('id_card_number', $credentials['id_card_number'])->first();

//         if (! $user || ! Hash::check($credentials['password'], $user->password)) {
//             return response()->json([
//                 'message' => 'ID Card Number or Password incorrect',
//             ], 401);
//         }

//         $token = $user->createToken('api-token')->plainTextToken;
//         $regional = $user->regional;

//         return response()->json([
//             'name' => $user->name,
//             'born_date' =>$user->born_date,
//             'gender' =>$user->gender,
//             'address'=>$user->address,
//             'token'=> $token,
//             'regional' => $regional ? [
//                 'id' => $regional->id,
//                 'province' => $regional->province,
//                 'district' => $regional->district,
//             ] : null,
//         ]);
//     }


// public function loginuser(Request $request): JsonResponse
//     {
//         $credentials = $request->validate([
//             'id_card_number' => ['required', 'string'],
//             'password' => ['required', 'string'],
//         ]);

//         if (! Auth::guard('society')->attempt($credentials)) {
//             return response()->json([
//                 'message' => 'ID Card Number atau password salah.',
//             ], 401);
//         }

//         $request->session()->regenerate();

//         return response()->json(['success' => true]);
//     }