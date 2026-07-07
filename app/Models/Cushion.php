<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cushion extends Model
{
    //
    protected $table = 'cushions';
    protected $primaryKey = 'id_cushion';

    protected $fillable = [
        'id_admin',
        'nama_product',
        'jenis',
        'nama_shade',
        'skintone',
        'undertone',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin','id_admin');
    }

    public function rekomendasis()
    {
        return $this->hasMany(Rekomendasi::class, 'id_cushion','id_cushion');
    }
}
