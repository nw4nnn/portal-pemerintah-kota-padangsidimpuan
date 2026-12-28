@extends('admin.layouts.app')

@section('title', 'Pengaturan Website')

@push('styles')
<style>
    .pengaturan-page {
        max-width: 1100px;
        margin: 0 auto;
    }

    .pengaturan-header {
        margin-bottom: 25px;
    }

    .pengaturan-header h2 {
        font-size: 24px;
        font-weight: 700;
        color: #26334d;
        margin-bottom: 7px;
    }

    .pengaturan-header p {
        color: #78859d;
        font-size: 14px;
        margin: 0;
    }

    .pengaturan-alert {
        background: #e8f8ef;
        color: #15803d;
        padding: 13px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .pengaturan-card {
        background: white;
        padding: 30px;
        border-radius: 13px;
        border: 1px solid #e4e9f2;
        margin-bottom: 25px;
    }

    .pengaturan-card h3 {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 17px;
        font-weight: 700;
        color: #26334d;
        margin-bottom: 22px;
        padding-bottom: 15px;
        border-bottom: 1px solid #edf0f5;
    }

    .pengaturan-card h3 i {
        color: #3045c5;
        font-size: 19px;
    }

    .pengaturan-group {
        margin-bottom: 22px;
    }

    .pengaturan-group:last-child {
        margin-bottom: 0;
    }

    .pengaturan-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #26334d;
        margin-bottom: 9px;
    }

    .pengaturan-control {
        display: block;
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #dce2ed;
        border-radius: 8px;
        font-size: 14px;
        color: #26334d;
        background: white;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
        font-family: inherit;
    }

    .pengaturan-control:focus {
        border-color: #3045c5;
        box-shadow: 0 0 0 3px rgba(48, 69, 197, 0.08);
    }

    .pengaturan-group textarea {
        min-height: 110px;
        resize: vertical;
        line-height: 1.6;
    }

    .pengaturan-logo,
    .pengaturan-preview {
        width: 110px;
        height: 110px;
        object-fit: contain;
        border: 1px solid #e4e9f2;
        border-radius: 10px;
        padding: 10px;
        background: white;
    }

    .pengaturan-logo {
        display: block;
        margin-bottom: 15px;
    }

    .pengaturan-preview {
        display: none;
        margin-top: 15px;
    }

    .pengaturan-help {
        color: #78859d;
        font-size: 12px;
        margin-top: 7px;
        margin-bottom: 0;
    }

    .pengaturan-error {
        display: block;
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
    }

    .pengaturan-buttons {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 30px;
    }

    .pengaturan-btn {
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

    .pengaturan-btn-primary {
        background: #3045c5;
        color: white;
    }

    .pengaturan-btn-primary:hover {
        background: #243783;
        color: white;
    }

    .pengaturan-btn-secondary {
        background: #e9edf5;
        color: #26334d;
    }

    .pengaturan-btn-secondary:hover {
        background: #dce2ed;
        color: #26334d;
    }

    @media (max-width: 600px) {
        .pengaturan-card {
            padding: 20px;
        }

        .pengaturan-buttons {
            flex-direction: column;
            align-items: stretch;
        }

        .pengaturan-btn {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

<div class="pengaturan-page">

    <div class="pengaturan-header">
        <h2>Pengaturan Website</h2>
        <p>
            Kelola identitas dan informasi resmi Portal Pemerintah Kota Padangsidimpuan.
        </p>
    </div>

    @if(session('success'))
        <div class="pengaturan-alert">
            <i class="bi bi-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    <form
        action="{{ route('admin.pengaturan.update') }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf
        @method('PUT')

        {{-- IDENTITAS WEBSITE --}}
        <div class="pengaturan-card">

            <h3>
                <i class="bi bi-globe"></i>
                Identitas Website
            </h3>

            <div class="pengaturan-group">
                <label for="nama_website">Nama Website</label>

                <input
                    type="text"
                    id="nama_website"
                    name="nama_website"
                    class="pengaturan-control"
                    value="{{ old('nama_website', $pengaturan?->nama_website) }}"
                    placeholder="Portal Pemerintah Kota Padangsidimpuan"
                    maxlength="255"
                >

                @error('nama_website')
                    <span class="pengaturan-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="pengaturan-group">
                <label for="nama_instansi">Nama Instansi</label>

                <input
                    type="text"
                    id="nama_instansi"
                    name="nama_instansi"
                    class="pengaturan-control"
                    value="{{ old('nama_instansi', $pengaturan?->nama_instansi) }}"
                    placeholder="Pemerintah Kota Padangsidimpuan"
                    maxlength="255"
                >

                @error('nama_instansi')
                    <span class="pengaturan-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="pengaturan-group">
                <label for="deskripsi">Deskripsi Website</label>

                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    class="pengaturan-control"
                    placeholder="Deskripsi singkat website"
                    maxlength="10000"
                >{{ old('deskripsi', $pengaturan?->deskripsi) }}</textarea>

                @error('deskripsi')
                    <span class="pengaturan-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="pengaturan-group">
                <label for="logo">Logo Website</label>

                @if($pengaturan?->logo)
                    <img
                        src="{{ asset('storage/' . $pengaturan->logo) }}"
                        class="pengaturan-logo"
                        alt="Logo Website Saat Ini"
                    >
                @endif

                <input
                    type="file"
                    id="logo"
                    name="logo"
                    class="pengaturan-control"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                >

                <p class="pengaturan-help">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                    Kosongkan jika tidak ingin mengganti logo.
                </p>

                <img
                    id="logoPreview"
                    class="pengaturan-preview"
                    alt="Pratinjau logo baru"
                >

                @error('logo')
                    <span class="pengaturan-error">{{ $message }}</span>
                @enderror
            </div>

        </div>

        {{-- INFORMASI KONTAK --}}
        <div class="pengaturan-card">

            <h3>
                <i class="bi bi-telephone"></i>
                Informasi Kontak
            </h3>

            <div class="pengaturan-group">
                <label for="alamat">Alamat Kantor</label>

                <textarea
                    id="alamat"
                    name="alamat"
                    class="pengaturan-control"
                    placeholder="Masukkan alamat kantor pemerintah"
                    maxlength="1000"
                >{{ old('alamat', $pengaturan?->alamat) }}</textarea>

                @error('alamat')
                    <span class="pengaturan-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="pengaturan-group">
                <label for="telepon">Nomor Telepon</label>

                <input
                    type="text"
                    id="telepon"
                    name="telepon"
                    class="pengaturan-control"
                    value="{{ old('telepon', $pengaturan?->telepon) }}"
                    placeholder="Nomor telepon resmi"
                    maxlength="30"
                >

                @error('telepon')
                    <span class="pengaturan-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="pengaturan-group">
                <label for="email">Email Resmi</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    class="pengaturan-control"
                    value="{{ old('email', $pengaturan?->email) }}"
                    placeholder="email@padangsidimpuankota.go.id"
                    maxlength="255"
                >

                @error('email')
                    <span class="pengaturan-error">{{ $message }}</span>
                @enderror
            </div>

        </div>

        {{-- MEDIA SOSIAL --}}
        <div class="pengaturan-card">

            <h3>
                <i class="bi bi-share"></i>
                Media Sosial
            </h3>

            <div class="pengaturan-group">
                <label for="facebook">Facebook</label>

                <input
                    type="url"
                    id="facebook"
                    name="facebook"
                    class="pengaturan-control"
                    value="{{ old('facebook', $pengaturan?->facebook) }}"
                    placeholder="https://facebook.com/..."
                    maxlength="255"
                >

                @error('facebook')
                    <span class="pengaturan-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="pengaturan-group">
                <label for="instagram">Instagram</label>

                <input
                    type="url"
                    id="instagram"
                    name="instagram"
                    class="pengaturan-control"
                    value="{{ old('instagram', $pengaturan?->instagram) }}"
                    placeholder="https://instagram.com/..."
                    maxlength="255"
                >

                @error('instagram')
                    <span class="pengaturan-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="pengaturan-group">
                <label for="youtube">YouTube</label>

                <input
                    type="url"
                    id="youtube"
                    name="youtube"
                    class="pengaturan-control"
                    value="{{ old('youtube', $pengaturan?->youtube) }}"
                    placeholder="https://youtube.com/..."
                    maxlength="255"
                >

                @error('youtube')
                    <span class="pengaturan-error">{{ $message }}</span>
                @enderror
            </div>

        </div>

        <div class="pengaturan-buttons">

            <button
                type="submit"
                class="pengaturan-btn pengaturan-btn-primary"
            >
                <i class="bi bi-save"></i>
                Simpan Pengaturan
            </button>

            <a
                href="{{ route('admin.dashboard') }}"
                class="pengaturan-btn pengaturan-btn-secondary"
            >
                Kembali ke Dashboard
            </a>

        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
    const logoInput = document.getElementById('logo');
    const logoPreview = document.getElementById('logoPreview');

    let logoPreviewUrl = null;

    logoInput.addEventListener('change', function(event) {
        const file = event.target.files[0];

        if (logoPreviewUrl) {
            URL.revokeObjectURL(logoPreviewUrl);
            logoPreviewUrl = null;
        }

        if (file) {
            logoPreviewUrl = URL.createObjectURL(file);

            logoPreview.src = logoPreviewUrl;
            logoPreview.style.display = 'block';
        } else {
            logoPreview.removeAttribute('src');
            logoPreview.style.display = 'none';
        }
    });
</script>
@endpush