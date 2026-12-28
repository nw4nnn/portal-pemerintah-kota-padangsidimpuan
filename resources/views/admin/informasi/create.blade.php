@extends('admin.layouts.app')

@section('title', 'Tambah Informasi Publik')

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
        font-size: 14px;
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

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .file-info {
        display: block;
        color: #78859d;
        font-size: 12px;
        margin-top: 8px;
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
        <h2>Tambah Informasi Publik</h2>

        <p class="page-description">
            Tambahkan dokumen dan informasi resmi Pemerintah Kota Padangsidimpuan.
        </p>
    </div>

    <a href="{{ route('admin.informasi.index') }}" class="back-button">
        <i class="bi bi-arrow-left"></i>
        Kembali
    </a>
</div>

<div class="form-card">

    <form action="{{ route('admin.informasi.store') }}"
            method="POST"
            enctype="multipart/form-data">

        @csrf

        <div class="form-group">
            <label for="judul">Judul Informasi *</label>

            <input
                type="text"
                id="judul"
                name="judul"
                value="{{ old('judul') }}"
                placeholder="Masukkan judul informasi"
                maxlength="255"
                required
            >

            @error('judul')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="kategori">Kategori Informasi *</label>

            <select name="kategori" id="kategori" required>

                <option value="">Pilih Kategori</option>

                <option value="Informasi Berkala"
                    {{ old('kategori') == 'Informasi Berkala' ? 'selected' : '' }}>
                    Informasi Berkala
                </option>

                <option value="Informasi Serta Merta"
                    {{ old('kategori') == 'Informasi Serta Merta' ? 'selected' : '' }}>
                    Informasi Serta Merta
                </option>

                <option value="Informasi Setiap Saat"
                    {{ old('kategori') == 'Informasi Setiap Saat' ? 'selected' : '' }}>
                    Informasi Setiap Saat
                </option>

                <option value="Pengumuman"
                    {{ old('kategori') == 'Pengumuman' ? 'selected' : '' }}>
                    Pengumuman
                </option>

                <option value="Dokumen Publik"
                    {{ old('kategori') == 'Dokumen Publik' ? 'selected' : '' }}>
                    Dokumen Publik
                </option>

            </select>

            @error('kategori')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi Informasi</label>

            <textarea
                id="deskripsi"
                name="deskripsi"
                maxlength="10000"
                placeholder="Tuliskan deskripsi informasi publik..."
            >{{ old('deskripsi') }}</textarea>

            @error('deskripsi')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="dokumen">Upload Dokumen PDF</label>

            <input
                type="file"
                id="dokumen"
                name="dokumen"
                accept=".pdf,application/pdf"
            >

            <small class="file-info">
                Format PDF dengan ukuran maksimal 10 MB.
            </small>

            @error('dokumen')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-row">

            <div class="form-group">
                <label for="status">Status Informasi *</label>

                <select name="status" id="status" required>

                    <option value="draft"
                        {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>
                        Draft
                    </option>

                    <option value="publikasi"
                        {{ old('status') == 'publikasi' ? 'selected' : '' }}>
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
                    id="tanggal_publikasi"
                    name="tanggal_publikasi"
                    value="{{ old('tanggal_publikasi') }}"
                >

                @error('tanggal_publikasi')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <div class="form-actions">

            <a href="{{ route('admin.informasi.index') }}"
                class="btn-form btn-cancel">
                Batal
            </a>

            <button type="submit" class="btn-form btn-save">
                <i class="bi bi-save"></i>
                Simpan Informasi
            </button>

        </div>

    </form>

</div>

@endsection