@extends('layouts.app')
@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <!-- Header -->
            <div class="mb-4">
                <h4 class="section-title">
                    <i class="bi bi-camera me-2"
                       style="color: #E91E8C;"></i>
                    Analisis Skintone dan Undertone
                </h4>
                <p class="section-subtitle">
                    Upload foto wajah dalam kondisi pencahayaan yang baik
                </p>
            </div>

            <!-- Alert Error -->
            @if(session('error'))
            <div class="alert alert-danger rounded-3 mb-4">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ session('error') }}
            </div>
            @endif

            <!-- Form Upload -->
            <form action="{{ route('analisis.proses') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  id="formAnalisis">
                @csrf

                <!-- Upload Area -->
                <div class="upload-area mb-4"
                     id="uploadArea"
                     onclick="document.getElementById('inputFoto').click()">

                    <!-- Preview gambar -->
                    <div id="previewContainer" style="display:none;">
                        <img id="previewImg"
                             src=""
                             alt="Preview"
                             class="img-fluid rounded mb-3"
                             style="max-height: 250px;">
                        <p class="text-muted small" id="namaFile"></p>
                    </div>

                    <!-- Default tampilan -->
                    <div id="defaultUpload">
                        <i class="bi bi-cloud-upload mb-3"
                           style="font-size: 3rem; color: #E91E8C;"></i>
                        <p class="fw-600 mb-1" style="color: #333333;">
                            Klik atau seret foto wajah ke sini
                        </p>
                        <p class="text-muted small mb-3">
                            Format: JPG, PNG | Maks: 2MB
                        </p>
                        <span class="btn btn-outline-pink btn-sm">
                            <i class="bi bi-image me-1"></i>Pilih Foto
                        </span>
                    </div>

                    <!-- Input file tersembunyi -->
                    <input type="file"
                           id="inputFoto"
                           name="foto"
                           accept=".jpg,.jpeg,.png"
                           style="display:none;">
                </div>

                <!-- Tombol Submit -->
                <div class="d-grid">
                    <button type="submit"
                            class="btn btn-pink btn-lg"
                            id="btnAnalisis"
                            disabled>
                        <i class="bi bi-search me-2"></i>
                        Analisis Sekarang
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const inputFoto    = document.getElementById('inputFoto');
    const uploadArea   = document.getElementById('uploadArea');
    const previewContainer = document.getElementById('previewContainer');
    const defaultUpload    = document.getElementById('defaultUpload');
    const previewImg   = document.getElementById('previewImg');
    const namaFile     = document.getElementById('namaFile');
    const btnAnalisis  = document.getElementById('btnAnalisis');

    // Ketika file dipilih
    inputFoto.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                namaFile.textContent = file.name;
                previewContainer.style.display = 'block';
                defaultUpload.style.display = 'none';
                btnAnalisis.disabled = false;
            }
            reader.readAsDataURL(file);
        }
    });

    // Drag and drop
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.classList.add('dragover');
    });

    uploadArea.addEventListener('dragleave', function() {
        this.classList.remove('dragover');
    });

    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('dragover');
        const file = e.dataTransfer.files[0];
        if (file) {
            inputFoto.files = e.dataTransfer.files;
            inputFoto.dispatchEvent(new Event('change'));
        }
    });

    // Loading saat submit
    document.getElementById('formAnalisis')
            .addEventListener('submit', function() {
        btnAnalisis.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
        btnAnalisis.disabled = true;
    });
</script>
@endpush
