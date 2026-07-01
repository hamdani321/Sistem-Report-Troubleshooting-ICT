<?php

namespace App\Http\Controllers;

use App\Models\PengaduanModel;
use App\Models\UserModel;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public AuthService $authService;
    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function index()
    {

        return view("auth.login");
    }

    public function registrasi()
    {
        return view('auth.registrasi');
    }

    public function register(Request $request)
    {
        $dataRegistrasi = $request->validate([
            'username' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed'],
            'nama_lengkap' => ['required'],
            "nip" => ['required'],
            "no_hp" => ['required'],
            "unit_kerja" => ['required'],
        ]);
        $dataRegistrasi['password'] = bcrypt($dataRegistrasi['password']);
        $dataRegistrasi['role_id'] = 2;
        $users = UserModel::create($dataRegistrasi);

        if ($users) {
            return redirect('/')->with("message", "Berhasil registrasi user!");
        }

        return back()->with("error-message", "Gagal registrasi user!");
    }

    public function auth(Request $request)
    {
        $credentials = $request->only(['username', 'password']); //ambil data username dan password dari form login

        $result = Auth::attempt($credentials); //cek apakah data username dan password ada di tabel users??
        if ($result) { //jika data ditemukan
            $user = UserModel::with(['role', 'teknisi'])->find(Auth::id()); //ambil data user
            $user->status = "Login"; //$ubah status nya jadi Login
            $user->save(); //lalu simpan perubahan nya

            // session([
            //     "id" => $user->id,
            //     'username' => $user->username, //simpan data user yang berhasil login ke session
            //     "email" => $user->email,
            //     "role_id" => $user->role_id,
            // ]);

            if ($user->role_id == 1) { //jika role id user nya 1
                return redirect()->to('/admin/dashboard'); // arahkan ke route /admin/dashboard
                // return ["status" => true, 'path' => "/admin/dashboard"];
            }

            if ($user->role_id == 3) {
                // return ["status" => true, 'path' => "/teknisi/dashboard"];
                return redirect()->to('/teknisi/dashboard');
            }

            // return ["status" => true, 'path' => "/user/dashboard"];
            return redirect()->to('/user/dashboard');
        }
        // return ["status" => false, 'path' => '/'];
        return back()->with('error-message', 'Gagal login, masukan username dan password yang benar');
    }

    public function logout()
    {
        UserModel::where(['id' => session('id')])->update(['status' => "Logout"]);
        Auth::logout();
        request()->session()->regenerate();
        request()->session()->invalidate();
        return redirect('/');
    }
}
