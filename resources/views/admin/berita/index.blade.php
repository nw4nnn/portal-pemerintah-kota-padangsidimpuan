@extends('admin.layouts.app')

@section('title', 'Kelola Berita')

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
        margin: 0;
        color: #202b48;
    }

    .admin-user {
        background: white;
        padding: 12px 18px;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(0,0,0,.05);
        color: #35415e;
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

    .content-header h3 {
        margin: 0;
        color: #202b48;
    }

    .content-description {
        color: #7b849b;
        margin-top: 7px;
    }

    .btn-add {
        display: inline-block;
        background: #3546c4;
        color: white;
        padding: 12px 18px;
        border-radius: 8px;
        text-decoration: none;
        white-space: nowrap;
    }

    .btn-add:hover {
        background: #2636a9;
        color: white;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .news-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .news-table th,
    .news-table td {
        padding: 16px 12px;
        border-bottom: 1px solid #e8eaf1;
        text-align: left;
        font-size: 14px;
    }

    .news-table th {
        background: #f7f8fc;
        color: #4c5672;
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

    .btn-edit,
    .btn-delete {
        display: inline-block;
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

    .success-message {
        padding: 13px 16px;
        background: #dcfce7;
        color: #166534;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .empty-state {
        text-align: center !important;
        padding: 40px !important;
        color: #77819a;
    }

    .pagination {
        margin-top: 20px;
    }

    @media (max-width: 768px) {
        .page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-header h2 {
            font-size: 21px;
        }

        .content-card {
            padding: 18px;
        }

        .content-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="page-header">
    <h2>Kelola Berita</h2>

    <div class="admin-user">
        <i class="bi bi-person-circle"></i>
        {{ session('admin_username') }}
    </div>
</div>

<div class="content-card">

    <div class="content-header">
        <div>
            <h3>Daftar Berita</h3>
            <p class="content-description">
                Kelola berita dan informasi Pemerintah Kota Padangsidimpuan.
            </p>
        </div>

        <a href="{{ route('admin.berita.create') }}" class="btn-add">
            <i class="bi bi-plus-circle"></i>
            Tambah Berita
        </a>
    </div>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-wrapper">
        <table class="news-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Judul Berita</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($beritas as $berita)
                    <tr>
                        <td>
                            {{ $loop->iteration + ($beritas->currentPage() - 1) * $beritas->perPage() }}
                        </td>

                        <td>{{ $berita->judul }}</td>

                        <td>
                            <span class="status {{ $berita->status }}">
                                {{ ucfirst($berita->status) }}
                            </span>
                        </td>

                        <td>
                            {{ $berita->tanggal_publikasi
                                ? $berita->tanggal_publikasi->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td>
                            <div class="action">
                                <a href="{{ route('admin.berita.edit', $berita->id) }}"
                                    class="btn-edit"
                                    title="Edit Berita">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('admin.berita.destroy', $berita->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn-delete"
                                            title="Hapus Berita">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-state">
                            <i class="bi bi-newspaper" style="font-size:35px;"></i>
                            <p style="margin-top:10px;">
                                Belum ada berita yang ditambahkan.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $beritas->links() }}
    </div>

</div>

@endsection