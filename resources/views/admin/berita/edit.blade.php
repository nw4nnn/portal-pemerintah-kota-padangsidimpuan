@extends('admin.layouts.app')

@section('title', 'Edit Berita')

@section('content')

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        gap: 15px;
    }

    .page-header h2 {
        font-size: 25px;
        color: #202b48;
        margin: 0;
    }

    .page-description {
        color: #78859d;
        margin-top: 7px;
    }

    .back-button {
        color: #3045c5;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
    }

    .back-button:hover {
        color: #2436a5;
    }

    .form-card {
        background: white;
        padding: 30px;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(0,0,0,.04);
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 9px;
        color: #35415e;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 13px 15px;
        border: 1px solid #dce2ed;
        border-radius: 8px;
        outline: none;
        font-size: 14px;
        color: #202b48;
        background: white;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        border-color: #3045c5;
        box-shadow: 0 0 0 3px rgba(48,69,197,.08);
    }

    .form-group textarea {
        resize: vertical;
        min-height: 130px;
        line-height: 1.6;
    }

    .content-input {
        min-height: 280px !important;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .current-image,
    .image-preview {
        display: block;
        max-width: 260px;
        max-height: 180px;
        object-fit: cover;
        border-radius: 9px;
        margin-bottom: 15px;
    }

    .image-preview {
        display: none;
        margin-top: 12px;
    }

    .form-help {
        display: block;
        color: #78859d;
        margin-top: 8px;
        font-size: 12px;
    }

    .error-message {
        color: #dc2626;
        font-size: 13px;
        margin-top: 6px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
    }

    .btn-form {
        display: inline-block;
        padding: 13px 22px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        cursor: pointer;
        border: none;
    }

    .btn-cancel {
        background: #edf0f7;
        color: #475569;
    }

    .btn-cancel:hover {
        background: #e2e6ef;
        color: #334155;
    }

    .btn-save {
        background: #3045c5;
        color: white;
    }

    .btn-save:hover {
        background: #2436a5;
    }

    @media(max-width: 650px) {
        .page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .form-card {
            padding: 20px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-form {
            text-align: center;
        }
    }
</style>

<div class="page-header">
    <div>
        <h2>Edit Berita</h2>
        <p class="page-description">
            Perbarui informasi berita Pemerintah Kota Padangsidimpuan.
        </p>
    </div>

    <a href="{{ route('admin.berita.index') }}" class="back-button">
        <i class="bi bi-arrow-left"></i>
        Kembali
    </a>
</div>

<div class="form-card">

    <form action="{{ route('admin.berita.update', $berita->id) }}"
            method="POST"
            enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="judul">Judul Berita *</label>

            <input
                type="text"
                id="judul"
                name="judul"
                value="{{ old('judul', $berita->judul) }}"
                placeholder="Masukkan judul berita"
                maxlength="255"
                required
            >

            @error('judul')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="ringkasan">Ringkasan Berita</label>

            <textarea
                id="ringkasan"
                name="ringkasan"
                maxlength="1000"
                placeholder="Tuliskan ringkasan berita..."
            >{{ old('ringkasan', $berita->ringkasan) }}</textarea>

            @error('ringkasan')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="konten">Isi Berita *</label>

            <textarea
                class="content-input"
                id="konten"
                name="konten"
                maxlength="100000"
                placeholder="Tuliskan isi berita secara lengkap..."
                required
            >{{ old('konten', $berita->konten) }}</textarea>

            @error('konten')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Foto Berita Saat Ini</label>

            @if($berita->gambar)
                <img
                    src="{{ asset('storage/' . $berita->gambar) }}"
                    class="current-image"
                    alt="Foto berita saat ini"
                >
            @else
                <p style="color:#78859d;margin-bottom:15px;">
                    Belum ada foto berita.
                </p>
            @endif

            <label for="gambar">Ganti Foto Berita</label>

            <input
                type="file"
                name="gambar"
                id="gambar"
                accept="image/jpeg,image/png,image/webp"
            >

            <small class="form-help">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 10 MB.
                Kosongkan jika tidak ingin mengganti foto.
            </small>

            <img
                id="preview"
                class="image-preview"
                alt="Pratinjau foto baru"
            >

            @error('gambar')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-row">

            <div class="form-group">
                <label for="status">Status Berita *</label>

                <select name="status" id="status" required>
                    <option value="draft"
                        {{ old('status', $berita->status) == 'draft' ? 'selected' : '' }}>
                        Draft
                    </option>

                    <option value="publikasi"
                        {{ old('status', $berita->status) == 'publikasi' ? 'selected' : '' }}>
                        Publikasi
                    </option>
                </select>

                @error('status')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="tanggal_publikasi">Tanggal Publikasi</label>

                <input
                    type="datetime-local"
                    name="tanggal_publikasi"
                    id="tanggal_publikasi"
                    value="{{ old('tanggal_publikasi', $berita->tanggal_publikasi ? $berita->tanggal_publikasi->format('Y-m-d\TH:i') : '') }}"
                >

                @error('tanggal_publikasi')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <div class="form-actions">
            <a href="{{ route('admin.berita.index') }}"
                class="btn-form btn-cancel">
                Batal
            </a>

            <button type="submit" class="btn-form btn-save">
                <i class="bi bi-save"></i>
                Simpan Perubahan
            </button>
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