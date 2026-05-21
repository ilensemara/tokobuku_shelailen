<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriBuku extends Model
{
    use HasFactory;

    // Biar semua kolom bisa diisi secara fleksibel
    protected $guarded = ['id', 'created_at', 'updated_at'];

    // Relasi: Satu Kategori punya Banyak Buku
    public function bukus()
    {
        return $this->hasMany(Buku::class, 'kategori_id');
    }
}