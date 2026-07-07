@extends('layouts.app')
@section('content')

<div class="container py-5">

    <!-- Header -->
    <div class="mb-5">
        <h4 class="section-title">
            <i class="bi bi-grid me-2" style="color: #E91E8C;"></i>
            Perbandingan Shade Cushion
        </h4>
        <p class="section-subtitle">
            Bandingkan shade cushion dari berbagai merek
        </p>
    </div>

    <!-- Filter -->
    <div class="card card-myshade mb-4">
        <div class="card-body p-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-bold small">
                        Filter Skintone
                    </label>
                    <select class="form-select" id="filterSkintone">
                        <option value="">Semua Skintone</option>
                        <option value="fair">Fair</option>
                        <option value="light">Light</option>
                        <option value="light medium">Light Medium</option>
                        <option value="dark">Dark</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small">
                        Filter Undertone
                    </label>
                    <select class="form-select" id="filterUndertone">
                        <option value="">Semua Undertone</option>
                        <option value="warm">Warm</option>
                        <option value="cool">Cool</option>
                        <option value="neutral">Neutral</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button class="btn btn-pink w-100"
                            onclick="filterData()">
                        <i class="bi bi-funnel me-2"></i>Filter
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Perbandingan -->
    @foreach($cushions as $merek => $products)
    <div class="card card-myshade mb-4 merek-card">
        <div class="card-body p-4">

            <!-- Nama Merek -->
            <h6 class="fw-bold mb-4 pb-2"
                style="border-bottom: 2px solid #F8BBD9; color: #E91E8C;">
                <i class="bi bi-shop me-2"></i>{{ $merek }}
                <span class="badge rounded-pill ms-2"
                      style="background-color: #FCE4EC;
                             color: #E91E8C; font-size: 0.75rem;">
                    {{ $products->count() }} shade
                </span>
            </h6>

            <!-- Tabel -->
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr style="background-color: #FCE4EC;">
                            <th class="rounded-start">Nama Shade</th>
                            <th>Jenis</th>
                            <th>Skintone</th>
                            <th class="rounded-end">Undertone</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr class="product-row"
                            data-skintone="{{ $product->skintone }}"
                            data-undertone="{{ $product->undertone }}">
                            <td class="fw-bold">
                                {{ $product->nama_shade }}
                            </td>
                            <td class="text-muted small">
                                {{ $product->jenis }}
                            </td>
                            <td>
                                <span class="badge-skintone">
                                    {{ ucfirst($product->skintone) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge-undertone">
                                    {{ ucfirst($product->undertone) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
    @endforeach

    <!-- Tombol Mulai Analisis -->
    <div class="text-center mt-4">
        <p class="text-muted mb-3">
            Belum tahu skintone kamu?
        </p>
        <a href="{{ route('analisis') }}" class="btn btn-pink">
            <i class="bi bi-camera me-2"></i>
            Mulai Analisis Sekarang
        </a>
    </div>

</div>

@endsection

@push('scripts')
<script>
function filterData() {
    const skintone  = document.getElementById('filterSkintone').value;
    const undertone = document.getElementById('filterUndertone').value;
    const rows      = document.querySelectorAll('.product-row');

    rows.forEach(row => {
        const rowSkintone  = row.dataset.skintone;
        const rowUndertone = row.dataset.undertone;

        const matchSkintone  = !skintone  || rowSkintone  === skintone;
        const matchUndertone = !undertone || rowUndertone === undertone;

        row.style.display = (matchSkintone && matchUndertone) ? '' : 'none';
    });
}
</script>
@endpush
