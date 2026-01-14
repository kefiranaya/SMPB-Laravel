<?php

namespace App\Http\Controllers;

use App\Models\AlurPendaftaran;
use App\Models\Biaya;
use App\Models\CategoryBiaya;
use App\Models\CategoryPersyaratan;
use App\Models\Jadwal;
use App\Models\JadwalTest;
use App\Models\Persyaratan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class MasterController extends Controller
{
    public function jadwal_pendaftaran()
    {
        $data = Jadwal::first();
        return view('admin.master.jadwal', compact('data'));
    }
    // --- MasterController.php ---

    public function update_jadwal_pendaftaran(Request $request)
    {
        // 1. Lakukan Validasi di Awal (dan perbarui ukuran max)
        $validated = $request->validate([
            // Gunakan 'nullable' agar admin bisa submit tanpa mengubah gambar.
            // Jika Anda ingin upload wajib, gunakan 'required'.
            // Jika di view 5MB, ubah max menjadi 5120
            'file' => 'nullable|image|mimes:jpeg,png,jpg,tiff|max:5120', 
        ]);

        // Jika tidak ada file yang diupload, langsung berhasil (jika mode nullable)
        if (!$request->hasFile('file')) {
            return redirect()->back()->with(['success' => 'Tidak ada perubahan.']);
        }

        // 2. Gunakan DB Transaction untuk keamanan
        DB::beginTransaction();

        try {
            $data = Jadwal::first();
            
            // 3. Tangani file lama (jika ada)
            $old_file = $data ? $data->file : null;
            
            // 4. Proses Upload File Baru
            $file = $request->file('file');
            $filename = 'jadwal_pendaftaran.' . $file->getClientOriginalExtension();
            $upload_path = 'assets/uploads/landing/';

            // Pindahkan file ke direktori public (Diasumsikan assets/uploads/landing ada di folder public/)
            $file->move(public_path($upload_path), $filename); 

            // 5. Update atau Create Record
            if (!$data) {
                // Jika data belum ada, buat record baru
                Jadwal::create(['file' => $filename]);
            } else {
                // Jika data sudah ada, update record
                $data->file = $filename;
                $data->save();
            }

            // 6. Hapus file lama jika ada dan berhasil update
            if ($old_file && $old_file != $filename) {
                $path_to_old_file = public_path($upload_path . $old_file);
                if (file_exists($path_to_old_file)) {
                    unlink($path_to_old_file);
                }
            }

            DB::commit();
            return redirect()->back()->with(['success' => 'Jadwal pendaftaran berhasil diperbarui']);

        } catch (\Throwable $th) {
            DB::rollback();
            // Log error untuk debugging lebih lanjut
            \Log::error("Jadwal upload failed: " . $th->getMessage() . " at line " . $th->getLine());
            
            // Pesan error yang lebih informatif
            return redirect()->back()->with(['error' => 'Gagal mengunggah foto. Pastikan folder uploads memiliki izin tulis (775) dan tipe file benar.']);
        }
    }
    public function alur_pendaftaran()
    {
        $data = AlurPendaftaran::first();
        return view('admin.master.alur_pendaftaran', compact('data'));
    }
    public function update_alur_pendaftaran(Request $request)
    {
        // 1. Lakukan Validasi di Awal (sesuaikan max:5120 jika di view 5MB)
        $request->validate([
            // Tambahkan 'tiff' seperti di view jika diperlukan
            'file' => 'nullable|image|mimes:jpeg,png,jpg,tiff|max:5120', 
        ]);
        
        if (!$request->hasFile('file')) {
            return redirect()->back()->with(['success' => 'Tidak ada perubahan.']);
        }

        DB::beginTransaction();
        
        try {
            $data = AlurPendaftaran::first();

            $old_file = $data ? $data->file : null;
            
            $file = $request->file('file');
            $filename = 'alur_pendaftaran.' . $file->getClientOriginalExtension();
            $upload_path = 'assets/uploads/landing/';

            // Pindahkan file
            $file->move(public_path($upload_path), $filename); 

            // Update atau Create Record
            if (!$data) {
                AlurPendaftaran::create(['file' => $filename]);
            } else {
                $data->file = $filename;
                $data->save();
            }
            
            // Hapus file lama
            if ($old_file && $old_file != $filename) {
                $path_to_old_file = public_path($upload_path . $old_file);
                if (file_exists($path_to_old_file)) {
                    unlink($path_to_old_file);
                }
            }

            DB::commit();
            return redirect()->back()->with(['success' => 'Alur pendaftaran berhasil diperbarui']);

        } catch (\Throwable $th) {
            DB::rollback();
            Log::error("Alur Pendaftaran upload failed: " . $th->getMessage() . " at line " . $th->getLine());
            return redirect()->back()->with(['error' => 'Gagal mengunggah foto. Pastikan folder uploads memiliki izin tulis (775).']);
        }
    }
    public function persyaratan_pendaftaran_umum()
    {
        $data = Persyaratan::orderBy('number', 'ASC')->where('id_category', 1)->get();
        return view('admin.master.persyaratan_umum', compact('data'));
    }
    public function persyaratan_pendaftaran_daftar_ulang()
    {
        $data = Persyaratan::orderBy('number', 'ASC')->where('id_category', 5)->get();
        return view('admin.master.persyaratan_daftar_ulang', compact('data'));
    }
    public function persyaratan_pendaftaran_lain_lain()
    {
        $data = Persyaratan::orderBy('number', 'ASC')->where('id_category', 6)->get();
        return view('admin.master.persyaratan_lain_lain', compact('data'));
    }
    public function delete_persyaratan_pendaftaran($id)
    {
        try {
            $Persyaratan = Persyaratan::find($id);
            $name = $Persyaratan->name;
            $Persyaratan->delete($Persyaratan);
            return redirect()->back()->with(['success' => $name . ' berhasil di hapus']);
        } catch (\Throwable $th) {
            $message = join(" ", array_filter(explode(" ", preg_replace("/[^a-zA-Z.@]/", " ", $th->getMessage()))));
            return redirect()->back()->with(['error' => 'Gagal menghapus, ' . $message]);
        }
    }
    public function store_persyaratan_pendaftaran(Request $request, $category)
    {
        try {
            $max_id =  DB::table('persyaratans as d')
                ->select('d.*')
                ->where('id_category', $category)
                ->latest('number')->first();
            if ($max_id == null) {
                $number = 1;
            } else {
                $number = (int)$max_id->number + 1;
            }
            if ($request->sub_persyaratan == null) {
                $sub_persyaratan = '';
            } else {
                $sub_persyaratan = $request->sub_persyaratan;
            }
            $Persyaratan = Persyaratan::create([
                'name' => $request->name,
                'id_category' => $category,
                'number' => $number,
                'sub_persyaratan' => $sub_persyaratan,
            ]);
            return redirect()->back()->with(['success' => $Persyaratan->name . ' berhasil di tambahkan']);
        } catch (\Throwable $th) {
            $message = join(" ", array_filter(explode(" ", preg_replace("/[^a-zA-Z.@]/", " ", $th->getMessage()))));
            return redirect()->back()->with(['error' => 'Gagal di tambahkan, ' . $message]);
        }
    }
    public function update_persyaratan_pendaftaran(Request $request, $id)
    {
        try {
            $Persyaratan = Persyaratan::find($id);
            $name = $Persyaratan->name;
            $Persyaratan->update([
                'name' => $request->name,
                'sub_persyaratan' => $request->sub_persyaratan,
            ]);
            return redirect()->back()->with(['success' => $name . ' berhasil di perbarui']);
        } catch (\Throwable $th) {
            $message = join(" ", array_filter(explode(" ", preg_replace("/[^a-zA-Z.@]/", " ", $th->getMessage()))));
            return redirect()->back()->with(['error' => 'Gagal memperbarui, ' . $message]);
        }
    }
    public function getDataPersyaratan(Request $request, $category)
    {
        if ($request->ajax()) { 
        
            // Hapus ->get() dan simpan sebagai Query Builder
            $data = DB::table('persyaratans as d')
                ->select('d.*', 'cp.name as category_name')
                ->join('category_persyaratans as cp', 'cp.id', 'd.id_category')
                ->where('cp.id', $category)
                ->orderBy('cp.id', 'DESC'); 
                
            // DataTables akan mengeksekusi Query Builder ini, 
            // menambahkan fitur searching, sorting, dan pagination yang diperlukan.
            return DataTables::of($data) 
                ->addIndexColumn()
                // ... (lanjutkan logika kolom yang sama)
                ->addColumn('sub_persyaratan', function ($row) {
                    // ... (tetap sama)
                    if (empty($row->sub_persyaratan)) {
                        return "Tidak ada";
                    } 
                    $sub_persyaratan_data = Persyaratan::find($row->sub_persyaratan);
                    if (!$sub_persyaratan_data) {
                        return "Sub Persyaratan tidak ditemukan (ID: {$row->sub_persyaratan})"; 
                    }
                    $category = CategoryPersyaratan::find($sub_persyaratan_data->id_category);
                    if (!$category) {
                         return 'Nomor urut : ' . $sub_persyaratan_data->number . '<br>Kategori: TIDAK DITEMUKAN<br>Isi Persyartan :<br>' . $sub_persyaratan_data->name;
                    }
                    return 'Nomor urut : ' . $sub_persyaratan_data->number . '<br><br>Kategori :<br>' . $category->name . '<br><br>' . 'Isi Persyartan :<br>' . $sub_persyaratan_data->name;
                })
                ->addColumn('action', function ($row) {
                    $category = CategoryPersyaratan::find($row->id_category);
                    $data = $row->id . ',' . $row->name . ',' . $row->id_category . ',' . $row->sub_persyaratan . ',' . $row->number;
                    $actionBtn = 
                        // ... (logika tombol tetap sama)
                        '<button type="button"
                            data-toggle="modal"
                            onclick="data_modal(`' . $data . '`,`' . route('update_persyaratan_pendaftaran', ['id' =>  $row->id]) . '`)"
                            data-target="#modalUpdate"
                            title="Perbarui data biaya persyartan"
                            class="btn btn-inverse-primary btn-icon btn-icon-only m-1">
                            <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path></svg>
                        </button>
                        <button type="button" title="Hapus Persyaratan"
                            onclick="are_you_sure(`hapus persyaratan no ' . $row->number . ' kategori ' . $category->name . '`,`' . route('delete_persyaratan_pendaftaran', ['id' =>  $row->id]) . '`,`Hapus`)" class="btn btn-inverse-secondary btn-icon btn-icon-only m-1">
                            <svg viewBox="0 0 24 24" width="12" height="12" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"> <polyline points="3 6 5 6 21 6"></polyline> <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"> </path> </svg>
                        </button>';
                    return $actionBtn;
                })
                ->rawColumns(['sub_persyaratan', 'action'])
                ->make(true);
        }
        // Tambahkan pengembalian yang aman jika bukan permintaan AJAX
        return response()->json(['data' => []]);
        // date_default_timezone_set('Asia/Jayapura');
        // $data = DB::table('persyaratans as d')
        //     ->select('d.*', 'cp.name as category_name')
        //     ->join('category_persyaratans as cp', 'cp.id', 'd.id_category')
        //     ->where('cp.id', $category)
        //     ->orderBy('cp.id', 'DESC')
        //     ->get();
        // if ($request->ajax()) {
        //     return DataTables::of($data)
        //         ->addIndexColumn()
        //         ->addColumn('sub_persyaratan', function ($row) {
        //             if (empty($row->sub_persyaratan)) {
        //                 return "Tidak ada";
        //             } 
                    
        //             // Ambil Persyaratan Sub dari
        //             $sub_persyaratan_data = Persyaratan::find($row->sub_persyaratan);
                
        //             // Lakukan Null Check Wajib
        //             if (!$sub_persyaratan_data) {
        //                 return "Sub Persyaratan tidak ditemukan (ID: {$row->sub_persyaratan})"; 
        //             }
                
        //             // Ambil Kategori dari Persyaratan Sub
        //             $category = CategoryPersyaratan::find($sub_persyaratan_data->id_category);
                
        //             // Lakukan Null Check untuk Kategori
        //             if (!$category) {
        //                  return 'Nomor urut : ' . $sub_persyaratan_data->number . '<br>Kategori: TIDAK DITEMUKAN<br>Isi Persyartan :<br>' . $sub_persyaratan_data->name;
        //             }
                
        //             // Jika semua data ditemukan:
        //             return 'Nomor urut : ' . $sub_persyaratan_data->number . '<br><br>Kategori :<br>' . $category->name . '<br><br>' . 'Isi Persyartan :<br>' . $sub_persyaratan_data->name;
        //             // if ($row->sub_persyaratan == "") {
        //             //     return "Tidak ada";
        //             // } else {
        //             //     $data = Persyaratan::find($row->sub_persyaratan);
        //             //     $category = CategoryPersyaratan::find($data->id_category);
        //             //     return 'Nomor urut : ' . $data->number . '<br><br>Kategori :<br>' . $category->name . '<br><br>' . 'Isi Persyartan :<br>' . $data->name;
        //             // }
        //         })
        //         ->addColumn('action', function ($row) {
        //             $category = CategoryPersyaratan::find($row->id_category);
        //             $data = $row->id . ',' . $row->name . ',' . $row->id_category . ',' . $row->sub_persyaratan . ',' . $row->number;
        //             $actionBtn =
        //                 '<button type="button"
        //                     data-toggle="modal"
        //                     onclick="data_modal(`' . $data . '`,`' . route('update_persyaratan_pendaftaran', ['id' =>  $row->id]) . '`)"
        //                     data-target="#modalUpdate"
        //                     title="Perbarui data biaya persyartan"
        //                     class="btn btn-inverse-primary btn-icon btn-icon-only m-1">
        //                     <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path></svg>
        //                 </button>
        //                 <button type="button" title="Hapus Persyaratan"
        //                     onclick="are_you_sure(`hapus persyaratan no ' . $row->number . ' kategori ' . $category->name . '`,`' . route('delete_persyaratan_pendaftaran', ['id' =>  $row->id]) . '`,`Hapus`)" class="btn btn-inverse-secondary btn-icon btn-icon-only m-1">
        //                     <svg viewBox="0 0 24 24" width="12" height="12" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"> <polyline points="3 6 5 6 21 6"></polyline> <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"> </path> </svg>
        //                 </button>';
        //             return $actionBtn;
        //         })
        //         ->rawColumns(['sub_persyaratan', 'action'])
        //         ->make(true);
        // }
    }
    public function jadwal_test()
    {
        date_default_timezone_set('Asia/Jayapura');
        $data = JadwalTest::first();
        return view('admin.master.jadwal_test', compact('data'));
    }
    public function jadwal_test_set(Request $request)
    {
        date_default_timezone_set('Asia/Jayapura');
        try {
            $JadwalTest = JadwalTest::first();
            if ($JadwalTest == null) {
                $JadwalTest = JadwalTest::create([
                    'tanggal_mulai' => $request->tanggal_mulai,
                    'tanggal_selesai' => $request->tanggal_selesai,
                    'jam_mulai' => $request->jam_mulai . ':' . $request->menit_mulai,
                    'jam_selesai' => $request->jam_selesai . ':' . $request->menit_selesai,
                ]);
            } else {
                $JadwalTest->update([
                    'tanggal_mulai' => $request->tanggal_mulai,
                    'tanggal_selesai' => $request->tanggal_selesai,
                    'jam_mulai' => $request->jam_mulai . ':' . $request->menit_mulai,
                    'jam_selesai' => $request->jam_selesai . ':' . $request->menit_selesai,
                ]);
            }
            return redirect()->back()->with(['success' => 'Jadwal tes berhasil di atur']);
        } catch (\Throwable $th) {
            $message = join(" ", array_filter(explode(" ", preg_replace("/[^a-zA-Z.@]/", " ", $th->getMessage()))));
            return redirect()->back()->with(['error' => 'Gagal mangatur, ' . $message]);
        }
    }
}
