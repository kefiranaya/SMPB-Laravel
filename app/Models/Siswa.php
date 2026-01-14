<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;
    protected $table = 'siswas';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'telepon',
        'alamat',
        'desa_kelurahan',
        'kecamatan',
        'nisn',
        'nik',
        'no_kk',
        'nama_ayah',
        'pekerjaan_ayah',
        'nama_ibu',
        'pekerjaan_ibu',
        'telepon_ayah', 
        'telepon_ibu',
        'nomor_kss_kps',
        'nomor_kip',
        'asal_sekolah',
        'photo', // Pas Foto
        'ijazah', // Ijazah SD dan SMP
        'status_oap',
        'nama_wali',
        'pekerjaan_wali',
        'hubungan_wali',
        'telepon_wali',
    ];
}
