@extends('admin.layouts.app')

@section('title', 'Tambah OPD')

@section('content')

<style>
    .opd-form-page {
        max-width: 900px;
        margin: 0 auto;
    }

    .opd-form-header {
        margin-bottom: 25px;
    }

    .opd-form-header h2 {
        font-size: 24px;
        font-weight: 700;
        color: #26334d;
        margin-bottom: 7px;
    }

    .opd-form-header p {
        color: #78859d;
        font-size: 14px;
        margin: 0;
    }

    .opd-form-card {
        background: white;
        padding: 30px;
        border-radius: 13px;
        border: 1px solid #e4e9f2;
    }

    .opd-form-group {
        margin-bottom: 22px;
    }

    .opd-form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #26334d;
        margin-bottom: 9px;
    }

    .opd-form-control {
        display: block;
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #dce2ed;
        border-radius: 8px;
        font-size: 14px;
        color: #26334d;
        background: #fff;
        outline: none;
        transition: border-color 0.2s;
    }

    .opd-form-control:focus {
        border-color: #3045c5;
        box-shadow: 0 0 0 3px rgba(48, 69, 197, 0.08);
    }

    .opd-form-group textarea {
        min-height: 120px;
        resize: vertical;
    }

    .opd-form-help {
        color: #78859d;
        font-size: 12px;
        margin-top: 7px;
    }

    .opd-form-error {
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
    }

    .opd-form-buttons {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 28px;
        padding-top: 22px;
        border-top: 1px solid #edf0f5;
    }

    .opd-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        font-size: 14px;
        transition: 0.2s;
    }

    .opd-btn-primary {
        background: #3045c5;
        color: white;
    }

    .opd-btn-primary:hover {
        background: #243783;
        color: white;
    }

    .opd-btn-secondary {
        background: #e9edf5;
        color: #26334d;
    }

    .opd-btn-secondary:hover {
        background: #dce2ed;
        color: #26334d;
    }

    @media (max-width: 600px) {
        .opd-form-card {
            padding: 20px;
        }

        .opd-form-buttons {
            flex-direction: column;
            align-items: stretch;
        }
    }
</style>

<div class="opd-form-page">

    <div class="opd-form-header">
        <h2>Tambah Data OPD</h2>
        <p>
            Masukkan informasi Organisasi Perangkat Daerah Kota Padangsidimpuan.
        </p>
    </div>

    <div class="opd-form-card">

        <form
            action="{{ route('admin.opd.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf

            <div class="opd-form-group">
                <label for="nama_opd">
                    Nama OPD <span style="color:#dc2626;">*</span>
                </label>

                <input
                    type="text"
                    id="nama_opd"
                    name="nama_opd"
                    class="opd-form-control"
                    value="{{ old('nama_opd') }}"
                    placeholder="Contoh: Dinas Pendidikan"
                    maxlength="255"
                    required
                >

                @error('nama_opd')
                    <div class="opd-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="opd-form-group">
                <label for="deskripsi">Deskripsi</label>

                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    class="opd-form-control"
                    maxlength="10000"
                    placeholder="Masukkan deskripsi singkat OPD"
                >{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <div class="opd-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="opd-form-group">
                <label for="ikon">Ikon OPD</label>

                <input
                    type="file"
                    id="ikon"
                    name="ikon"
                    class="opd-form-control"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                >

                <p class="opd-form-help">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                </p>

                @error('ikon')
                    <div class="opd-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="opd-form-group">
                <label for="website">Website Resmi</label>

                <input
                    type="url"
                    id="website"
                    name="website"
                    class="opd-form-control"
                    value="{{ old('website') }}"
                    placeholder="https://contoh.padangsidimpuankota.go.id"
                    maxlength="255"
                >

                <p class="opd-form-help">
                    Masukkan alamat website resmi OPD dengan awalan https:// atau http://.
                </p>

                @error('website')
                    <div class="opd-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="opd-form-group">
                <label for="status">
                    Status <span style="color:#dc2626;">*</span>
                </label>

                <select
                    id="status"
                    name="status"
                    class="opd-form-control"
                    required
                >
                    <option value="aktif"
                        {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="nonaktif"
                        {{ old('status') == 'nonaktif' ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>

                @error('status')
                    <div class="opd-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="opd-form-buttons">

                <button type="submit" class="opd-btn opd-btn-primary">
                    <i class="bi bi-save"></i>
                    Simpan OPD
                </button>

                <a
                    href="{{ route('admin.opd.index') }}"
                    class="opd-btn opd-btn-secondary"
                >
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>

@endsection