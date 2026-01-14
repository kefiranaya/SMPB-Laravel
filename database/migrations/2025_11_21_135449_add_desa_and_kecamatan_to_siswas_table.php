<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('siswas', function (Blueprint $table) {
            // Menambahkan kolom desa_kelurahan (sebagai string, boleh null)
            // Kolom ini akan ditempatkan setelah kolom 'alamat'
            $table->string('desa_kelurahan', 191)->nullable()->after('alamat');
            
            // Menambahkan kolom kecamatan (sebagai string, boleh null)
            // Kolom ini akan ditempatkan setelah 'desa_kelurahan'
            $table->string('kecamatan', 191)->nullable()->after('desa_kelurahan');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('siswas', function (Blueprint $table) {
            // Menghapus kedua kolom jika rollback
            $table->dropColumn('desa_kelurahan');
            $table->dropColumn('kecamatan');
        });
    }
};
