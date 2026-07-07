<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Klasifikasi extends Model
{
    //
    protected $table      = 'klasifikasis';
    protected $primaryKey = 'id_klasifikasi';
    public    $timestamps = false;

    protected $fillable = [
        'foto_wajah',
        'nilai_r',
        'nilai_g',
        'nilai_b',
        'hasil_skintone',
        'hasil_undertone',
        'created_at',
    ];

    // Relasi ke rekomendasi
    public function rekomendasis()
    {
        return $this->hasMany(
            Rekomendasi::class,
            'id_klasifikasi',
            'id_klasifikasi'
        );
    }
}
