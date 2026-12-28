@extends('admin.layouts.app')

@section('title', 'Data OPD')

@section('content')

<style>
    .opd-page {
        width: 100%;
    }

    .opd-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .opd-header h2 {
        font-size: 24px;
        font-weight: 700;
        color: #26334d;
        margin-bottom: 7px;
    }

    .opd-header p {
        color: #78859d;
        font-size: 14px;
        margin: 0;
    }

    .opd-btn-add {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 11px 17px;
        background: #3045c5;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-size: 14px;
        border: none;
        transition: 0.2s;
        white-space: nowrap;
    }

    .opd-btn-add:hover {
        background: #243783;
        color: white;
    }

    .opd-alert {
        background: #e8f8ef;
        color: #15803d;
        padding: 13px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .opd-table-card {
        background: white;
        padding: 25px;
        border-radius: 13px;
        border: 1px solid #e4e9f2;
        overflow-x: auto;
    }

    .opd-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .opd-table th,
    .opd-table td {
        padding: 15px 12px;
        text-align: left;
        border-bottom: 1px solid #edf0f5;
        font-size: 14px;
        vertical-align: middle;
    }

    .opd-table th {
        background: #f8f9fc;
        color: #526079;
        font-weight: 600;
    }

    .opd-table td {
        color: #26334d;
    }

    .opd-table tbody tr:hover {
        background: #fafbff;
    }

    .opd-icon {
        width: 45px;
        height: 45px;
        object-fit: contain;
        border-radius: 8px;
    }

    .opd-default-icon {
        font-size: 28px;
        color: #243783;
    }

    .opd-status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .opd-status.aktif {
        background: #dcfce7;
        color: #15803d;
    }

    .opd-status.nonaktif {
        background: #fee2e2;
        color: #dc2626;
    }

    .opd-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .opd-btn-action {
        width: 35px;
        height: 32px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        border: none;
        border-radius: 6px;
        text-decoration: none;
        cursor: pointer;
        font-size: 13px;
        transition: 0.2s;
    }

    .opd-btn-edit {
        background: #e0e7ff;
        color: #3045c5;
    }

    .opd-btn-edit:hover {
        background: #c7d2fe;
        color: #243783;
    }

    .opd-btn-delete {
        background: #fee2e2;
        color: #dc2626;
    }

    .opd-btn-delete:hover {
        background: #fecaca;
        color: #b91c1c;
    }

    .opd-empty {
        text-align: center !important;
        padding: 40px 20px !important;
        color: #78859d !important;
    }

    .opd-empty i {
        font-size: 35px;
        display: block;
        margin-bottom: 10px;
    }

    .opd-pagination {
        margin-top: 20px;
    }

    .opd-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    @media (max-width: 600px) {
        .opd-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .opd-table-card {
            padding: 15px;
        }
    }
</style>

<div class="opd-page">

    <div class="opd-header">
        <div>
            <h2>Data OPD</h2>
            <p>Kelola data Organisasi Perangkat Daerah Kota Padangsidimpuan.</p>
        </div>

        <a href="{{ route('admin.opd.create') }}" class="opd-btn-add">
            <i class="bi bi-plus-lg"></i>
            Tambah OPD
        </a>
    </div>

    @if(session('success'))
        <div class="opd-alert">
            <i class="bi bi-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="opd-table-card">

        <table class="opd-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Ikon</th>
                    <th>Nama OPD</th>
                    <th>Website</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($opds as $opd)
                    <tr>
                        <td>
                            {{ $loop->iteration + $opds->firstItem() - 1 }}
                        </td>

                        <td>
                            @if($opd->ikon)
                                <img
                                    src="{{ asset('storage/' . $opd->ikon) }}"
                                    class="opd-icon"
                                    alt="{{ $opd->nama_opd }}"
                                >
                            @else
                                <i class="bi bi-building opd-default-icon"></i>
                            @endif
                        </td>

                        <td>
                            <strong>{{ $opd->nama_opd }}</strong>
                        </td>

                        <td>
                            @if($opd->website)
                                <a
                                    href="{{ $opd->website }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    Kunjungi Website
                                </a>
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            <span class="opd-status {{ $opd->status }}">
                                {{ ucfirst($opd->status) }}
                            </span>
                        </td>

                        <td>
                            <div class="opd-actions">

                                <a
                                    href="{{ route('admin.opd.edit', $opd->id) }}"
                                    class="opd-btn-action opd-btn-edit"
                                    title="Edit OPD"
                                >
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form
                                    action="{{ route('admin.opd.destroy', $opd->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data OPD ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="opd-btn-action opd-btn-delete"
                                        title="Hapus OPD"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="opd-empty">
                            <i class="bi bi-building"></i>
                            <p>Belum ada data OPD.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="opd-pagination">
            {{ $opds->links() }}
        </div>

    </div>

</div>

@endsection