@extends('admin.layouts.app')

@section('title', 'Tambah Agenda')

@push('styles')
<style>
    .page-header {
        margin-bottom: 25px;
    }

    .page-header h1 {
        font-size: 25px;
        margin: 0 0 7px;
        color: #202b48;
    }

    .page-header p {
        color: #7a8496;
        font-size: 14px;
        margin: 0;
    }

    .content-card {
        max-width: 900px;
        background: white;
        border-radius: 12px;
        padding: 28px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.04);
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 600;
        color: #35415e;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #dce1e9;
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
        box-shadow: 0 0 0 3px rgba(53, 70, 196, 0.08);
    }

    .form-group textarea {
        min-height: 120px;
        resize: vertical;
        line-height: 1.6;
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 28px;
    }

    .btn-save,
    .btn-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 11px 18px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        text-decoration: none;
        cursor: pointer;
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

    .error-message {
        display: block;
        color: #dc3545;
        font-size: 12px;
        margin-top: 6px;
    }

    .form-group small {
        display: block;
        margin-top: 7px;
        color: #7a8496;
        font-size: 12px;
    }

    @media (max-width: 768px) {
        .content-card {
            padding: 20px;
        }

        .form-row {
            grid-template-columns: 1fr;
            gap: 0;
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
    <h1>Tambah Agenda</h1>
    <p>Masukkan informasi kegiatan Pemerintah Kota Padangsidimpuan.</p>
</div>

<div class="content-card">

    <form
        action="{{ route('admin.agenda.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf

        <div class="form-group">
            <label for="judul">Judul Agenda *</label>

            <input
                type="text"
                id="judul"
                name="judul"
                value="{{ old('judul') }}"
                placeholder="Masukkan judul kegiatan"
                maxlength="255"
                required
            >

            @error('judul')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi Kegiatan</label>

            <textarea
                id="deskripsi"
                name="deskripsi"
                maxlength="10000"
                placeholder="Masukkan deskripsi kegiatan"
            >{{ old('deskripsi') }}</textarea>

            @error('deskripsi')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-row">

            <div class="form-group">
                <label for="tanggal_mulai">Tanggal Kegiatan *</label>

                <input
                    type="date"
                    id="tanggal_mulai"
                    name="tanggal_mulai"
                    value="{{ old('tanggal_mulai') }}"
                    required
                >

                @error('tanggal_mulai')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi Kegiatan *</label>

                <input
                    type="text"
                    id="lokasi"
                    name="lokasi"
                    value="{{ old('lokasi') }}"
                    placeholder="Contoh: Aula Kantor Wali Kota"
                    maxlength="255"
                    required
                >

                @error('lokasi')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

        </div>

        <div class="form-row">

            <div class="form-group">
                <label for="waktu_mulai">Waktu Mulai</label>

                <input
                    type="time"
                    id="waktu_mulai"
                    name="waktu_mulai"
                    value="{{ old('waktu_mulai') }}"
                >

                @error('waktu_mulai')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="waktu_selesai">Waktu Selesai</label>

                <input
                    type="time"
                    id="waktu_selesai"
                    name="waktu_selesai"
                    value="{{ old('waktu_selesai') }}"
                >

                @error('waktu_selesai')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

        </div>

        <div class="form-group">
            <label for="gambar">Poster atau Gambar Kegiatan</label>

            <input
                type="file"
                id="gambar"
                name="gambar"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            >

            <small>
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
            </small>

            @error('gambar')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="status">Status Agenda *</label>

            <select id="status" name="status" required>
                <option
                    value="draft"
                    {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}
                >
                    Draft
                </option>

                <option
                    value="publikasi"
                    {{ old('status') === 'publikasi' ? 'selected' : '' }}
                >
                    Publikasi
                </option>
            </select>

            @error('status')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save">
                <i class="bi bi-save"></i>
                Simpan Agenda
            </button>

            <a href="{{ route('admin.agenda.index') }}" class="btn-back">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection