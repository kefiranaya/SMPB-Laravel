<?php

namespace App\Http\Controllers;

use App\Models\CalonPeserta;
use App\Models\NilaiTest;
use App\Models\Siswa;
use Carbon\Carbon; // <-- Ditambahkan untuk penanganan tanggal yang aman
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class PendaftarController extends Controller
{
    public function calon_regular()
    {
        return view('admin.pendaftar.calon_regular');
    }

    public function peserta_lolos()
    {
        return view('admin.pendaftar.peserta_lolos');
    }
    public function peserta_tidak_lolos()
    {
        return view('admin.pendaftar.peserta_tidak_lolos');
    }

    public function cetak_surat()
    {
        return view('admin.pendaftar.cetak_surat');
    }
    public function peserta_lolos_print()
    {
        $data = DB::table('calon_pesertas as d')
            ->select('s.*', 'd.*')
            ->join('siswas as s', 's.id', 'd.id_siswa')
            ->where('status', 'Lulus')
            ->get();
        return view('admin.pendaftar.peserta_lolos_print', compact('data'));
    }
    public function input_hasil_tes()
    {
        $data = DB::table('calon_pesertas as d')
            ->select('s.*', 'd.*', 'nt.nilai as nilai_tes')
            ->join('siswas as s', 's.id', 'd.id_siswa')
            ->leftJoin('nilai_tests as nt', 'nt.id_siswa', 'd.id_siswa')
            ->where('d.jalur', 'Regular')
            ->orderBy('d.id', 'DESC')
            ->get();
        return view('admin.pendaftar.input_hasil_tes', compact('data'));
    }
    public function save_nilai(Request $request)
    {
        try {
            // PERBAIKAN: Pisahkan kriteria pencarian (id_siswa) dari data update (nilai)
            NilaiTest::updateOrcreate(
                // Kriteria Pencarian (Hanya berdasarkan id_siswa)
                ['id_siswa' => $request->id_siswa],
                // Data yang akan di-Update/Create
                ['nilai' => $request->nilai_tes]
            );

            $calon_psserta = CalonPeserta::where('id_siswa', $request->id_siswa)->first();
            if ($calon_psserta) {
                $calon_psserta->update(['status' => $request->status]);
            }

            $siswa = Siswa::find($request->id_siswa);
            return redirect()->back()->with(['success' => 'Nilai dan Status ' . $siswa->nama_lengkap . ' berhasil diperbarui']);
            
        } catch (\Throwable $th) {
            $message = join(" ", array_filter(explode(" ", preg_replace("/[^a-zA-Z.@]/", " ", $th->getMessage()))));
            return redirect()->back()->with(['error' => 'Gagal memberikan nilai peserta, ' . $message]);
        }
    }
    public function view_calon($id)
    {
        $data = DB::table('calon_pesertas as d')
            ->select('s.*', 'd.*')
            ->join('siswas as s', 's.id', 'd.id_siswa')
            ->where('d.id', $id)
            ->first();

        $tanggal_lahir = $data->tanggal_lahir;
        $birthDate = new DateTime($tanggal_lahir);
        $today = new DateTime("today");
        // if ($birthDate > $today) {
        //     exit("0 tahun 0 bulan 0 hari");
        // }
        $count['umur'] = $today->diff($birthDate)->y;
        return view('admin.pendaftar.view_calon', compact('data', 'count'));
    }
    public function print_calon($id)
    {
        $data = DB::table('calon_pesertas as d')
            ->select('s.*', 'd.*')
            ->join('siswas as s', 's.id', 'd.id_siswa')
            ->where('d.id', $id)
            ->first();
        return view('admin.pendaftar.print_calon', compact('data'));
    }
    public function print_sp_wali($id)
    {
        $data = DB::table('calon_pesertas as d')
            ->select('s.*', 'd.*')
            ->join('siswas as s', 's.id', 'd.id_siswa')
            ->where('d.id', $id)
            ->first();
        return view('admin.pendaftar.print_sp_wali', compact('data'));
    }
    public function print_sp_calon_peserta_didik($id)
    {
        $data = DB::table('calon_pesertas as d')
            ->select('s.*', 'd.*')
            ->join('siswas as s', 's.id', 'd.id_siswa')
            ->where('d.id', $id)
            ->first();
        return view('admin.pendaftar.print_sp_calon_peserta_didik', compact('data'));
    }
    public function to_update($id)
    {
        $data = DB::table('siswas as d')
            ->select('cp.*', 'd.*')
            ->join('calon_pesertas as cp', 'cp.id_siswa', 'd.id')
            ->where('cp.id', $id)
            ->first();
        return view('admin.pendaftar.update_calon', compact('data'));
    }
    public function update_calon(Request $request, $id)
    {
        try {
            $data = Siswa::find($id);

            // Perbaikan: Menggunakan Carbon untuk mengkonversi DD/MM/YYYY ke Y-m-d
            $tanggal_lahir_db = \Carbon\Carbon::createFromFormat('m/d/Y', $request->tanggal_lahir)->format('Y-m-d');

            $data->update([
                'nama_lengkap' => $request->nama_lengkap,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' =>  $tanggal_lahir_db, // <-- Menggunakan hasil konversi yang aman
                'jenis_kelamin' => $request->jenis_kelamin,
                'nisn' => $request->nisn,
                'nik' => $request->nik,
                'telepon' => $request->telepon,
                'asal_sekolah' => $request->asal_sekolah,
                'alamat' => $request->alamat,
                'desa_kelurahan' => $request->desa_kelurahan,
                'kecamatan' => $request->kecamatan,
                'no_kk' => $request->no_kk,
                'nama_ayah' => $request->nama_ayah,
                'telepon_ayah' => $request->telepon_ayah,
                'pekerjaan_ayah' => $request->pekerjaan_ayah,
                'nama_ibu' => $request->nama_ibu,
                'telepon_ibu' => $request->telepon_ibu,
                'pekerjaan_ibu' => $request->pekerjaan_ibu,
                'nomor_kss_kps' => $request->nomor_kss_kps,
                'nomor_kip' => $request->nomor_kip,
                'status_oap' => $request->status_oap,
                'nama_wali' => $request->nama_wali,
                'pekerjaan_wali' => $request->pekerjaan_wali,
                'hubungan_wali' => $request->hubungan_wali,
                'telepon_wali' => $request->telepon_wali,
            ]);
            if ($request->photo != null) {
                if ($request->hasFile('photo')) {
                    $file = $request->file('photo');
                    $filename = 'foto_' . $data->id . '_' . $data->nama_lengkap . '.' . $file->getClientOriginalExtension();
                    $request->file('photo')->move('assets/uploads/calon siswa/', $filename);
                    $data->photo = $filename;
                    $data->save();
                }
            }
            if ($request->ijazah != null) {
                if ($request->hasFile('ijazah')) {
                    $file = $request->file('ijazah');
                    $filename = 'ijazah_' . $data->id . '_' . $data->nama_lengkap . '.' . $file->getClientOriginalExtension();
                    $request->file('ijazah')->move('assets/uploads/calon siswa/', $filename);
                    $data->ijazah = $filename;
                    $data->save();
                }
            }
            return redirect()->back()->with(['success' => $data->nama_lengkap . ' berhasil di perbarui']);
        } catch (\Throwable $th) {
            $message = join(" ", array_filter(explode(" ", preg_replace("/[^a-zA-Z.@]/", " ", $th->getMessage()))));
            return redirect()->back()->with(['error' => 'Gagal memperbarui, ' . $message]);
        }
    }
    public function getDataPesertaRegular(Request $request)
    {
        date_default_timezone_set('Asia/Jayapura');

        // ... kode query $query di atasnya biarkan sama ...
        $query = DB::table('calon_pesertas as d')
            ->select([
                'd.id',
                'd.id_siswa',
                'd.jalur',
                'd.status',
                's.id as id_siswa_table',
                's.nama_lengkap',
                's.photo',
                's.asal_sekolah',
                's.status_oap',
                'nt.nilai as nilai',
            ])
            ->join('siswas as s', 's.id', 'd.id_siswa')
            ->leftJoin('nilai_tests as nt', 'nt.id_siswa', 'd.id_siswa')
            ->where('d.jalur', 'Regular')
            ->orderBy('d.id', 'DESC'); 

        if ($request->ajax()) {
            return DataTables::of($query)
                ->addIndexColumn()
                
                // --- TAMBAHKAN BAGIAN INI (SOLUSI ANTI ERROR) ---
                ->orderColumn('DT_RowIndex', function ($query, $order) {
                    // Jika user mencoba sort kolom No, kita alihkan sort by ID saja
                    $query->orderBy('d.id', $order);
                })
                // ------------------------------------------------
                
                ->addColumn('photo', function ($row) {
                    // ... kode photo ...
                    if ($row->photo == '' || $row->photo == null) {
                        return '<img src="' . asset('assets/images/80x80.png') . '" alt="placeholder" style="object-fit: cover !important;width:60px !important;height:60px !important;">';
                    }
                    return '<img src="' . asset('assets/uploads/calon siswa/' . $row->photo) . '" alt="' . $row->photo . '" style="object-fit: cover !important;width:60px !important;height:60px !important;">';
                })
                ->addColumn('action', function ($row) {
                   // ... kode action ...
                   return '<a href="' . route('view_calon', ['id' =>  $row->id]) . '"
                                title="Lihat Data Peserta Tes"
                                class="btn btn-inverse-info btn-icon btn-icon-only m-1">
                                <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" style="margin-top:7px !important" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            </a>';
                })
                ->rawColumns(['photo', 'action'])
                ->make(true);
        }
    }
    public function luluskan_peserta_regular($id)
    {
        date_default_timezone_set('Asia/Jayapura');
        try {
            $data = CalonPeserta::find($id);
            $siswa = Siswa::find($data->id_siswa); // Memperbaiki pengambilan data Siswa
            $data->update(['status' => 'Lulus']);
            return redirect()->back()->with(['success' => $siswa->nama_lengkap . ' dinyatakan lulus seleksi']);
        } catch (\Throwable $th) {
            $message = join(" ", array_filter(explode(" ", preg_replace("/[^a-zA-Z.@]/", " ", $th->getMessage()))));
            return redirect()->back()->with(['error' => 'Gagal meluluskan peserta, ' . $message]);
        }
    }
    public function tolak_peserta_regular($id)
    {
        date_default_timezone_set('Asia/Jayapura');
        try {
            $data = CalonPeserta::find($id);
            $siswa = Siswa::find($data->id_siswa);
            $data->update(['status' => 'Tidak Lulus']);
            return redirect()->back()->with(['success' => $siswa->nama_lengkap . ' dinyatakan tidak lulus seleksi']);
        } catch (\Throwable $th) {
            $message = join(" ", array_filter(explode(" ", preg_replace("/[^a-zA-Z.@]/", " ", $th->getMessage()))));
            return redirect()->back()->with(['error' => 'Gagal menolak peserta, ' . $message]);
        }
    }
    public function getDataCalonPendfatar(Request $request, $jalur)
    {
        date_default_timezone_set('Asia/Jayapura');
        $data = DB::table('calon_pesertas as d')
            ->select('s.*', 'd.*')
            ->join('siswas as s', 's.id', 'd.id_siswa')
            ->where('d.jalur', $jalur)
            ->where('status', 'Calon Pendaftar')
            ->orderBy('d.id', 'DESC')
            ->get();
        if ($request->ajax()) {
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('photo', function ($row) {
                    if ($row->photo == '' || $row->photo == null) {
                        $photo = '<img src="' . asset('assets/images/80x80.png') . '" alt="placeholder" style="object-fit: cover !important;width:60px !important;height:60px !important;">';
                    } else {
                        $photo = '<img src="' . asset('assets/uploads/calon siswa/' . $row->photo) . '" alt="' . $row->photo . '" style="object-fit: cover !important;width:60px !important;height:60px !important;">';
                    }
                    return $photo;
                })
                ->addColumn('date', function ($row) {
                    $date = date('d M Y - H:i', strtotime($row->created_at));
                    return $date;
                })
                ->addColumn('action', function ($row) {
                    $actionBtn =
                        '<a href="' . route('view_calon', ['id' =>  $row->id]) . '"
                            title="Lihat Data Calon"
                            class="btn btn-inverse-info btn-icon btn-icon-only m-1">
                            <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" style="margin-top:7px !important" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        </a>
                        <button type="button" title="Hapus Data Calon"
                            onclick="are_you_sure(`hapus ' . $row->nama_lengkap . '`,`' . route('delete_calon_regular', ['id' =>  $row->id]) . '`,`Hapus`)" class="btn btn-inverse-secondary btn-icon btn-icon-only m-1">
                            <svg viewBox="0 0 24 24" width="12" height="12" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"> <polyline points="3 6 5 6 21 6"></polyline> <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"> </path> </svg>
                        </button>';
                    return $actionBtn;
                })
                ->rawColumns(['date', 'photo', 'action'])
                ->make(true);
        }
    }
    public function getDataPesertaLolos(Request $request)
    {
        date_default_timezone_set('Asia/Jayapura');
        $data = DB::table('calon_pesertas as d')
            ->select('s.*', 'd.*')
            ->join('siswas as s', 's.id', 'd.id_siswa')
            ->where('status', 'Lulus')
            ->orderBy('d.id', 'DESC')
            ->get();
        if ($request->ajax()) {
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('photo', function ($row) {
                    if ($row->photo == '' || $row->photo == null) {
                        $photo = '<img src="' . asset('assets/images/80x80.png') . '" alt="placeholder" style="object-fit: cover !important;width:60px !important;height:60px !important;">';
                    } else {
                        $photo = '<img src="' . asset('assets/uploads/calon siswa/' . $row->photo) . '" alt="placeholder" style="object-fit: cover !important;width:60px !important;height:60px !important;">';
                    }
                    return $photo;
                })
                ->addColumn('date', function ($row) {
                    $date = date('d M Y - H:i', strtotime($row->updated_at));
                    return $date;
                })
                ->addColumn('action', function ($row) {
                    $actionBtn =
                        '<a href="' . route('view_calon', ['id' =>  $row->id]) . '"
                            title="Lihat Data Calon"
                            class="btn btn-inverse-info btn-icon btn-icon-only m-1">
                            <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" style="margin-top:7px !important" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        </a>
                        <button type="button" title="Hapus Data Calon"
                            onclick="are_you_sure(`hapus ' . $row->nama_lengkap . '`,`' . route('delete_calon_regular', ['id' =>  $row->id]) . '`,`Hapus`)" class="btn btn-inverse-secondary btn-icon btn-icon-only m-1">
                            <svg viewBox="0 0 24 24" width="12" height="12" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"> <polyline points="3 6 5 6 21 6"></polyline> <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"> </path> </svg>
                        </button>';
                    return $actionBtn;
                })
                ->rawColumns(['date', 'photo', 'action'])
                ->make(true);
        }
    }
    public function getDataPesertaTidakLolos(Request $request)
    {
        date_default_timezone_set('Asia/Jayapura');
        $data = DB::table('calon_pesertas as d')
            ->select('s.*', 'd.*')
            ->join('siswas as s', 's.id', 'd.id_siswa')
            ->where('status', 'Tidak Lulus')
            ->orderBy('d.id', 'DESC')
            ->get();
        if ($request->ajax()) {
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('photo', function ($row) {
                    if ($row->photo == '' || $row->photo == null) {
                        $photo = '<img src="' . asset('assets/images/80x80.png') . '" alt="placeholder" style="object-fit: cover !important;width:60px !important;height:60px !important;">';
                    } else {
                        $photo = '<img src="' . asset('assets/uploads/calon siswa/' . $row->photo) . '" alt="placeholder" style="object-fit: cover !important;width:60px !important;height:60px !important;">';
                    }
                    return $photo;
                })
                ->addColumn('date', function ($row) {
                    $date = date('d M Y - H:i', strtotime($row->updated_at));
                    return $date;
                })
                ->addColumn('action', function ($row) {
                    $actionBtn =
                        '<a href="' . route('view_calon', ['id' =>  $row->id]) . '"
                            title="Lihat Data Calon"
                            class="btn btn-inverse-info btn-icon btn-icon-only m-1">
                            <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" style="margin-top:7px !important" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        </a>
                        <button type="button" title="Hapus Data Calon"
                            onclick="are_you_sure(`hapus ' . $row->nama_lengkap . '`,`' . route('delete_calon_regular', ['id' =>  $row->id]) . '`,`Hapus`)" class="btn btn-inverse-secondary btn-icon btn-icon-only m-1">
                            <svg viewBox="0 0 24 24" width="12" height="12" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"> <polyline points="3 6 5 6 21 6"></polyline> <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"> </path> </svg>
                        </button>';
                    return $actionBtn;
                })
                ->rawColumns(['date', 'photo', 'action'])
                ->make(true);
        }
    }
    public function delete_calon_regular($id)
    {
        try {
            $CalonPeserta = CalonPeserta::find($id);
            $Siswa = Siswa::find($CalonPeserta->id_siswa);
            if ($Siswa != null) {
                $name = $Siswa->nama_lengkap; // Menggunakan nama_lengkap
                $Siswa->delete(); // Perbaikan: hanya Siswa->delete()
            }
            $CalonPeserta->delete(); // Perbaikan: hanya CalonPeserta->delete()
            return redirect()->back()->with(['success' => $name . ' berhasil di hapus']);
        } catch (\Throwable $th) {
            $message = join(" ", array_filter(explode(" ", preg_replace("/[^a-zA-Z.@]/", " ", $th->getMessage()))));
            return redirect()->back()->with(['error' => 'Gagal menghapus, ' . $message]);
        }
    }
}