<?php

namespace App\Http\Controllers;

use App\Models\CalonPeserta;
use App\Models\Persyaratan;
use App\Models\Siswa;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {

        $oap_count     = \App\Models\Siswa::where('status_oap', 'OAP')->count();
        $non_oap_count = \App\Models\Siswa::where('status_oap', 'Non OAP')->count();

        // 2. Masukkan ke array chart
        $chart = [
            'oap'     => $oap_count,      // Data untuk grafik merah
            'non_oap' => $non_oap_count,  // Data untuk grafik biru
            
            // ... data lain biarkan tetap ada ...
            'total_pendaftar' => \App\Models\CalonPeserta::count(),
            'lulus'           => \App\Models\CalonPeserta::where('status', 'Lulus')->count(),
            'tidak_lulus'     => \App\Models\CalonPeserta::where('status', 'Tidak Lulus')->count(),
        ];
        $chart['total_pendaftar'] = CalonPeserta::count();
        $chart['lulus'] = CalonPeserta::where('status', 'Lulus')->count();
        $chart['tidak_lulus'] = CalonPeserta::where('status', 'Tidak Lulus')->count();

        $kalender = CAL_GREGORIAN;
        $bulan = (int)date('m');
        $tahun = (int)date('Y');

        $hari = cal_days_in_month($kalender, $bulan, $tahun);
        $data['hari'] = [];
        $data['pendaftar'] = [];
        for ($i = 1; $i <= $hari; $i++) {
            $data['hari'][] = $i;
            $data['pendaftar'][] = CalonPeserta::where('created_at', 'like', '%' . $tahun . '-' . sprintf("%02s", $bulan) . '-' . sprintf("%02s", $i) . '%')->count();
        }
        return view('admin.dashboard', compact('chart', 'data'));
    }
    public function getPersyaratanAll()
    {
        $data = Persyaratan::orderBy('number', 'ASC')->where('id_category', $_GET['id_category'])->get();
        return response()->json($data);
    }
}
