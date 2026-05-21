<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\KategoriBuku::firstOrCreate(['nama_kategori' => 'Fiksi']);
        \App\Models\KategoriBuku::firstOrCreate(['nama_kategori' => 'Non Fiksi']);
    }
}
