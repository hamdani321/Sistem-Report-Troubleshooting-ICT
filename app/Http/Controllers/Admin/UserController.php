<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $users = UserModel::with(['role'])->orderBy('status', 'asc')->paginate(10);
        // return response()->json($users);
        return view('admin-views.user.index', compact('users'));
    }

    public function form_tambah_user()
    {
        return view('admin-views.user.tambah');
    }

    public function tambah(Request $request)
    {

        // return response()->json($request->all());

        $dataValid = $request->validate([
            'username' => ['required', 'unique:users,username'],
            "email" => ['required', 'email:dns', 'unique:users,email'],
            "nama_lengkap" => ['required'],
            'unit_kerja' => ['required'],
            "role_id" => ['required', 'not_in:Pilih'],
            "password" => ['required', 'confirmed'],
            "nip" => ['required'],
            'no_hp' => ['required', 'numeric']
        ]);


        $dataValid['password'] = bcrypt($request->post('password'));
        $dataValid['status'] = 'Logout';

        // return response()->json($dataValid);

        $newUser = UserModel::create($dataValid);
        if ($newUser) {

            $role = [
                "1" => 'admin',
                '2' => "user",
                '3' => 'teknisi'
            ];

            $newUser->assignRole($role[$dataValid['role_id']]);

            return redirect('/admin/users')->with('message', 'Berhasil tambah data users!');
        }

        return back()->with('error-message', "Gagal menambah data!");
    }

    public function hapus(Request $request)
    {

        $id = $request->input('id');

        $user = UserModel::find($id);
        if ($user) {

            if ($user->id == Auth::id()) {
                return response()->json(['status' => 403, 'message' => "Tidak dapat menghapus akun user!"], 403);
            }

            $user->delete();

            return response()->json(['status' => 200, "message", "Berhasil hapus user!"], 200);
        }

        return response()->json(['status' => 404, 'failed' => "User tidak ditemukan!"], 404);
    }
}
