<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cushion;
use Illuminate\Http\Request;

class CushionController extends Controller
{
   
    public function index(Request $request)
    {
        $query = Cushion::query();

        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_product', 'like', "%{$search}%")
                  ->orWhere('nama_shade', 'like', "%{$search}%");
            });
        }

        // Filter skintone
        if ($request->filled('skintone')) {
            $query->where('skintone', $request->skintone);
        }

        // Filter undertone
        if ($request->filled('undertone')) {
            $query->where('undertone', $request->undertone);
        }

        // Urutkan
        $cushions = $query->orderBy('nama_product')
                          ->orderBy('skintone')
                          ->get();

        return view('admin.cushion.index', compact('cushions'));
    }

    // ========== CREATE - Form tambah data ==========
    public function create()
    {
        return view('admin.cushion.create');
    }

    // ========== STORE - Simpan data baru ==========
    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'nama_product' => 'required|string|max:255',
            'nama_shade'   => 'required|string|max:255',
            'jenis'        => 'required|string|max:255',
            'skintone'     => 'required|in:fair,light,light medium,dark',
            'undertone'    => 'required|in:warm,cool,neutral',
        ], [
            'nama_product.required' => 'Nama merek wajib diisi',
            'nama_shade.required'   => 'Nama shade wajib diisi',
            'jenis.required'        => 'Jenis produk wajib diisi',
            'skintone.required'     => 'Skintone wajib dipilih',
            'undertone.required'    => 'Undertone wajib dipilih',
        ]);

        // Simpan data
        Cushion::create([
            'id_admin'     => session('admin_id'),
            'nama_product' => $request->nama_product,
            'nama_shade'   => $request->nama_shade,
            'jenis'        => $request->jenis,
            'skintone'     => $request->skintone,
            'undertone'    => $request->undertone,
        ]);

        return redirect()->route('admin.cushion.index')
                         ->with('success', 'Data cushion berhasil ditambahkan!');
    }

    // ========== EDIT - Form edit data ==========
    public function edit($id)
    {
        $cushion = Cushion::findOrFail($id);
        return view('admin.cushion.edit', compact('cushion'));
    }

    // ========== UPDATE - Simpan perubahan ==========
    public function update(Request $request, $id)
    {
        // Validasi
        $request->validate([
            'nama_product' => 'required|string|max:255',
            'nama_shade'   => 'required|string|max:255',
            'jenis'        => 'required|string|max:255',
            'skintone'     => 'required|in:fair,light,light medium,dark',
            'undertone'    => 'required|in:warm,cool,neutral',
        ], [
            'nama_product.required' => 'Nama merek wajib diisi',
            'nama_shade.required'   => 'Nama shade wajib diisi',
            'jenis.required'        => 'Jenis produk wajib diisi',
            'skintone.required'     => 'Skintone wajib dipilih',
            'undertone.required'    => 'Undertone wajib dipilih',
        ]);

        // Cari dan update data
        $cushion = Cushion::findOrFail($id);
        $cushion->update([
            'nama_product' => $request->nama_product,
            'nama_shade'   => $request->nama_shade,
            'jenis'        => $request->jenis,
            'skintone'     => $request->skintone,
            'undertone'    => $request->undertone,
        ]);

        return redirect()->route('admin.cushion.index')
                         ->with('success', 'Data cushion berhasil diubah!');
    }

    // ========== DESTROY - Hapus data ==========
    public function destroy($id)
    {
        $cushion = Cushion::findOrFail($id);
        $cushion->delete();

        return redirect()->route('admin.cushion.index')
                         ->with('success', 'Data cushion berhasil dihapus!');
    }

    // ========== SHOW - Detail data (opsional) ==========
    public function show($id)
    {
        $cushion = Cushion::findOrFail($id);
        return view('admin.cushion.show', compact('cushion'));
    }
}
