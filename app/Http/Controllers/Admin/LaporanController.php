<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    // =============================
    // HALAMAN LAPORAN
    // =============================
public function index(Request $request)
{
    $query = Pengaduan::query();

    // Filter tanggal
    if ($request->tanggal_mulai && $request->tanggal_selesai) {
        $query->whereBetween('created_at', [
            $request->tanggal_mulai,
            $request->tanggal_selesai
        ]);
    }

    // Filter kategori
    if ($request->kategori && $request->kategori !== 'Semua') {
        $query->where('kategori', $request->kategori);
    }

    // Filter status
    if ($request->status && $request->status !== 'Semua') {
        $query->where('status', $request->status);
    }

    // ⛔ JANGAN get()
    // ✅ WAJIB paginate()
    $pengaduan = $query->latest()->paginate(10);

    // 🔢 RINGKASAN DATA
    $total     = $pengaduan->total();
    $belum     = Pengaduan::where('status', 'belum_ditangani')->count();
    $diproses  = Pengaduan::where('status', 'diproses')->count();
    $selesai   = Pengaduan::where('status', 'selesai')->count();

    return view('admin.laporan', compact(
        'pengaduan',
        'total',
        'belum',
        'diproses',
        'selesai'
    ));
}


    // =============================
    // EXPORT PDF
    // =============================
    public function exportPdf(Request $request)
    {
        $query = Pengaduan::query();

        if ($request->tanggal_mulai && $request->tanggal_selesai) {
            $query->whereBetween('created_at', [
                $request->tanggal_mulai,
                $request->tanggal_selesai
            ]);
        }

        if ($request->kategori && $request->kategori !== 'Semua') {
            $query->where('kategori', $request->kategori);
        }

        if ($request->status && $request->status !== 'Semua') {
            $query->where('status', $request->status);
        }

        $pengaduan = $query->latest()->get();

        $pdf = Pdf::loadView('admin.laporan.pdf', [
            'pengaduan' => $pengaduan,
            'tanggal'   => now()->format('d M Y'),
        ])->setPaper('A4', 'landscape');

        return $pdf->download('laporan-pengaduan.pdf');
    }
}
