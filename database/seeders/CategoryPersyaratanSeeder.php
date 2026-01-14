<?php

namespace Database\Seeders;

use App\Models\CategoryPersyaratan;
use Illuminate\Database\Seeder;

class CategoryPersyaratanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        CategoryPersyaratan::create(['name' => 'Persyaratan Umum']);
        CategoryPersyaratan::create(['name' => 'Daftar Ulang']);
        CategoryPersyaratan::create(['name' => 'Lainnya']);
    }
}
