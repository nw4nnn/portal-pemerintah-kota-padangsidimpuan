@extends('admin.layouts.app')

@section('title', 'Edit Galeri')

@push('styles')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        gap: 15px;
    }

    .page-header h1 {
        font-size: 25px;
        margin-bottom: 7px;
        color: #202b48;
    }

    .page-header p {
        color: #7b849b;
        font-size: 14px;
        margin: 0;
    }

    .content-card {
        background: white;
        padding: 30px;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(0,0,0,.04);
        max-width: 900px;
    }

    .card-description {
        color: #7b849b;
        margin-bottom: 25px;
        font-size: 14px;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 9px;
        font-size: 14px;
        color: #35415e;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 13px;
        border: 1px solid #dce0eb;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        color: #202b48;
        background: white;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #3546c4;
        box-shadow: 0 0 0 3px rgba(53,70,196,.08);
    }

    .form-group textarea {
        min-height: 120px;
        resize: vertical;
        line-height: 1.6;
    }

    .form-group small {
        display: block;
        color: #7b849b;
        margin-top: 7px;
        font-size: 12px;
    }

    .current-image {
        margin-bottom: 15px;
    }

    .current-image img,
    .preview {
        max-width: 300px;
        max-height: 200px;
        object-fit: cover;
        border-radius: 10px;
    }

    .preview {
        display: none;
        margin-top: 15px;
    }

    .no-image {
        color: #7b849b;
        font-size: 13px;
        margin-bottom: 15px;
    }

    .error {
        display: block;
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 30px;
    }

    .btn-save,
    .btn-back {
        padding: 12px 20px;
        border-radius: 8px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
    }

    .btn-save {
        background: #3546c4;
        color: white;
    }

    .btn-save:hover {
        background: #2636a9;
        color: white;
    }

    .btn-back {
        background: #e5e7eb;
        color: #374151;
    }

    .btn-back:hover {
        background: #d1d5db;
        color: #374151;
    }

    @media (max-width: 768px) {
        .page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .content-card {
            padding: 20px;
        }

        .form-actions {
            flex-wrap: wrap;
        }
    }

    @media (max-width: 480px) {
        .form-actions {
            flex-direction: column;
        }

        .btn-save,
        .btn-back {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

<div class="page-header">
    <div>
        <h1>Edit Galeri Foto</h1>
        <p>
            Perbarui dokumentasi kegiatan Pemerintah Kota Padangsidimpuan.
        </p>
    </div>
</div>

<div class="content-card">

    <h3 style="margin-bottom: 8px;">Formulir Edit Galeri</h3>

    <p class="card-description">
        Perbarui dokumentasi kegiatan Pemerintah Kota Padangsidimpuan.
    </p>

    <form
        action="{{ route('admin.galeri.update', $galeri->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="judul">Judul Kegiatan *</label>

            <input
                type="text"
                id="judul"
                name="judul"
                value="{{ old('judul', $galeri->judul) }}"
                placeholder="Masukkan judul kegiatan"
                maxlength="255"
                required
            >

            @error('judul')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi Kegiatan</label>

            <textarea
                id="deskripsi"
                name="deskripsi"
                maxlength="10000"
                placeholder="Tuliskan deskripsi kegiatan..."
            >{{ old('deskripsi', $galeri->deskripsi) }}</textarea>

            @error('deskripsi')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>Foto Saat Ini</label>

            <div class="current-image">
                @if($galeri->gambar)
                    <img
                        src="{{ asset('storage/' . $galeri->gambar) }}"
                        alt="Foto {{ $galeri->judul }}"
                    >
                @else
                    <p class="no-image">
                        Belum ada foto yang diunggah.
                    </p>
                @endif
            </div>

            <label for="gambar">Ganti Foto (Opsional)</label>

            <input
                type="file"
                name="gambar"
                id="gambar"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            >

            <small>
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                Kosongkan jika tidak ingin mengganti foto.
            </small>

            <img
                id="preview"
                class="preview"
                alt="Pratinjau foto baru"
            >

            @error('gambar')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="tanggal_kegiatan">Tanggal Kegiatan</label>

            <input
                type="date"
                id="tanggal_kegiatan"
                name="tanggal_kegiatan"
                value="{{ old('tanggal_kegiatan', $galeri->tanggal_kegiatan?->format('Y-m-d')) }}"
            >

            @error('tanggal_kegiatan')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="status">Status Publikasi *</label>

            <select id="status" name="status" required>
                <option value="draft"
                    {{ old('status', $galeri->status) == 'draft' ? 'selected' : '' }}>
                    Draft
                </option>

                <option value="publikasi"
                    {{ old('status', $galeri->status) == 'publikasi' ? 'selected' : '' }}>
                    Publikasi
                </option>
            </select>

            @error('status')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save">
                <i class="bi bi-save"></i>
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.galeri.index') }}" class="btn-back">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
    const gambarInput = document.getElementById('gambar');
    const preview = document.getElementById('preview');

    let previewUrl = null;

    gambarInput.addEventListener('change', function(event) {
        const file = event.target.files[0];

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        if (file) {
            previewUrl = URL.createObjectURL(file);

            preview.src = previewUrl;
            preview.style.display = 'block';
        } else {
            preview.removeAttribute('src');
            preview.style.display = 'none';
        }
    });
</script>
@endpush