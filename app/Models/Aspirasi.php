<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\responses;

class Aspirasi extends Model
{
    // tentukan nama tabel
    protected $table = 'aspirasi';
    // menetukan kolom yang bisa diisi (mass assignment)
    protected $fillable = [
        'user_id', 'nis', 'nama', 'kelas', 'title', 'description', 'kategori_id', 'tanggal', 'photo', 'status'
    ];
    //
    public function kategori(){
        return $this->belongsTo(Kategori::class);
    }
    //Relasi:: satu tiket dimiliki oleh satu user
    public function user() {
        return $this->belongsTo(User::class);
    }
    // Relasi: satu aspirasi meiliki banyak respon
    public function responses() {
        return $this->hasMany(Responses::class);
    }
}
