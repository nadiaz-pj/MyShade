<?php

namespace App\Http\Controllers;

use App\Models\Cushion;
use Illuminate\Http\Request;

class PerbandinganController extends Controller
{
    public function index()
    {
        // Ambil semua cushion dikelompokkan per merek
        $cushions = Cushion::orderBy('nama_product')
                           ->orderBy('skintone')
                           ->get()
                           ->groupBy('nama_product');

        return view('user.perbandingan', compact('cushions'));
    }
}
