@extends('admin.layouts.app')

@section('title', 'Edit Agenda')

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

    .form-group textarea {
        min-height: 120px;
        resize: vertical;
        line-height: 1.6;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #3546c4;
        box-shadow: 0 0 0 3px rgba(53, 70, 196, 0.08);
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .current-image {
        display: block;
        max-width: 300px;
        max-height: 200px;
        margin-bottom: 12px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
    }

    .preview {
        display: none;
        max-width: 300px;
        max-height: 200px;
        margin-top: 15px;
        object-fit: cover;
        border-radius: 10px;
    }

    .no-image {
        color: #7a8496;
        font-size: 13px;
        margin-bottom: 12px;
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
    <h1>Edit Agenda</h1>
    <p>Perbarui informasi kegiatan Pemerintah Kota Padangsidimpuan.</p>
</div>

<div class="content-card">

    <form
        action="{{ route('admin.agenda.update', $agenda->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="judul">Judul Agenda *</label>

            <input
                type="text"
                id="judul"
                name="judul"
                value="{{ old('judul', $agenda->judul) }}"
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
            >{{ old('deskripsi', $agenda->deskripsi) }}</textarea>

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
                    value="{{ old('tanggal_mulai', $agenda->tanggal_mulai?->format('Y-m-d')) }}"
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
                    value="{{ old('lokasi', $agenda->lokasi) }}"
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
                    value="{{ old('waktu_mulai', $agenda->waktu_mulai ? substr($agenda->waktu_mulai, 0, 5) : '') }}"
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
                    value="{{ old('waktu_selesai', $agenda->waktu_selesai ? substr($agenda->waktu_selesai, 0, 5) : '') }}"
                >

                @error('waktu_selesai')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

        </div>

        <div class="form-group">
            <label>Gambar Agenda Saat Ini</label>

            @if($agenda->gambar)
                <img
                    src="{{ asset('storage/' . $agenda->gambar) }}"
                    alt="Gambar {{ $agenda->judul }}"
                    class="current-image"
                >
            @else
                <p class="no-image">
                    Belum ada gambar agenda.
                </p>
            @endif
        </div>

        <div class="form-group">
            <label for="gambar">Ganti Gambar Agenda (Opsional)</label>

            <input
                type="file"
                id="gambar"
                name="gambar"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            >

            <small>
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                Kosongkan jika tidak ingin mengganti gambar.
            </small>

            <img
                id="preview"
                class="preview"
                alt="Pratinjau gambar baru"
            >

            @error('gambar')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="status">Status Agenda *</label>

            <select id="status" name="status" required>
                <option
                    value="draft"
                    {{ old('status', $agenda->status) === 'draft' ? 'selected' : '' }}
                >
                    Draft
                </option>

                <option
                    value="publikasi"
                    {{ old('status', $agenda->status) === 'publikasi' ? 'selected' : '' }}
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
                Perbarui Agenda
            </button>

            <a href="{{ route('admin.agenda.index') }}" class="btn-back">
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