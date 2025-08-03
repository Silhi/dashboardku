<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function chartDosenPerJabatan(){
        
        $rawData = DB::table('dosen as d')
            ->join('penugasan_dosen as pd', function($join) {
                $join->on('pd.id_dosen', '=', 'd.id')->where('pd.homebase', true);
            })
            ->join('program_studi as ps', 'pd.id_program_studi', '=', 'ps.id')
            ->join('riwayat_jabatan_dosen as rjd', 'rjd.id_dosen', '=', 'd.id')
            ->join('jabatan_akademik as ja', 'rjd.id_jabatan_akademik', '=', 'ja.id')
            ->where([
                ['d.jenis_dosen', '=', 'DPR'],
                ['d.status_aktif', '=', true],
                ['ps.status_aktif', '=', true]
            ])
            ->select('ps.nama as program_studi', 'ja.kode as jabatan', DB::raw('COUNT(d.id) as jumlah_dosen'))
            ->groupBy('ps.nama', 'ja.kode')
            ->get();

        // Bentuk data untuk Chart.js
        $programStudi = $rawData->pluck('program_studi')->unique()->values();
        $jabatanList = $rawData->pluck('jabatan')->unique()->values();

        $datasets = [];

        foreach ($jabatanList as $jabatan) {
            $data = [];

            foreach ($programStudi as $prodi) {
                $jumlah = $rawData->firstWhere(fn($r) => $r->program_studi === $prodi && $r->jabatan === $jabatan);
                $data[] = $jumlah ? $jumlah->jumlah_dosen : 0;
            }

            $datasets[] = [
                'label' => $jabatan,
                'data' => $data,
                'stack' => 'Stack 1'
            ];
        }

        return view('dashboard.dosen', [
            'programStudi' => $programStudi,
            'datasets' => $datasets,
        ]);
    }
}
