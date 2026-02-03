<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    // tentukan tabel nya
    protected $table = 'kategori';
    //memntukan kolom yang bisa diisi (mass assignment)
    protected $fillable = ['nama_kategori'];
    
    // Relasi: aspirasi 
    public function aspirasi() {
        return $this->hasMany(Aspirasi::class);
    }
}
