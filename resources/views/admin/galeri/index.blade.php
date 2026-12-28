@extends('admin.layouts.app')

@section('title', 'Kelola Galeri')

@push('styles')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-header h1 {
        font-size: 25px;
        margin-bottom: 7px;
    }

    .page-header p {
        color: #7b849b;
        font-size: 14px;
    }

    .admin-user {
        background: white;
        padding: 12px 18px;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(0,0,0,.05);
        font-size: 14px;
    }

    .content-card {
        background: white;
        padding: 25px;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(0,0,0,.04);
    }

    .content-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        gap: 15px;
    }

    .content-header p {
        color: #7b849b;
        margin-top: 7px;
        font-size: 14px;
    }

    .btn-add {
        background: #3546c4;
        color: white;
        padding: 12px 18px;
        border-radius: 8px;
        text-decoration: none;
        white-space: nowrap;
        font-size: 14px;
    }

    .btn-add:hover {
        background: #2636a9;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .gallery-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }

    .gallery-table th,
    .gallery-table td {
        padding: 16px 12px;
        border-bottom: 1px solid #e8eaf1;
        text-align: left;
        font-size: 14px;
    }

    .gallery-table th {
        background: #f7f8fc;
        color: #4c5672;
    }

    .gallery-thumb {
        width: 85px;
        height: 60px;
        object-fit: cover;
        border-radius: 7px;
    }

    .status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .publikasi {
        background: #dcfce7;
        color: #15803d;
    }

    .draft {
        background: #fef3c7;
        color: #a16207;
    }

    .action {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .action form {
        margin: 0;
    }

    .btn-edit,
    .btn-delete {
        border: none;
        padding: 8px 11px;
        border-radius: 6px;
        cursor: pointer;
        text-decoration: none;
        font-size: 13px;
    }

    .btn-edit {
        background: #e0e7ff;
        color: #3730a3;
    }

    .btn-delete {
        background: #fee2e2;
        color: #b91c1c;
    }

    .success {
        padding: 13px 16px;
        background: #dcfce7;
        color: #166534;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .empty {
        text-align: center;
        padding: 40px;
        color: #77819a;
    }

    @media (max-width: 768px) {
        .page-header,
        .content-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .admin-user {
            display: none;
        }
    }
</style>
@endpush

@section('content')

<div class="page-header">
    <div>
        <h1>Kelola Galeri Foto</h1>
        <p>Dokumentasi kegiatan Pemerintah Kota Padangsidimpuan.</p>
    </div>

    <div class="admin-user">
        <i class="bi bi-person-circle"></i>
        {{ session('admin_username') }}
    </div>
</div>

<div class="content-card">

    <div class="content-header">
        <div>
            <h3>Daftar Galeri</h3>
            <p>Kelola dokumentasi kegiatan Pemerintah Kota Padangsidimpuan.</p>
        </div>

        <a href="{{ route('admin.galeri.create') }}" class="btn-add">
            <i class="bi bi-plus-circle"></i>
            Tambah Galeri
        </a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-wrapper">

        <table class="gallery-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Foto</th>
                    <th>Judul Kegiatan</th>
                    <th>Tanggal Kegiatan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($galeris as $galeri)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <img
                                src="{{ asset('storage/' . $galeri->gambar) }}"
                                alt="{{ $galeri->judul }}"
                                class="gallery-thumb"
                            >
                        </td>

                        <td>{{ $galeri->judul }}</td>

                        <td>
                            {{ $galeri->tanggal_kegiatan
                                ? $galeri->tanggal_kegiatan->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td>
                            <span class="status {{ $galeri->status }}">
                                {{ ucfirst($galeri->status) }}
                            </span>
                        </td>

                        <td>
                            <div class="action">

                                <a
                                    href="{{ route('admin.galeri.edit', $galeri->id) }}"
                                    class="btn-edit"
                                    title="Edit Galeri"
                                >
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form
                                    action="{{ route('admin.galeri.destroy', $galeri->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus foto ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn-delete"
                                        title="Hapus Galeri"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            <i class="bi bi-images" style="font-size:35px;"></i>
                            <p style="margin-top:10px;">
                                Belum ada foto galeri yang ditambahkan.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>

@endsection