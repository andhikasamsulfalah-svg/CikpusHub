<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    // ==========================
    // USER HOME / DASHBOARD
    // ==========================
    public function home()
    {
        $user = auth()->user();

        $total   = Pengaduan::where('email', $user->email)->count();
        $pending = Pengaduan::where('email', $user->email)
                    ->where('status', 'belum_ditangani')->count();
        $proses  = Pengaduan::where('email', $user->email)
                    ->where('status', 'diproses')->count();
        $selesai = Pengaduan::where('email', $user->email)
                    ->where('status', 'selesai')->count();

        return view('user.home', compact(
            'user',
            'total',
            'pending',
            'proses',
            'selesai'
        ));
    }

    // ==========================
    // PROFIL USER
    // ==========================
    public function profile()
    {
        $user = auth()->user();
        return view('user.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email,' . $user->id,
            'telepon'      => 'required|string|max:20',
            'alamat'       => 'required|string',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password'     => 'nullable|min:8|confirmed',
        ]);

        if ($request->hasFile('foto')) {
            if ($user->foto) {
                Storage::delete('public/profile/' . $user->foto);
            }

            $filename = time() . '.' . $request->foto->extension();
            $request->foto->storeAs('public/profile', $filename);
            $user->foto = $filename;
        }

        $user->nama_lengkap = $request->nama_lengkap;
        $user->email        = $request->email;
        $user->telepon      = $request->telepon;
        $user->alamat       = $request->alamat;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    // =====================================================
    // ================= ADMIN : USER CRUD =================
    // =====================================================

    // LIST USER
    public function index()
    {
        $users = User::orderBy('role', 'asc')->paginate(10);
        return view('admin.pengaturan', compact('users'));
    }

    // FORM TAMBAH USER
    public function create()
    {
        return view('admin.user.create');
    }

    // SIMPAN USER BARU
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'email'        => 'required|email|unique:users',
            'password'     => 'required|min:6',
            'role'         => 'required',
        ]);

        User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'email'        => $request->email,
            'password'     => Hash::make($request->password),
            'role'         => $request->role,
        ]);

        return redirect()->route('admin.users.index')
                         ->with('success', 'User berhasil ditambahkan');
    }

    // FORM EDIT USER
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    // UPDATE USER
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nama_lengkap' => 'required',
            'email'        => 'required|email|unique:users,email,' . $id,
            'role'         => 'required',
        ]);

        $user->update([
            'nama_lengkap' => $request->nama_lengkap,
            'email'        => $request->email,
            'role'         => $request->role,
        ]);

        return redirect()->route('admin.user.index')
                         ->with('success', 'User berhasil diperbarui');
    }

    // HAPUS USER
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->role === 'admin') {
            return back()->with('error', 'User admin tidak boleh dihapus');
        }

        $user->delete();

        return redirect()->route('admin.user.index')
                         ->with('success', 'User berhasil dihapus');
    }
}
