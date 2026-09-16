<?php

namespace App\Http\Controllers\Desa;

use App\Http\Controllers\Controller;
use App\Models\Ajuan;

class DashboardController extends Controller
{
    public function index()
    {
        $desaId = auth()->user()->desa_id;

        $totalAjuan = Ajuan::where('desa_id', $desaId)->count();
        $sedangDiproses = Ajuan::where('desa_id', $desaId)
            ->whereNotIn('status', ['draft', 'selesai', 'ditolak'])
            ->count();
        $perluTindakan = Ajuan::where('desa_id', $desaId)
            ->whereIn('status', ['draft', 'revisi', 'direvisi'])
            ->count();

        // Pj Kades Stats
        $totalPjKades = \App\Models\PjKades::where('desa_id', $desaId)->count();
        $sedangDiprosesPjKades = \App\Models\PjKades::where('desa_id', $desaId)
            ->whereNotIn('status', ['draft', 'selesai', 'ditolak'])
            ->count();
        $perluTindakanPjKades = \App\Models\PjKades::where('desa_id', $desaId)
            ->whereIn('status', ['draft', 'revisi', 'direvisi'])
            ->count();

        // Ajuan BPD Stats
        $totalAjuanBpd = \App\Models\AjuanBpd::where('desa_id', $desaId)->count();
        $sedangDiprosesBpd = \App\Models\AjuanBpd::where('desa_id', $desaId)
            ->whereNotIn('status', ['draft', 'selesai', 'ditolak'])
            ->count();
        $perluTindakanBpd = \App\Models\AjuanBpd::where('desa_id', $desaId)
            ->whereIn('status', ['draft', 'revisi', 'direvisi'])
            ->count();

        // Ambil 5 ajuan terbaru yang aktif
        $ajuans = Ajuan::with(['jenisLayanan', 'pesertas.perangkatDesa', 'milestoneTrackings'])
            ->where('desa_id', $desaId)
            ->latest()
            ->take(5)
            ->get();

        return view('desa.dashboard', compact(
            'totalAjuan', 'sedangDiproses', 'perluTindakan', 'ajuans',
            'totalPjKades', 'sedangDiprosesPjKades', 'perluTindakanPjKades',
            'totalAjuanBpd', 'sedangDiprosesBpd', 'perluTindakanBpd'
        ));
    }
}
