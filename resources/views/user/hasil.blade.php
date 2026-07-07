@extends('layouts.app')
@section('content')

<div class="container py-5">

    <!-- Header Hasil -->
    <div class="text-center mb-5">
        <i class="bi bi-check-circle-fill mb-3"
           style="font-size: 3rem; color: #E91E8C;"></i>
        <h4 class="section-title">Hasil Analisis Kulitmu</h4>
        <p class="section-subtitle">
            Berikut adalah hasil analisis skintone dan undertone kamu
        </p>
    </div>

    <div class="row g-4">

        <!-- Kolom Kiri - Hasil Analisis -->
        <div class="col-md-4">

            <!-- Foto yang diupload -->
            <div class="card card-myshade mb-4">
                <div class="card-body text-center p-4">
                    <h6 class="fw-bold mb-3">Foto yang Dianalisis</h6>
                    <img src="{{ asset('storage/' . $klasifikasi->foto_wajah) }}"
                    alt="Foto Wajah"
                    class="img-fluid rounded-3"
                    style="max-height: 200px; object-fit: cover;">
                </div>
            </div>

            <!-- Hasil Skintone & Undertone -->
            <div class="card card-myshade mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-palette me-2"
                           style="color: #E91E8C;"></i>
                        Hasil Deteksi
                    </h6>

                    <!-- Skintone -->
                    <div class="d-flex justify-content-between
                                align-items-center mb-3 p-3 rounded-3"
                         style="background-color: #FCE4EC;">
                        <div>
                            <small class="text-muted">Skintone</small>
                            <p class="fw-bold mb-0 text-capitalize">
                                {{ $klasifikasi->hasil_skintone }}
                            </p>
                        </div>
                        <i class="bi bi-person-circle"
                           style="font-size: 1.8rem; color: #E91E8C;"></i>
                    </div>

                    <!-- Undertone -->
                    <div class="d-flex justify-content-between
                                align-items-center p-3 rounded-3"
                         style="background-color: #FFF9C4;">
                        <div>
                            <small class="text-muted">Undertone</small>
                            <p class="fw-bold mb-0 text-capitalize">
                                {{ $klasifikasi->hasil_undertone }}
                            </p>
                        </div>
                        <i class="bi bi-droplet-half"
                           style="font-size: 1.8rem; color: #F57F17;"></i>
                    </div>

                    <!-- Nilai RGB -->
                    <hr class="my-3">
                    <small class="text-muted fw-bold">Nilai RGB Terdeteksi</small>
                    <div class="row g-2 mt-1">
                        <div class="col-4 text-center">
                            <div class="p-2 rounded-3"
                                 style="background-color: #FFEBEE;">
                                <small class="text-danger fw-bold">R</small>
                                <p class="mb-0 fw-bold small">
                                    {{ round($klasifikasi->nilai_r) }}
                                </p>
                            </div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="p-2 rounded-3"
                                 style="background-color: #E8F5E9;">
                                <small class="text-success fw-bold">G</small>
                                <p class="mb-0 fw-bold small">
                                    {{ round($klasifikasi->nilai_g) }}
                                </p>
                            </div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="p-2 rounded-3"
                                 style="background-color: #E3F2FD;">
                                <small class="text-primary fw-bold">B</small>
                                <p class="mb-0 fw-bold small">
                                    {{ round($klasifikasi->nilai_b) }}
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Tombol Coba Lagi -->
            <div class="d-grid">
                <a href="{{ route('analisis') }}"
                   class="btn btn-outline-pink">
                    <i class="bi bi-arrow-repeat me-2"></i>
                    Analisis Lagi
                </a>
            </div>

        </div>

        <!-- Kolom Kanan - Rekomendasi Shade -->
        <div class="col-md-8">
            <div class="card card-myshade">
                <div class="card-body p-4">

                    <h6 class="fw-bold mb-1">
                        <i class="bi bi-stars me-2"
                           style="color: #E91E8C;"></i>
                        Rekomendasi Shade Cushion
                    </h6>
                    <p class="section-subtitle mb-4">
                        Shade yang cocok untuk skintone
                        <strong>{{ $klasifikasi->hasil_skintone }}</strong>
                        dengan undertone
                        <strong>{{ $klasifikasi->hasil_undertone }}</strong>
                    </p>

                    @if($rekomendasi->count() > 0)

                    <!-- Group per merek -->
                    @foreach($rekomendasi->groupBy('cushion.nama_product')
                             as $merek => $items)
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3 pb-2"
                            style="border-bottom: 2px solid #F8BBD9;">
                            <i class="bi bi-shop me-2"
                               style="color: #E91E8C;"></i>
                            {{ $merek }}
                        </h6>
                        <div class="row g-3">
                            @foreach($items as $item)
                            <div class="col-md-6">
                                <div class="p-3 rounded-3 h-100"
                                     style="background-color: #FCE4EC;
                                            border: 1px solid #F8BBD9;">
                                    <div class="d-flex align-items-center gap-3">
                                        <!-- Warna dot -->
                                        <div class="rounded-circle flex-shrink-0"
                                             style="width: 40px; height: 40px;
                                                    background-color: #E91E8C;
                                                    opacity: 0.7;">
                                        </div>
                                        <div>
                                            <p class="fw-bold mb-0 small">
                                                {{ $item->cushion->nama_shade }}
                                            </p>
                                            <small class="text-muted">
                                                {{ $item->cushion->jenis }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach

                    <!-- Tombol Perbandingan -->
                    <div class="text-center mt-4">
                        <a href="{{ route('perbandingan') }}"
                           class="btn btn-pink">
                            <i class="bi bi-grid me-2"></i>
                            Bandingkan Semua Merek
                        </a>
                    </div>

                    @else
                    <!-- Jika tidak ada rekomendasi -->
                    <div class="text-center py-5">
                        <i class="bi bi-emoji-frown mb-3"
                           style="font-size: 3rem; color: #CCCCCC;"></i>
                        <p class="text-muted">
                            Belum ada rekomendasi untuk kombinasi ini
                        </p>
                        <a href="{{ route('analisis') }}"
                           class="btn btn-outline-pink btn-sm">
                            Coba Analisis Lagi
                        </a>
                    </div>
                    @endif

                </div>
            </div>
        </div>

    </div>
</div>

@endsection
