<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class PengaduanController extends Controller
{
    // =========================
    // HALAMAN HOME (PUBLIK)
    // =========================
    public function home()
{
    $total = Pengaduan::count();

    $pending = Pengaduan::where('status', 'belum_ditangani')->count();

    $proses = Pengaduan::where('status', 'diproses')->count();

    $selesai = Pengaduan::where('status', 'selesai')->count();

    return view('home', compact(
        'total',
        'pending',
        'proses',
        'selesai'
    ));
}

    // =========================
    // FORM BUAT PENGADUAN
    // =========================
    public function create()
    {
        return view('pengaduan.create');
    }

    // =========================
    // HALAMAN CEK STATUS (FORM)
    // =========================
    public function status()
    {
        return view('pengaduan.status');
    }

    // =========================
    // PROSES SIMPAN PENGADUAN
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelapor'    => 'required',
            'email'           => 'required|email',
            'telepon'         => 'nullable',
            'judul_pengaduan' => 'required',
            'isi_pengaduan'   => 'required',
            'kategori'        => 'required',
            'alamat'          => 'required',
            'lokasi'          => 'required',
            'bukti_foto'      => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        // Jika anonim
        if ($request->has('anonim')) {
            $request->merge([
                'nama_pelapor' => 'Anonim',
                'email'        => 'anonim@example.com',
                'telepon'      => null,
            ]);
        }

        // Upload foto
        $fotoName = null;
        if ($request->hasFile('bukti_foto')) {
            $fotoName = time() . '_' . $request->bukti_foto->getClientOriginalName();
            $request->bukti_foto->storeAs('bukti_pengaduan', $fotoName, 'public');
        }

        // Simpan ke database
        $pengaduan = Pengaduan::create([
    'nama_pelapor'     => $request->nama_pelapor,
    'email'            => $request->email,
    'telepon'          => $request->telepon,
    'judul_pengaduan'  => $request->judul_pengaduan, // 🔥 FIX
    'isi_pengaduan'    => $request->isi_pengaduan,
    'kategori'         => $request->kategori,
    'alamat'           => $request->alamat,
    'lokasi'           => $request->lokasi,
    'bukti_foto'       => $fotoName,
    'status'           => 'belum_ditangani',
    'tindakan'         => null,
    'kode_tracking'    => Pengaduan::generateKodeTracking(),
]);


        return redirect()->route('pengaduan.sukses', $pengaduan->kode_tracking);
    }

    // =========================
    // HALAMAN SUKSES
    // =========================
    public function sukses($kode)
    {
        return view('pengaduan.sukses', compact('kode'));
    }

    // =========================
    // PROSES CEK STATUS (POST)
    // =========================
    public function cekStatus(Request $request)
{
    $request->validate([
        'kode_tracking' => 'required'
    ]);

    $kode = strtoupper(trim($request->kode_tracking));

    $pengaduan = Pengaduan::where('kode_tracking', $kode)->first();

    if (!$pengaduan) {
        return back()
            ->with('error', 'Kode tracking tidak ditemukan')
            ->withInput();
    }

    return view('pengaduan.status', compact('pengaduan'));
}


    // =========================
    // ADMIN - LIST PENGADUAN
    // =========================
    public function index()
    {
        $pengaduan = Pengaduan::latest()->paginate(10);
        return view('admin.pengaduan.index', compact('pengaduan'));
    }

    // =========================
    // ADMIN - DETAIL PENGADUAN
    // =========================
    public function show($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        return view('admin.pengaduan.show', compact('pengaduan'));
    }
public function update(Request $request, $id)
{
    $request->validate([
        'status' => 'required',
    ]);

    $pengaduan = Pengaduan::findOrFail($id);
    $pengaduan->status = $request->status;
    $pengaduan->save();

    return back()->with('success', 'Status pengaduan berhasil diperbarui');
}

    
}
