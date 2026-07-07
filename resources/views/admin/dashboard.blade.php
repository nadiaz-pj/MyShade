@extends('layouts.admin')
@section('page-title', 'Dashboard')
@section('content')

<div class="row g-4 mb-4">

    <!-- Card Total Cushion -->
    <div class="col-md-4">
        <div class="card card-admin p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted small mb-1">Total Cushion</p>
                    <h3 class="fw-bold mb-0" style="color: #E91E8C;">
                        {{ $totalCushion }}
                    </h3>
                    <small class="text-muted">shade tersedia</small>
                </div>
                <div class="rounded-circle d-flex align-items-center
                            justify-content-center"
                     style="width: 55px; height: 55px;
                            background-color: #FCE4EC;">
                    <i class="bi bi-palette"
                       style="font-size: 1.5rem; color: #E91E8C;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Total Merek -->
    <div class="col-md-4">
        <div class="card card-admin p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted small mb-1">Total Merek</p>
                    <h3 class="fw-bold mb-0" style="color: #E91E8C;">
                        {{ $totalMerek }}
                    </h3>
                    <small class="text-muted">merek terdaftar</small>
                </div>
                <div class="rounded-circle d-flex align-items-center
                            justify-content-center"
                     style="width: 55px; height: 55px;
                            background-color: #FCE4EC;">
                    <i class="bi bi-shop"
                       style="font-size: 1.5rem; color: #E91E8C;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Total Analisis -->
    <div class="col-md-4">
        <div class="card card-admin p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted small mb-1">Total Analisis</p>
                    <h3 class="fw-bold mb-0" style="color: #E91E8C;">
                        {{ $totalAnalisis }}
                    </h3>
                    <small class="text-muted">analisis dilakukan</small>
                </div>
                <div class="rounded-circle d-flex align-items-center
                            justify-content-center"
                     style="width: 55px; height: 55px;
                            background-color: #FCE4EC;">
                    <i class="bi bi-camera"
                       style="font-size: 1.5rem; color: #E91E8C;"></i>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Tabel Cushion per Merek -->
<div class="card card-admin">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-bar-chart me-2" style="color: #E91E8C;"></i>
                Jumlah Shade per Merek
            </h6>
            <a href="{{ route('admin.cushion.index') }}"
               class="btn btn-pink btn-sm">
                <i class="bi bi-eye me-1"></i>Lihat Semua
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead style="background-color: #FCE4EC;">
                    <tr>
                        <th>No</th>
                        <th>Nama Merek</th>
                        <th>Jumlah Shade</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($perMerek as $i => $merek)
                    <tr>
                        <td class="text-muted">{{ $i + 1 }}</td>
                        <td class="fw-bold">{{ $merek->nama_product }}</td>
                        <td>
                            <span class="badge rounded-pill"
                                  style="background-color: #FCE4EC;
                                         color: #E91E8C;">
                                {{ $merek->total }} shade
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
