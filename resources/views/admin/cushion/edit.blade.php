@extends('layouts.admin')
@section('page-title', 'Edit Data Cushion')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card card-admin">
            <div class="card-body p-4">

                <h6 class="fw-bold mb-4">
                    <i class="bi bi-pencil-square me-2"
                       style="color: #E91E8C;"></i>
                    Edit Data Cushion
                </h6>

                <form method="POST"
                      action="{{ route('admin.cushion.update', $cushion->id_cushion) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold small">
                            Nama Merek
                        </label>
                        <input type="text"
                               name="nama_product"
                               class="form-control @error('nama_product') is-invalid @enderror"
                               value="{{ old('nama_product', $cushion->nama_product) }}"
                               required>
                        @error('nama_product')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">
                            Nama Shade
                        </label>
                        <input type="text"
                               name="nama_shade"
                               class="form-control @error('nama_shade') is-invalid @enderror"
                               value="{{ old('nama_shade', $cushion->nama_shade) }}"
                               required>
                        @error('nama_shade')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">
                            Jenis Produk
                        </label>
                        <input type="text"
                               name="jenis"
                               class="form-control @error('jenis') is-invalid @enderror"
                               value="{{ old('jenis', $cushion->jenis) }}"
                               required>
                        @error('jenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">
                            Skintone
                        </label>
                        <select name="skintone"
                                class="form-select @error('skintone') is-invalid @enderror"
                                required>
                            <option value="">Pilih Skintone</option>
                            @foreach(['fair','light','light medium','dark'] as $s)
                            <option value="{{ $s }}"
                                {{ old('skintone', $cushion->skintone) == $s ? 'selected' : '' }}>
                                {{ ucfirst($s) }}
                            </option>
                            @endforeach
                        </select>
                        @error('skintone')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small">
                            Undertone
                        </label>
                        <select name="undertone"
                                class="form-select @error('undertone') is-invalid @enderror"
                                required>
                            <option value="">Pilih Undertone</option>
                            @foreach(['warm','cool','neutral'] as $u)
                            <option value="{{ $u }}"
                                {{ old('undertone', $cushion->undertone) == $u ? 'selected' : '' }}>
                                {{ ucfirst($u) }}
                            </option>
                            @endforeach
                        </select>
                        @error('undertone')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-pink">
                            <i class="bi bi-check-circle me-2"></i>Simpan Perubahan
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
