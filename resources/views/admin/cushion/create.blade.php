@extends('layouts.admin')
@section('page-title', 'Tambah Data Cushion')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card card-admin">
            <div class="card-body p-4">

                <h6 class="fw-bold mb-4">
                    <i class="bi bi-plus-circle me-2"
                       style="color: #E91E8C;"></i>
                    Tambah Data Cushion
                </h6>

                <form method="POST"
                      action="{{ route('admin.cushion.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold small">
                            Nama Merek
                        </label>
                        <input type="text"
                               name="nama_product"
                               class="form-control"
                               placeholder="Contoh: Emina, Pixy, dll"
                               value="{{ old('nama_product') }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">
                            Nama Shade
                        </label>
                        <input type="text"
                               name="nama_shade"
                               class="form-control"
                               placeholder="Contoh: Ivory, Natural, dll"
                               value="{{ old('nama_shade') }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">
                            Jenis Produk
                        </label>
                        <input type="text"
                               name="jenis"
                               class="form-control"
                               placeholder="Contoh: Cushion Foundation"
                               value="{{ old('jenis') }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">
                            Skintone
                        </label>
                        <select name="skintone" class="form-select" required>
                            <option value="">Pilih Skintone</option>
                            <option value="fair">Fair</option>
                            <option value="light">Light</option>
                            <option value="light medium">Light Medium</option>
                            <option value="dark">Dark</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small">
                            Undertone
                        </label>
                        <select name="undertone" class="form-select" required>
                            <option value="">Pilih Undertone</option>
                            <option value="warm">Warm</option>
                            <option value="cool">Cool</option>
                            <option value="neutral">Neutral</option>
                        </select>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-pink">
                            <i class="bi bi-check-circle me-2"></i>Simpan
                        </button>
                        <a href="{{ route('admin.cushion.index') }}"
                           class="btn btn-outline-secondary rounded-3">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection
