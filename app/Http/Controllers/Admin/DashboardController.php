<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cushion;
use App\Models\Klasifikasi;

class DashboardController extends Controller
{
    public function index()
    {
        // Total cushion
        $totalCushion = Cushion::count();

        // Total merek unik
        $totalMerek = Cushion::distinct('nama_product')->count('nama_product');

        // Total analisis yang sudah dilakukan
        $totalAnalisis = Klasifikasi::count();

        // Jumlah shade per merek
        $perMerek = Cushion::selectRaw('nama_product, count(*) as total')
                           ->groupBy('nama_product')
                           ->orderBy('total', 'desc')
                           ->get();

        // Distribusi skintone cushion
        $perSkintone = Cushion::selectRaw('skintone, count(*) as total')
                              ->groupBy('skintone')
                              ->get();

        // Distribusi undertone cushion
        $perUndertone = Cushion::selectRaw('undertone, count(*) as total')
                               ->groupBy('undertone')
                               ->get();

        // Analisis terbaru
        $analisisTerbaru = Klasifikasi::latest('created_at')
                                      ->take(5)
                                      ->get();

        return view('admin.dashboard', compact(
            'totalCushion',
            'totalMerek',
            'totalAnalisis',
            'perMerek',
            'perSkintone',
            'perUndertone',
            'analisisTerbaru'
        ));
    }
}
