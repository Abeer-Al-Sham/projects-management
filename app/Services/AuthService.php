<?php

namespace App\Services;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function registerUser(array $data)
    {
    DB::beginTransaction();

    try {
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        if (User::count() === 1) {
            $user->assignRole('admin');
        } else {
            $user->assignRole('member');
        }

        DB::commit();

        return $user;

    } catch (\Throwable $e) {
         DB::rollBack();
        throw new \Exception("Registration failed.");
    }
} 
        


    public function login(array $credentials): array
    {
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'message' => ['Wrong email or password'],
            ]);
        }
        
        return [
            'user' => $user,
            'token' => $user->createToken('api_token')->plainTextToken,
        ];
    }

    

}
