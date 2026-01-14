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
            // Menambahkan kolom nomor_kss_kps (Kartu Perlindungan Sosial)
            // Ditempatkan setelah kolom pekerjaan_ibu (asumsi letak yang logis)
            $table->string('nomor_kss_kps', 191)->nullable()->after('pekerjaan_ibu');
            
            // Menambahkan kolom nomor_kip (Kartu Indonesia Pintar)
            $table->string('nomor_kip', 191)->nullable()->after('nomor_kss_kps');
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
            // Menghapus kedua kolom jika dilakukan rollback
            $table->dropColumn('nomor_kss_kps');
            $table->dropColumn('nomor_kip');
        });
    }
};
