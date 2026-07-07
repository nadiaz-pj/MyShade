<?php

namespace App\Http\Controllers;

use App\Models\Klasifikasi;
use App\Models\Cushion;
use App\Models\Rekomendasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnalisisController extends Controller
{
    // Tampilkan halaman analisis
    public function index()
    {
        return view('user.analisis');
    }

    // Proses analisis gambar
    public function proses(Request $request)
    {
        // Validasi
        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ], [
            'foto.required' => 'Foto wajib diupload',
            'foto.image'    => 'File harus berupa gambar',
            'foto.mimes'    => 'Format gambar harus jpg atau png',
            'foto.max'      => 'Ukuran gambar maksimal 2MB',
        ]);

        // 1. Simpan foto
        $foto     = $request->file('foto');
        $namaFile = time() . '_' . $foto->getClientOriginalName();
        $foto->storeAs('uploads', $namaFile, 'public');
        $fullPath = storage_path('app/public/uploads/' . $namaFile);

        // 2. Panggil Python predict.py
        $pythonPath  = env('PYTHON_PATH', 'python');
        $scriptPath  = base_path(env('PREDICT_SCRIPT', 'predict.py'));
        $command     = escapeshellcmd(
            '"' . $pythonPath . '" "' . $scriptPath . '" "' . $fullPath . '"'
        );

        $output = shell_exec($command . ' 2>&1');
        

        // 3. Parse hasil JSON dari Python
        $hasil = json_decode($output, true);

        // Cek apakah Python berhasil
        if (!$hasil || !$hasil['success']) {
            return redirect()->back()
                             ->with('error', 'Gagal memproses gambar.
                                    Pastikan foto wajah jelas dan
                                    pencahayaan baik.');
        }

        // 4. Simpan ke tabel klasifikasi
        $klasifikasi = Klasifikasi::create([
            'foto_wajah'     => 'uploads/' . $namaFile,
            'nilai_r'        => $hasil['rgb']['r'],
            'nilai_g'        => $hasil['rgb']['g'],
            'nilai_b'        => $hasil['rgb']['b'],
            'hasil_skintone' => $hasil['skintone'],
            'hasil_undertone'=> $hasil['undertone'],
            'created_at'     => now(),
        ]);

        // 5. Ambil rekomendasi cushion
        $rekomendasiCushions = Cushion::where('skintone', $hasil['skintone'])
                                      ->where('undertone', $hasil['undertone'])
                                      ->get();

        // 6. Simpan ke tabel rekomendasi
        foreach ($rekomendasiCushions as $cushion) {
            Rekomendasi::create([
                'id_klasifikasi' => $klasifikasi->id_klasifikasi,
                'id_cushion'     => $cushion->id_cushion,
            ]);
        }

        // 7. Ambil rekomendasi dengan relasi
        $rekomendasi = Rekomendasi::with('cushion')
                                  ->where('id_klasifikasi',
                                          $klasifikasi->id_klasifikasi)
                                  ->get();

        // 8. Tampilkan halaman hasil
        return view('user.hasil', compact('klasifikasi', 'rekomendasi'));
    }
}
