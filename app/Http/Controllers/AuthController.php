<?php

namespace App\Http\Controllers;


use App\Http\Requests\user\loginUserRequest;
use App\Http\Requests\user\RegisterUserRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    use Authorizable;
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }
   
    
    public function register(RegisterUserRequest $request)
    {
   
        try {
            $user = $this->authService->registerUser($request->validated());

            return $this->success(new UserResource($user), 201);

        } catch (\Exception $e) {
            return $this->error([
                'message' =>'Something went wrong.'
            ], 400);
        }
    }

    public function login(loginUserRequest $request)
    {
        try {
            $data = $this->authService->login($request->only('email', 'password'));

            return $this->success([
                'user' => new UserResource($data['user']),
                'token' => $data['token'],
            ], 200);
        } catch (\Exception $e) {
            return $this->error([
                'message' => 'cannot login'
            ], 401);
        }
    }
    
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return $this->success(['message' => 'Logged out']);
}
}
