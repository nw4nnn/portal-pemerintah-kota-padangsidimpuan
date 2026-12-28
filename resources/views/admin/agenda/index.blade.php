@extends('admin.layouts.app')

@section('title', 'Kelola Agenda')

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
        margin: 0 0 7px;
        color: #26334d;
    }

    .page-header p {
        color: #7a8496;
        font-size: 14px;
        margin: 0;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #3045c5;
        color: white;
        padding: 11px 17px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        white-space: nowrap;
        transition: 0.2s;
    }

    .btn-add:hover {
        background: #243783;
        color: white;
    }

    .content-card {
        background: white;
        border-radius: 13px;
        padding: 25px;
        border: 1px solid #e4e9f2;
        overflow-x: auto;
    }

    .alert-success {
        padding: 13px 16px;
        margin-bottom: 20px;
        background: #e8f8ef;
        color: #15803d;
        border-radius: 8px;
        font-size: 14px;
    }

    .agenda-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .agenda-table th,
    .agenda-table td {
        padding: 15px 12px;
        text-align: left;
        border-bottom: 1px solid #edf0f5;
        font-size: 13px;
        vertical-align: middle;
    }

    .agenda-table th {
        color: #526079;
        background: #f8f9fc;
        font-weight: 600;
    }

    .agenda-table tbody tr:hover {
        background: #fafbff;
    }

    /* Kolom tanggal selalu satu baris */
    .agenda-table th:nth-child(4),
    .agenda-table td:nth-child(4) {
        white-space: nowrap;
        min-width: 125px;
    }

    .agenda-image {
        width: 65px;
        height: 48px;
        object-fit: cover;
        border-radius: 6px;
    }

    .badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .badge-publikasi {
        background: #dcfce7;
        color: #15803d;
    }

    .badge-draft {
        background: #fff4df;
        color: #d97706;
    }

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .action-buttons form {
        margin: 0;
    }

    .btn-edit,
    .btn-delete {
        width: 35px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        text-decoration: none;
        font-size: 13px;
        transition: 0.2s;
    }

    .btn-edit {
        background: #e0e7ff;
        color: #3045c5;
    }

    .btn-edit:hover {
        background: #c7d2fe;
        color: #243783;
    }

    .btn-delete {
        background: #fee2e2;
        color: #dc2626;
    }

    .btn-delete:hover {
        background: #fecaca;
        color: #b91c1c;
    }

    .empty-state {
        text-align: center;
        padding: 35px;
        color: #8791a3;
    }

    .empty-state i {
        display: block;
        margin-bottom: 10px;
    }

    .empty-state p {
        margin: 0;
    }

    @media (max-width: 768px) {
        .page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .content-card {
            padding: 15px;
        }
    }
</style>
@endpush

@section('content')

<div class="page-header">
    <div>
        <h1>Kelola Agenda</h1>
        <p>Kelola jadwal kegiatan Pemerintah Kota Padangsidimpuan.</p>
    </div>

    <a href="{{ route('admin.agenda.create') }}" class="btn-add">
        <i class="bi bi-plus-lg"></i>
        Tambah Agenda
    </a>
</div>

@if(session('success'))
    <div class="alert-success">
        <i class="bi bi-check-circle"></i>
        {{ session('success') }}
    </div>
@endif

<div class="content-card">

    <table class="agenda-table">
        <thead>
            <tr>
                <th>No.</th>
                <th>Gambar</th>
                <th>Judul Agenda</th>
                <th>Tanggal</th>
                <th>Lokasi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($agendas as $agenda)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        @if($agenda->gambar)
                            <img
                                src="{{ asset('storage/' . $agenda->gambar) }}"
                                class="agenda-image"
                                alt="{{ $agenda->judul }}"
                            >
                        @else
                            -
                        @endif
                    </td>

                    <td>{{ $agenda->judul }}</td>

                    <td>
                        {{ $agenda->tanggal_mulai->format('d-m-Y') }}
                    </td>

                    <td>{{ $agenda->lokasi }}</td>

                    <td>
                        <span class="badge badge-{{ $agenda->status }}">
                            {{ ucfirst($agenda->status) }}
                        </span>
                    </td>

                    <td>
                        <div class="action-buttons">

                            <a
                                href="{{ route('admin.agenda.edit', $agenda) }}"
                                class="btn-edit"
                                title="Edit Agenda"
                            >
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form
                                action="{{ route('admin.agenda.destroy', $agenda) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus agenda ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn-delete"
                                    title="Hapus Agenda"
                                >
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="bi bi-calendar-event" style="font-size:35px;"></i>
                            <p>Belum ada agenda kegiatan.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection