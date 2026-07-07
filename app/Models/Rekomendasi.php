<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rekomendasi extends Model
{
    //
    protected $table      = 'rekomendasis';
    protected $primaryKey = 'id_rekomendasi';

    protected $fillable = [
        'id_klasifikasi',
        'id_cushion',
    ];

    // Relasi ke klasifikasi
    public function klasifikasi()
    {
        return $this->belongsTo(
            Klasifikasi::class,
            'id_klasifikasi',
            'id_klasifikasi'
        );
    }

    // Relasi ke cushion
    public function cushion()
    {
        return $this->belongsTo(
            Cushion::class,
            'id_cushion',
            'id_cushion'
        );
    }
}
