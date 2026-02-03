<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Responses extends Model
{
    // menentukan kolom yang dapat diisi secara masssal (mass assigment)
    protected $table ='responses';
    protected $fillable = [
        'aspirasi_id', 'user_id', 'message'
    ];

    // Relasi: respon ini dimiliki oleh satu user
    public function aspirasi() {
        return $this->belongsTo(Aspirasi::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
