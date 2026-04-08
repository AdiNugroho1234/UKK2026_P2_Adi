<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function index()
    {
        $users = User::all();
        return view('User.user', compact('users'));
    }

    public function create()
    {
        $user = null;
        return view('User.create', compact('user'));
    }

    public function edit($id)
    {
        $user = User::find($id);
        return view('User.create', compact('user'));
    }

    public function delete($id)
    {
        $user = User::find($id);

        if ($user) {

            // 🔥 SIMPAN NAMA DULU (biar ga hilang setelah delete)
            $nama = $user->name;

            $user->delete();

            // 🔥 LOG
            $this->logAktivitas('Hapus user: ' . $nama);
        }

        return redirect()->route('user')->with('success', 'User berhasil dihapus');
    }

    public function store(Request $request)
    {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => $request->status
        ]);

        $this->logAktivitas('Tambah user: ' . $request->name);

        return redirect()->route('user');
    }

    public function update(Request $request, $id)
    {
        $user = User::find($id);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->status = $request->status;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // 🔥 LOG
        $this->logAktivitas('Edit user: ' . $user->name);

        return redirect()->route('user');
    }

    public function logAktivitas($text)
    {
        DB::table('t_log_aktivitas')->insert([
            'id_user' => auth()->id() ?? null,
            'aktivitas' => $text,
            'waktu_aktivitas' => now()
        ]);
    }
}
