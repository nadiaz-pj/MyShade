@extends('layouts.admin')
@section('page-title', 'Data Cushion')
@section('content')

<div class="card card-admin">
    <div class="card-body p-4">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-palette me-2" style="color: #E91E8C;"></i>
                Daftar Data Cushion
            </h6>
            <a href="{{ route('admin.cushion.create') }}"
               class="btn btn-pink btn-sm">
                <i class="bi bi-plus-circle me-1"></i>Tambah Data
            </a>
        </div>

        <!-- Tabel -->
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead style="background-color: #FCE4EC;">
                    <tr>
                        <th>No</th>
                        <th>Nama Merek</th>
                        <th>Nama Shade</th>
                        <th>Jenis</th>
                        <th>Skintone</th>
                        <th>Undertone</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cushions as $i => $cushion)
                    <tr>
                        <td class="text-muted">{{ $i + 1 }}</td>
                        <td class="fw-bold">{{ $cushion->nama_product }}</td>
                        <td>{{ $cushion->nama_shade }}</td>
                        <td class="text-muted small">{{ $cushion->jenis }}</td>
                        <td>
                            <span class="badge rounded-pill"
                                  style="background-color: #FCE4EC;
                                         color: #E91E8C;">
                                {{ ucfirst($cushion->skintone) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge rounded-pill"
                                  style="background-color: #FFF9C4;
                                         color: #F57F17;">
                                {{ ucfirst($cushion->undertone) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <!-- Edit -->
                                <a href="{{ route('admin.cushion.edit', $cushion->id_cushion) }}"
                                   class="btn btn-sm btn-outline-secondary rounded-3">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <!-- Hapus -->
                                <form method="POST"
                                      action="{{ route('admin.cushion.destroy', $cushion->id_cushion) }}"
                                      onsubmit="return confirm('Yakin hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger rounded-3">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection
