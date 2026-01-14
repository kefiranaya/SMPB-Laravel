<?php

namespace App\Http\Controllers;

use App\Models\AlurPendaftaran;
use App\Models\CalonPeserta;
use App\Models\CategoryPersyaratan;
use App\Models\Jadwal;
use App\Models\JadwalTest;
use App\Models\Siswa;
use Database\Seeders\CategoryPersyaratanSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Persyaratan;


class LandingController extends Controller
{
    public function index()
    {
        $categories = CategoryPersyaratan::orderBy('id', 'ASC')->get();
        $alur = \App\Models\AlurPendaftaran::first();
        $jadwal = \App\Models\Jadwal::first();
        return view('user.index', compact('categories','alur', 'jadwal'));
    }
    public function daftar()
    {
        return view('user.daftar');
    }
    public function syarat_pendaftaran()
    {
        $data['category'] = CategoryPersyaratan::orderBy('id', 'ASC')->get();
        return view('includes.syarat_pendaftaran', compact('data'));
    }
    public function jadwal()
    {
        $data = Jadwal::first();
        return view('user.jadwal', compact('data'));
    }
    public function alur_pendaftaran()
    {
        $data = \App\Models\AlurPendaftaran::first();
        return view('user.alur_pendaftaran', compact('data'));
    }
    public function cek_status_pendaftaran()
    {
        if (isset($_GET['pencarian'])) {
            if ($_GET['pencarian'] == '') {
                $data = null;
            } else {
                $data = DB::table('calon_pesertas as cp')
                    ->select(
                        'cp.*',
                        's.*'
                    )
                    ->join('siswas as s', 's.id', 'cp.id_siswa')
                    ->where('s.nisn', 'like', '%' .  $_GET['pencarian'] . '%')
                    ->get();
            }
        } else {
            $data = null;
        }
        $jadwaltest = JadwalTest::first();
        return view('user.cek_status_daftar', compact('data', 'jadwaltest'));
    }
    
