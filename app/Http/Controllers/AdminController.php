<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\User;

class AdminController extends Controller
{
    // ==========================
    // DASHBOARD
    // ==========================
    public function dashboard()
    {
        // Statistik utama
        $total   = Pengaduan::count();
        $pending = Pengaduan::where('status', 'belum_ditangani')->count();
        $proses  = Pengaduan::where('status', 'diproses')->count();
        $selesai = Pengaduan::where('status', 'selesai')->count();

        // Data khusus untuk chart status (pie chart)
        $chartStatus = [
            'labels' => ['Belum Diproses', 'Dalam Proses', 'Selesai'],
            'data'   => [$pending, $proses, $selesai],
        ];

        // 5 pengaduan terbaru
        $recent = Pengaduan::orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'total',
            'pending',
            'proses',
            'selesai',
            'recent',
            'chartStatus'
        ));
    }

    // ==========================
    // DAFTAR PENGADUAN
    // ==========================
    public function pengaduanIndex()
    {
        $pengaduan = Pengaduan::orderBy('created_at', 'desc')->get();
        return view('admin.pengaduan.index', compact('pengaduan'));
    }

    // ==========================
    // DETAIL PENGADUAN
    // ==========================
    public function pengaduanShow($id)
    {
        $data = Pengaduan::findOrFail($id);
        return view('admin.pengaduan.show', compact('data'));
    }

    // ==========================
    // UPDATE STATUS
    // ==========================
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:belum_ditangani,diproses,selesai'
        ]);

        $p = Pengaduan::findOrFail($id);
        $p->status = $request->status;
        $p->save();

        return back()->with('success', 'Status pengaduan berhasil diupdate!');
    }

    // ==========================
    // SIMPAN TANGGAPAN
    // ==========================
    public function storeTanggapan(Request $request, $id)
    {
        $request->validate([
            'tanggapan' => 'required'
        ]);

        $p = Pengaduan::findOrFail($id);
        $p->tindakan = $request->tanggapan;
        $p->save();

        return back()->with('success', 'Tanggapan berhasil disimpan!');
    }

    // ==========================
    // HAPUS PENGADUAN
    // ==========================
    public function pengaduanDestroy($id)
    {
        Pengaduan::findOrFail($id)->delete();

        return redirect()->route('admin.pengaduan.index')
            ->with('success', 'Pengaduan berhasil dihapus!');
    }

    // ==========================
    // LAPORAN PENGADUAN
    // (dengan filter + rekap kecil)
    // ==========================
    public function laporan(Request $request)
    {
        $query = Pengaduan::query();

        // Ambil nilai filter dari form
        $tanggalMulai   = $request->input('tanggal_mulai');   // type="date" → format Y-m-d
        $tanggalSelesai = $request->input('tanggal_selesai');
        $kategori       = $request->input('kategori');
        $status         = $request->input('status');

        // -------- FILTER TANGGAL MULAI --------
        if (!empty($tanggalMulai)) {
            $query->whereDate('created_at', '>=', $tanggalMulai);
        }

        // -------- FILTER TANGGAL SELESAI --------
        if (!empty($tanggalSelesai)) {
            $query->whereDate('created_at', '<=', $tanggalSelesai);
        }

        // -------- FILTER KATEGORI --------
        // value "" = Semua → jangan difilter
        if (!empty($kategori)) {
            $query->where('kategori', $kategori);
        }

        // -------- FILTER STATUS --------
        if (!empty($status)) {
            $query->where('status', $status);
        }

        // Rekap kecil berdasarkan data yang SUDAH terfilter
        $total    = (clone $query)->count();
        $belum    = (clone $query)->where('status', 'belum_ditangani')->count();
        $diproses = (clone $query)->where('status', 'diproses')->count();
        $selesai  = (clone $query)->where('status', 'selesai')->count();

        // Data tabel (dipaginasi)
        $pengaduan = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.laporan', [
            'pengaduan'      => $pengaduan,
            'total'          => $total,
            'belum'          => $belum,
            'diproses'       => $diproses,
            'selesai'        => $selesai,

            // kirim balik nilai filter (kalau mau dipakai selain request())
            'tanggalMulai'   => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'kategori'       => $kategori,
            'status'         => $status,
        ]);
    }

    // ==========================
    // STATISTIK
    // ==========================
    public function statistik()
    {
        return view('admin.statistik');
    }

    // ==========================
    // PENGATURAN → DATA MASTER USER
    // ==========================
    public function pengaturan()
    {
        // ambil semua user (admin & user biasa) urut nama_lengkap
        $users = User::orderBy('nama_lengkap')->get();

        return view('admin.pengaturan', compact('users'));
    }


    // ==========================
// PROFILE ADMIN
// ==========================
public function profile()
{
    $admin = auth()->user();

    return view('admin.profile', compact('admin'));
}

public function updateProfile(Request $request)
{
    $admin = auth()->user();

    $request->validate([
        'nama_lengkap' => 'required|string|max:255',
        'email'        => 'required|email',
        'password'     => 'nullable|min:6|confirmed',
    ]);

    $admin->nama_lengkap = $request->nama_lengkap;
    $admin->email = $request->email;

    if ($request->filled('password')) {
        $admin->password = bcrypt($request->password);
    }

    $admin->save();

    return back()->with('success', 'Profil berhasil diperbarui');
}

    public function destroyUser($id)
{
    $user = User::findOrFail($id);

    if ($user->role === 'admin') {
        return back()->with('error', 'Admin tidak boleh dihapus!');
    }

    $user->delete();

    return back()->with('success', 'User berhasil dihapus.');
}

}
