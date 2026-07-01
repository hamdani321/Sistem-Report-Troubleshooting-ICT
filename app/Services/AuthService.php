<?php

namespace App\Services;

use App\Interfaces\AuthServiceInterface;
use App\Models\UserModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthService implements AuthServiceInterface
{
    public function login(array $credentials)
    {
        $result = Auth::attempt($credentials);
        if ($result) {
            $user = UserModel::with(['role', 'teknisi'])->find(Auth::id());
            $user->status = "Login";
            $user->save();

            session([
                "id" => $user->id,
                'username' => $user->username,
                "email" => $user->email,
                // "teknisi_id" => $user->teknisi != null ? $user->teknisi->id : 0,
                // "job" => $user->teknisi != null ? $user->teknisi->job : null,
                "role_id" => $user->role_id,
                // "role" => $user->role->role
            ]);

            // if ($user->teknisi != null) {
            //     // session()->add
            //     // Session::put('teknisi_id', $user->teknisi->id);
            //     // session(['teknisi_id' => $user->teknisi->id]);
            // }

            if ($user->role_id == 1) {
                return ["status" => true, 'path' => "/admin/dashboard"];
            }

            if ($user->role_id == 3) {
                return ["status" => true, 'path' => "/teknisi/dashboard"];
            }

            return ["status" => true, 'path' => "/user/dashboard"];
        }
        return ["status" => false, 'path' => '/'];
    }
}
