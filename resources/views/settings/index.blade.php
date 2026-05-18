@extends('layouts.app')

@section('title', 'Pengaturan Web - SYSDOS DRY')

@section('content')
<div class="mb-3">
    <h1 class="h3 mb-0"><strong>Pengaturan</strong> Web & Logo</h1>
</div>

<div class="row">
    <!-- Left Column: Setting Form -->
    <div class="col-12 col-md-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom border-light">
                <h5 class="card-title mb-0" style="color: #1289CE; font-weight: 700;">Konfigurasi Identitas</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="app_name" class="form-label fw-bold">Nama Aplikasi / Bisnis</label>
                        <input type="text" class="form-control form-control-lg @error('app_name') is-invalid @enderror" 
                               id="app_name" name="app_name" value="{{ old('app_name', $appName) }}" 
                               placeholder="Contoh: SYSDOS DRY" required>
                        @error('app_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted">Nama ini akan digunakan di halaman judul, invoice, dan sebagai teks pengganti jika logo tidak diset.</div>
                    </div>

                    <div class="mb-4">
                        <label for="logo" class="form-label fw-bold">Upload Logo Web</label>
                        <div class="input-group">
                            <input type="file" class="form-control form-control-lg @error('logo') is-invalid @enderror" 
                                   id="logo" name="logo" accept="image/*" onchange="previewImage(this)">
                        </div>
                        @error('logo')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted">Direkomendasikan format PNG transparan dengan ukuran horizontal (maksimal 2MB).</div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between pt-2">
                        <button type="submit" class="btn btn-primary btn-lg px-4" style="background-color: #1289CE; border-color: #1289CE;">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: Live Preview & Logo Actions -->
    <div class="col-12 col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom border-light">
                <h5 class="card-title mb-0" style="color: #1289CE; font-weight: 700;">Preview Logo Saat Ini</h5>
            </div>
            <div class="card-body text-center py-4">
                <div class="logo-preview-container d-flex align-items-center justify-content-center border rounded-3 p-4 mb-4" 
                     style="height: 150px; background-color: #f8f9fa; border-style: dashed !important; border-width: 2px !important; border-color: #dee2e6 !important;">
                    @if($logoPath)
                        <img id="logo-preview" src="{{ asset($logoPath) }}" alt="Logo Preview" class="img-fluid" style="max-height: 100px; object-fit: contain;">
                    @else
                        <div id="logo-preview-text" class="text-muted">
                            <i class="align-middle me-2" data-feather="image" style="width: 48px; height: 48px; stroke-width: 1;"></i>
                            <p class="mt-2 mb-0 small">Belum ada logo terupload. Menggunakan Teks Default.</p>
                        </div>
                        <img id="logo-preview" src="" alt="Logo Preview" class="img-fluid d-none" style="max-height: 100px; object-fit: contain;">
                    @endif
                </div>

                @if($logoPath)
                    <form action="{{ route('settings.delete-logo') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100 py-2">
                            <i class="align-middle me-1" data-feather="trash-2"></i> Hapus Logo & Revert ke Teks
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="card shadow-sm border-0 mt-3">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-shrink-0 text-primary">
                        <i data-feather="info" class="align-middle" style="width: 24px; height: 24px;"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="fw-bold mb-1">Catatan Keamanan</h6>
                        <p class="text-muted small mb-0">Halaman konfigurasi ini dilindungi enkripsi middleware Laravel. Hanya akun dengan hak akses <strong>Superadmin</strong> yang memiliki wewenang untuk mengganti logo atau merubah identitas sistem.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function(e) {
                var preview = document.getElementById('logo-preview');
                var textPlaceholder = document.getElementById('logo-preview-text');
                
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                
                if (textPlaceholder) {
                    textPlaceholder.classList.add('d-none');
                }
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
@endsection
