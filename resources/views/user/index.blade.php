@extends('layouts.app')
@section('content')

<!-- HERO SECTION -->
<section style="background: linear-gradient(135deg, #FCE4EC 0%, #FFFFFF 100%);
                min-height: 85vh;"
         class="d-flex align-items-center">
    <div class="container text-center py-5">


        <!-- Judul -->
        <h1 class="display-6 fw-bold mb-3" style="color: #333333;">
            Temukan Shade yang Tepat Untuk Kulitmu</span>
        </h1>

        <!-- Deskripsi -->
        <p class="lead mb-5" style="color: #666666; max-width: 550px; margin: 0 auto 2rem;">
            Upload foto wajah dan dapatkan rekomendasi shade cushion
            yang sesuai dengan skintone dan undertone kamu
        </p>

        <!-- Tombol -->
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('analisis') }}" class="btn btn-pink btn-lg">
                <i class="bi bi-camera me-2"></i>Mulai Analisis
            </a>
            <a href="{{ route('perbandingan') }}" class="btn btn-outline-pink btn-lg">
                <i class="bi bi-grid me-2"></i>Lihat Perbandingan
            </a>
        </div>

        <!-- Info Cards -->
        <div class="row mt-5 g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card-myshade card p-4 text-center">
                    <i class="bi bi-upload mb-3"
                       style="font-size: 2rem; color: #E91E8C;"></i>
                    <h6 class="fw-bold">Upload Foto</h6>
                    <p class="text-muted small mb-0">
                        Upload foto wajah dengan pencahayaan yang baik
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-myshade card p-4 text-center">
                    <i class="bi bi-cpu mb-3"
                       style="font-size: 2rem; color: #E91E8C;"></i>
                    <h6 class="fw-bold">Analisis Otomatis</h6>
                    <p class="text-muted small mb-0">
                        Sistem mendeteksi skintone dan undertone kamu
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-myshade card p-4 text-center">
                    <i class="bi bi-palette mb-3"
                       style="font-size: 2rem; color: #E91E8C;"></i>
                    <h6 class="fw-bold">Dapat Rekomendasi</h6>
                    <p class="text-muted small mb-0">
                        Dapatkan rekomendasi shade cushion yang cocok
                    </p>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection
