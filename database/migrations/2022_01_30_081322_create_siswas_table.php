<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSiswasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('siswas', function (Blueprint $table) {
            $table->id();
            
            // --- Dokumen & Foto (Dari Form) ---
            $table->string('photo')->nullable();          // Pas Foto
            $table->string('ijazah')->nullable();         // Ijazah SD dan SMP
            
            // CATATAN: 'piagam' dihapus karena tidak ada di form.
            
            // --- Identitas Diri (Dari Form) ---
            $table->string('nama_lengkap')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->string('tanggal_lahir')->nullable();
            $table->string('jenis_kelamin')->nullable();
            $table->string('nisn')->unique();
            $table->string('telepon')->nullable();
            $table->text('alamat')->nullable();            // Alamat sekarang
            $table->string('asal_sekolah')->nullable();
            
            // --- Data Orang Tua (Dari Form) ---
            $table->string('no_kk')->nullable();
            $table->string('nama_ayah')->nullable();
            $table->string('pekerjaan_ayah')->nullable();
            $table->string('nama_ibu')->nullable();
            $table->string('pekerjaan_ibu')->nullable();
            
            // Menggunakan telepon_ayah/ibu untuk menampung telepon_wali
            $table->string('telepon_ayah')->nullable(); 
            $table->string('telepon_ibu')->nullable();  
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('siswas');
    }
}