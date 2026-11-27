<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Traits\ApiResponseTrait;

class AuthController extends Controller
{
    use ApiResponseTrait;
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed']
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password'])
        ]);
        $token = $user->createToken('api-token')->plainTextToken;
        $user['token'] = $token;
        $user['token_type'] = 'Bearer';
       return $this->successResponse(['user'=>$user], 'Registerd Success', 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required','email'],
            'password' => ['required','string']
        ]);
        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            $this->errorResponse('Invaled Email or Password',401);
        }
        $token = $user->createToken('api-token')->plainTextToken;
        $user['token'] = $token;
        $user['token_type'] = 'Bearer';
        return $this->successResponse(['user'=>$user], 'Login  Success', 200);
    }

    public function userProfile(){
        $user = auth('sanctum')->user();
        if($user){
           return $this->successResponse(['user'=>$user], 'success', 200); 
        }else{
           return $this->errorResponse('User not found',404);  
        }
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return $this->successResponse(null, 'Logout  Success', 200);
    }
}