    public function form_pendaftaran_siswa(Request $request)
    {
        try {
            // 1. VALIDASI DATA
            $validatedData = $request->validate([
                // Data Diri & Kontak
                'name' => 'required|string|max:255',
                'nik' => 'required|string|digits:16',
                'tempat_lahir' => 'required|string|max:255',
                // Tanggal lahir dikirim dalam format dd/mm/yyyy
                'tanggal_lahir' => 'required|date_format:d/m/Y',
                'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
                'telepon' => 'required|string|max:15',
                'alamat_sekarang' => 'required|string',
                'nomor_kip' => 'required|string|max:16',
                'nomor_kss_kps' => 'required|string|max:16',

                
                // Data Orang Tua
                'no_kk' => 'required|string|max:16', 
                'nama_ayah' => 'required|string|max:255',
                'pekerjaan_ayah' => 'required|string|max:255',
                'nama_ibu' => 'required|string|max:255',
                'pekerjaan_ibu' => 'required|string|max:255',
                'telepon_ayah' => 'required|string|max:15',
                'telepon_ibu' => 'required|string|max:15',
               
                // Data Sekolah
                'asal_sekolah' => 'required|string|max:255',
                // Asumsi NISN unik secara global (di tabel siswa)
                'nisn' => 'required|string|max:10|unique:siswas,nisn', 
                
                // Dokumen
                'ijazah' => 'required|file|mimes:pdf|max:10240',
                'photo' => 'required|file|image|mimes:jpeg,png,jpg,tiff|max:3072',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Jika validasi gagal, kembalikan error spesifik
            return redirect()->back()->withInput()->withErrors($e->errors());
        }

        // 2. MULAI DATABASE TRANSACTION
        DB::beginTransaction();

        try {
            // 3. TANGGAL LAHIR
            $tanggal_lahir_db = date('Y-m-d', strtotime(str_replace('/', '-', $request->tanggal_lahir)));

            $Siswa = Siswa::create([
                'nama_lengkap' => $request->name,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $tanggal_lahir_db,
                'jenis_kelamin' => $request->jenis_kelamin,
                'status_oap' => $request->status_oap,
                'nisn' => $request->nisn,
                'nik' => $request->nik,
                'telepon' => $request->telepon,
                'asal_sekolah' => $request->asal_sekolah,
                'alamat' => $request->alamat_sekarang,
                'kecamatan' => $request->kecamatan,
                'desa_kelurahan' => $request->desa_kelurahan,
                'no_kk' => $request->no_kk,
                'nama_ayah' => $request->nama_ayah,
                'pekerjaan_ayah' => $request->pekerjaan_ayah,
                'nama_ibu' => $request->nama_ibu,
                'pekerjaan_ibu' => $request->pekerjaan_ibu,
                'telepon_ayah' => $request->telepon_ayah, 
                'telepon_ibu' => $request->telepon_ibu,
                'nomor_kip' => $request->nomor_kip,
                'nomor_kss_kps' => $request->nomor_kss_kps,
                'nama_wali' => $request->nama_wali,
                'pekerjaan_wali' => $request->pekerjaan_wali,
                'hubungan_wali' => $request->hubungan_wali,
                'telepon_wali' => $request->telepon_wali,

                // File paths akan di-update setelah upload
                'ijazah' => null, 
                'photo' => null,
            ]);

            // 5. GENERATE NO PESERTA DAN SIMPAN CALON PESERTA
            $max_id =  DB::table('calon_pesertas')->latest('no_peserta')->first();
            
            $number = 1;
            if ($max_id) {
                // Ambil bagian nomor setelah strip, konversi ke integer, dan tambah 1
                $max_id_parts = explode('-', $max_id->no_peserta);
                $number = (int)end($max_id_parts) + 1;
            }
            $number_padded = sprintf("%05s", $number); // Format menjadi 00001

            $CalonPeserta = CalonPeserta::create([
                'jalur' => $request->jalur ?? 'Regular', // Asumsi default 'Regular'
                'no_peserta' => 'SMADAR1-' . $number_padded,
                'no_pendaftaran' => 'REG-' . $number_padded,
                'status' => 'Calon Pendaftar',
                'id_siswa' => $Siswa->id,
            ]);

            // 6. PROSES UPLOAD DAN UPDATE NAMA FILE
            $upload_path = 'assets/uploads/calon siswa/';
            
            $Siswa->ijazah = $this->handleFileUpload($request, 'ijazah', $Siswa->id, $Siswa->nama_lengkap, 'dokumen_persyaratan', $upload_path);
            $Siswa->photo = $this->handleFileUpload($request, 'photo', $Siswa->id, $Siswa->nama_lengkap, 'foto_3x4', $upload_path);

            // Simpan semua perubahan nama file
            $Siswa->save();

            // 7. COMMIT TRANSACTION (Menyimpan semua perubahan ke database secara permanen)
            DB::commit();

            return redirect()->route('cek_status_pendaftaran')->with(['success' => 'Berhasil mengirim data. Nomor Pendaftaran Anda: ' . $CalonPeserta->no_pendaftaran]);
            
        } catch (\Throwable $th) {
            // 8. ROLLBACK JIKA ADA KEGAGALAN
            DB::rollback();
            
            // Log error untuk debugging di lingkungan lokal
            \Log::error("Pendaftaran gagal untuk NISN: " . $request->nisn . ". Error: " . $th->getMessage() . " di baris: " . $th->getLine());

            if (config('app.env') === 'local') {
                return redirect()->back()->withInput()->with(['error' => 'Gagal, Error Teknis: ' . $th->getMessage() . ' di baris: ' . $th->getLine()]);
            }
            return redirect()->back()->withInput()->with(['error' => 'Gagal, Periksa kembali data yang anda kirim.']);
        }
    }
    
    /**
     * Helper function untuk mengelola upload file
     */
    private function handleFileUpload(Request $request, $formFieldName, $siswaId, $siswaName, $filePrefix, $path)
    {
        if ($request->hasFile($formFieldName)) {
            $file = $request->file($formFieldName);
            $filename = $filePrefix . '_' . $siswaId . '_' . str_replace(' ', '_', $siswaName) . '.' . $file->getClientOriginalExtension();
            
            // Pastikan direktori ada sebelum memindahkan file
            if (!\File::exists($path)) {
                \File::makeDirectory($path, 0777, true, true);
            }
            
            $file->move($path, $filename);
            return $filename;
        }
        return null;
    }

    public function print_kartu_peserta($nama_lengkap, $id)
    {
        // Perbaikan: Kolom s.* dan cp.* terbalik di join
        $data = DB::table('siswas as s') // Alias s untuk siswas
            ->select(
                's.*',
                'cp.*' // Alias cp untuk calon_pesertas
            )
            ->join('calon_pesertas as cp', 'cp.id_siswa', 's.id') // Join menggunakan ID siswa
            ->where('s.id', $id) // Cari berdasarkan ID Siswa
            ->first();
        // Anda juga perlu memastikan route Anda meneruskan $id yang benar (id_siswa)
        return view('user.print_kartu_peserta', compact('data'));
    }
}