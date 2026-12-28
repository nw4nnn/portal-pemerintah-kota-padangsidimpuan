@extends('admin.layouts.app')

@section('title', 'Informasi Publik')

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
        color: #78859d;
        font-size: 14px;
        margin-top: 7px;
    }

    .btn-add {
        display: inline-block;
        background: #3546c4;
        color: white;
        padding: 12px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        white-space: nowrap;
    }

    .btn-add:hover {
        background: #2636a9;
        color: white;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .information-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .information-table th {
        background: #f7f8fc;
        color: #4c5672;
        text-align: left;
        padding: 16px 12px;
        font-size: 13px;
    }

    .information-table td {
        padding: 16px 12px;
        border-bottom: 1px solid #e5e9f1;
        font-size: 13px;
        color: #35415e;
    }

    .badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
    }

    .published {
        background: #dcfce7;
        color: #15803d;
    }

    .draft {
        background: #fff1d6;
        color: #b7791f;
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
        padding: 9px 11px;
        border-radius: 6px;
        cursor: pointer;
        text-decoration: none;
        font-size: 13px;
    }

    .btn-edit {
        background: #e7eaff;
        color: #3949ab;
    }

    .btn-delete {
        background: #fee2e2;
        color: #dc2626;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        padding: 13px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .empty {
        text-align: center;
        padding: 45px 15px;
        color: #78859d;
    }

    .empty i {
        font-size: 35px;
        display: block;
        margin-bottom: 12px;
    }

    .pagination {
        margin-top: 20px;
    }

    @media(max-width: 768px) {
        .page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-header h2 {
            font-size: 21px;
        }

        .content-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .content-card {
            padding: 18px;
        }
    }
</style>

<div class="page-header">
    <h2>Informasi Publik</h2>

    <div class="admin-user">
        <i class="bi bi-person-circle"></i>
        {{ session('admin_username') }}
    </div>
</div>

<div class="content-card">

    <div class="content-header">
        <div>
            <h3>Daftar Informasi Publik</h3>

            <p class="content-description">
                Kelola dokumen dan informasi publik Pemerintah Kota Padangsidimpuan.
            </p>
        </div>

        <a href="{{ route('admin.informasi.create') }}" class="btn-add">
            <i class="bi bi-plus-circle"></i>
            Tambah Informasi
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-wrapper">
        <table class="information-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Judul Informasi</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($informasis as $informasi)

                    <tr>
                        <td>
                            {{ $loop->iteration + ($informasis->currentPage() - 1) * $informasis->perPage() }}
                        </td>

                        <td>{{ $informasi->judul }}</td>

                        <td>{{ $informasi->kategori }}</td>

                        <td>
                            @if($informasi->status == 'publikasi')
                                <span class="badge published">
                                    Publikasi
                                </span>
                            @else
                                <span class="badge draft">
                                    Draft
                                </span>
                            @endif
                        </td>

                        <td>
                            {{ $informasi->tanggal_publikasi
                                ? $informasi->tanggal_publikasi->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td>
                            <div class="action">

                                <a href="{{ route('admin.informasi.edit', $informasi->id) }}"
                                    class="btn-edit"
                                    title="Edit Informasi">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('admin.informasi.destroy', $informasi->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus informasi ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn-delete"
                                            title="Hapus Informasi">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6">
                            <div class="empty">
                                <i class="bi bi-file-earmark-text"></i>
                                Belum ada informasi publik yang ditambahkan.
                            </div>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    <div class="pagination">
        {{ $informasis->links() }}
    </div>

</div>

@endsection