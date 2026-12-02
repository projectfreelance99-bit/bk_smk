@extends('layouts.app')

@section('content')

@php
    $pelanggaranRoutePrefix = auth()->user()->role === 'admin' ? 'admin.pelanggaran' : 'guru_bk.pelanggaran';
    $pelanggaranUrlPrefix = auth()->user()->role === 'admin' ? '/admin/pelanggaran' : '/guru-bk/pelanggaran';
@endphp

<style>
#swPage {
    --sw-teal-1: #0d5c63;
    --sw-teal-2: #14a0ab;
    --sw-teal-soft: #e5f7f8;
    --sw-teal-text: #0d5c63;
    --sw-gold: #ffb703;
    --sw-gold-soft: #fff4d6;
    --sw-gold-text: #8a5b00;
    --sw-pink: #ff006e;
    --sw-border: #e6eef1;
    --sw-text: #1a2a3a;
    --sw-text-muted: #7a8399;
    --sw-text-subtle: #a8b2c1;
    --sw-shadow-card: 0 2px 12px rgba(13,92,99,.08);
    --sw-radius: 20px;
    --sw-radius-sm: 12px;
    padding: 4px 0 24px;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    color: var(--sw-text);
}

#swPage .sw-breadcrumb {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #fff;
    border: 1px solid var(--sw-border);
    border-radius: 12px;
    padding: 8px 16px 8px 8px;
    margin-bottom: 20px;
    font-size: .85rem;
    box-shadow: var(--sw-shadow-card);
}

#swPage .sw-bc-home {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: var(--sw-teal-soft);
    color: var(--sw-teal-2);
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

#swPage .sw-bc-text {
    color: var(--sw-text-muted);
    font-weight: 500;
    text-decoration: none;
}

#swPage .sw-bc-sep {
    color: var(--sw-text-subtle);
    font-size: .75rem;
}

#swPage .sw-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 24px;
}

#swPage .sw-head h1 {
    font-size: 2rem;
    font-weight: 700;
    letter-spacing: -.02em;
    color: var(--sw-text);
    margin: 0;
}

#swPage .sw-btn-teal {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    height: 46px;
    padding: 0 22px;
    background: linear-gradient(135deg, var(--sw-teal-1), var(--sw-teal-2));
    color: #fff;
    border: none;
    border-radius: 12px;
    font-size: .875rem;
    font-weight: 700;
    letter-spacing: .03em;
    text-transform: uppercase;
    cursor: pointer;
    transition: all .18s ease;
    text-decoration: none;
    white-space: nowrap;
    box-shadow: 0 8px 20px rgba(20,160,171,.25);
}

#swPage .sw-btn-teal:hover {
    transform: translateY(-1px);
    box-shadow: 0 12px 24px rgba(20,160,171,.35);
    color: #fff;
}

#swPage .sw-info-card {
    display: flex;
    align-items: flex-start;
    gap: 18px;
    background: #fff;
    border: 1px solid var(--sw-border);
    border-left: 4px solid var(--sw-teal-2);
    border-radius: var(--sw-radius);
    padding: 22px 26px;
    margin-bottom: 24px;
    box-shadow: var(--sw-shadow-card);
}

#swPage .sw-info-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: linear-gradient(135deg, var(--sw-teal-1), var(--sw-teal-2));
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
}

#swPage .sw-info-body {
    flex: 1;
}

#swPage .sw-info-body h3 {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--sw-text);
    margin: 0 0 12px 0;
}

#swPage .sw-info-stats {
    display: flex;
    align-items: center;
    gap: 32px;
    flex-wrap: wrap;
}

#swPage .sw-stat {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-size: .875rem;
    color: var(--sw-text-muted);
}

#swPage .sw-stat .sw-ic-check {
    color: #06d6a0;
    font-size: 1.05rem;
}

#swPage .sw-stat .sw-ic-warn {
    color: var(--sw-pink);
    font-size: 1.05rem;
}

#swPage .sw-filter-bar {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 22px;
}

#swPage .sw-filter-select {
    height: 48px;
    padding: 0 42px 0 18px;
    background: #fff;
    border: 1px solid var(--sw-border);
    border-radius: 12px;
    font-size: .875rem;
    color: var(--sw-text);
    min-width: 180px;
    cursor: pointer;
    outline: none;
    transition: all .15s ease;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%237a8399' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 16px center;
    box-shadow: var(--sw-shadow-card);
}

#swPage .sw-filter-select:focus {
    border-color: var(--sw-teal-2);
    box-shadow: 0 0 0 4px rgba(20,160,171,.12);
}

#swPage .sw-filter-search {
    position: relative;
    flex: 1 1 260px;
    min-width: 220px;
    max-width: 480px;
}

#swPage .sw-filter-search > i {
    position: absolute;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--sw-text-subtle);
    font-size: .95rem;
    pointer-events: none;
}

#swPage .sw-filter-search input {
    width: 100%;
    height: 48px;
    padding: 0 16px 0 46px;
    background: #fff;
    border: 1px solid var(--sw-border);
    border-radius: 12px;
    font-size: .875rem;
    color: var(--sw-text);
    outline: none;
    transition: all .15s ease;
    box-sizing: border-box;
    box-shadow: var(--sw-shadow-card);
}

#swPage .sw-filter-search input:focus {
    border-color: var(--sw-teal-2);
    box-shadow: 0 0 0 4px rgba(20,160,171,.12);
}

#swPage .sw-filter-reset {
    height: 48px;
    padding: 0 18px;
    background: #fff;
    border: 1px solid var(--sw-border);
    border-radius: 12px;
    color: var(--sw-text-muted);
    font-size: .875rem;
    font-weight: 500;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all .15s ease;
    box-shadow: var(--sw-shadow-card);
}

#swPage .sw-filter-reset:hover {
    background: var(--sw-teal-soft);
    color: var(--sw-teal-text);
    border-color: rgba(20,160,171,.3);
}

#swPage .sw-tahun {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    margin-left: auto;
    font-size: .875rem;
    color: var(--sw-text);
    font-weight: 500;
}

#swPage .sw-tahun-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, var(--sw-teal-1), var(--sw-teal-2));
    color: #fff;
    padding: 10px 18px;
    border-radius: 12px;
    font-weight: 600;
    font-size: .875rem;
    box-shadow: 0 6px 16px rgba(20,160,171,.25);
}

#swPage .sw-tahun-pill i {
    color: #fae8b0;
}

#swPage .sw-table-wrap {
    background: #fff;
    border: 1px solid var(--sw-border);
    border-radius: var(--sw-radius);
    overflow: hidden;
    box-shadow: var(--sw-shadow-card);
}

#swPage table.sw-table {
    width: 100% !important;
    border-collapse: collapse !important;
    margin: 0 !important;
}

#swPage table.sw-table thead th {
    text-align: left;
    font-size: .72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .05em;
    color: var(--sw-text-muted);
    background: #f8fcfd;
    padding: 16px 18px !important;
    border: none !important;
    border-bottom: 1px solid var(--sw-border) !important;
    white-space: nowrap;
}

#swPage table.sw-table tbody td {
    padding: 16px 18px !important;
    font-size: .875rem;
    color: var(--sw-text);
    border: none !important;
    border-bottom: 1px solid #f0f5f7 !important;
    vertical-align: middle;
    background: transparent;
}

#swPage table.sw-table tbody tr:hover {
    background: #f8fcfd !important;
}

#swPage .sw-check {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--sw-teal-1), var(--sw-teal-2));
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: .65rem;
    box-shadow: 0 4px 10px rgba(20,160,171,.3);
}

#swPage .sw-row-no {
    display: inline-flex;
    align-items: center;
    color: var(--sw-text);
    font-size: .875rem;
    font-weight: 600;
}

#swPage .sw-row-no::after {
    content: ".";
    color: var(--sw-text-muted);
}

#swPage .sw-name {
    font-weight: 600;
    color: var(--sw-text);
    text-transform: uppercase;
    font-size: .8rem;
    letter-spacing: .02em;
}

#swPage .sw-subtext {
    font-size: .78rem;
    color: var(--sw-text-muted);
    margin-top: 3px;
}

#swPage .sw-badge-soft,
#swPage .sw-badge-poin,
#swPage .sw-badge-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 10px;
    font-size: .78rem;
    font-weight: 600;
    white-space: nowrap;
    line-height: 1.3;
}

#swPage .sw-badge-soft {
    background: var(--sw-gold-soft);
    color: var(--sw-gold-text);
}

#swPage .sw-badge-poin {
    background: #fef2f2;
    color: #991b1b;
}

#swPage .sw-status-immediate {
    background: #fff7ed;
    color: #c2410c;
}

#swPage .sw-status-delayed {
    background: #eff6ff;
    color: #1d4ed8;
}

#swPage .sw-status-sent {
    background: var(--sw-teal-soft);
    color: var(--sw-teal-text);
}

#swPage .sw-status-null {
    background: #f1f5f9;
    color: #64748b;
}

#swPage .sw-action-wrap {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 8px;
}

#swPage .sw-btn-ubah,
#swPage .sw-btn-delete {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 40px;
    padding: 0 14px;
    border-radius: 10px;
    font-size: .78rem;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: all .18s ease;
    white-space: nowrap;
}

#swPage .sw-btn-ubah {
    background: linear-gradient(135deg, var(--sw-teal-1), var(--sw-teal-2));
    color: #fff;
    border: none;
    box-shadow: 0 6px 14px rgba(20,160,171,.25);
}

#swPage .sw-btn-ubah:hover {
    transform: translateY(-1px);
    box-shadow: 0 10px 20px rgba(20,160,171,.35);
    color: #fff;
}

#swPage .sw-btn-delete {
    background: #fff;
    color: #dc2626;
    border: 1px solid rgba(220,38,38,.2);
}

#swPage .sw-btn-delete:hover {
    background: #fef2f2;
    color: #991b1b;
    transform: translateY(-1px);
}

#swPage .dataTables_wrapper {
    padding: 18px 20px;
}

#swPage .dataTables_wrapper .dataTables_length,
#swPage .dataTables_wrapper .dataTables_info {
    font-size: .82rem;
    color: var(--sw-text-muted);
}

#swPage .dataTables_wrapper .dataTables_length select {
    height: 34px;
    border-radius: 8px;
    border: 1px solid var(--sw-border);
    font-size: .82rem;
    padding: 0 10px;
    margin: 0 4px;
}

#swPage .dataTables_wrapper .pagination {
    margin: 0;
    gap: 4px;
}

#swPage .dataTables_wrapper .pagination .page-link {
    border: 1px solid var(--sw-border);
    border-radius: 8px !important;
    color: var(--sw-text-muted);
    font-size: .8rem;
    padding: 6px 12px;
    background: #fff;
}

#swPage .dataTables_wrapper .pagination .page-item.active .page-link {
    background: linear-gradient(135deg, var(--sw-teal-1), var(--sw-teal-2));
    border-color: var(--sw-teal-2);
    color: #fff;
}

#swPage .dataTables_wrapper .dataTables_filter {
    display: none;
}

#swPage .sw-alert {
    border: 1px solid;
    border-radius: var(--sw-radius-sm);
    padding: 14px 18px;
    font-size: .875rem;
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
}

#swPage .sw-alert-success {
    background: var(--sw-teal-soft);
    border-color: rgba(20,160,171,.25);
    color: var(--sw-teal-text);
}

#swPage .sw-alert-danger {
    background: #fef2f2;
    border-color: rgba(220,38,38,.2);
    color: #991b1b;
}

.sw-modal-modern .modal-content {
    border: 1px solid #e6eef1;
    border-radius: 20px;
    box-shadow: 0 20px 50px rgba(13,92,99,.18);
    overflow: hidden;
}

.sw-modal-modern .modal-header {
    padding: 20px 24px;
    border-bottom: 1px solid #e6eef1;
    background: #fff;
}

.sw-modal-modern .modal-title {
    font-size: 1rem;
    font-weight: 700;
    color: #1a2a3a;
    display: flex;
    align-items: center;
    gap: 10px;
}

.sw-modal-modern .modal-title i {
    color: #14a0ab;
}

.sw-modal-modern .modal-body {
    padding: 26px 24px;
}

.sw-modal-modern .modal-footer {
    padding: 16px 24px;
    border-top: 1px solid #e6eef1;
    background: #f8fcfd;
}

.sw-modal-modern .form-label {
    font-size: .82rem;
    font-weight: 600;
    color: #1a2a3a;
    margin-bottom: 6px;
    display: block;
}

.sw-modal-modern .form-control,
.sw-modal-modern .form-select {
    min-height: 46px;
    border-radius: 12px;
    border: 1px solid #e6eef1;
    font-size: .875rem;
    padding: 0 14px;
    background: #fff;
    width: 100%;
}

.sw-modal-modern textarea.form-control {
    padding-top: 12px;
    min-height: 110px;
}

.sw-modal-modern .form-control:focus,
.sw-modal-modern .form-select:focus {
    border-color: #14a0ab;
    box-shadow: 0 0 0 4px rgba(20,160,171,.12);
    outline: none;
}

.sw-modal-modern .sw-btn-teal {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    height: 46px;
    padding: 0 24px;
    background: linear-gradient(135deg, #0d5c63, #14a0ab);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-size: .85rem;
    font-weight: 700;
    cursor: pointer;
    transition: all .18s ease;
    box-shadow: 0 8px 20px rgba(20,160,171,.25);
}

.sw-modal-modern .sw-btn-ghost {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    height: 46px;
    padding: 0 22px;
    background: #fff;
    color: #7a8399;
    border: 1px solid #e6eef1;
    border-radius: 12px;
    font-size: .85rem;
    font-weight: 600;
    cursor: pointer;
}

.sw-modal-modern .sw-alert {
    border: 1px solid rgba(220,38,38,.2);
    background: #fef2f2;
    color: #991b1b;
    border-radius: 10px;
    padding: 14px 16px;
    font-size: .875rem;
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 16px;
}

@media (max-width: 768px) {
    #swPage .sw-head h1 {
        font-size: 1.5rem;
    }

    #swPage .sw-tahun {
        margin-left: 0;
        width: 100%;
        justify-content: space-between;
    }

    #swPage .sw-info-stats {
        gap: 14px;
        flex-direction: column;
        align-items: flex-start;
    }

    #swPage .sw-action-wrap {
        justify-content: flex-start;
        flex-wrap: wrap;
    }
}
</style>

<div id="swPage">

    <div class="sw-breadcrumb">
        <span class="sw-bc-home">
            <i class="fa fa-home"></i>
        </span>

        <a href="{{ route('admin.dashboard') }}" class="sw-bc-text">
            Dashboard
        </a>

        <span class="sw-bc-sep">›</span>

        <span class="sw-bc-text">Pelanggaran</span>

        <span class="sw-bc-sep">›</span>

        <span class="sw-bc-text">Daftar Pelanggaran</span>
    </div>

    <div class="sw-head">
        <h1>Daftar Pelanggaran</h1>

        <button type="button"
                class="sw-btn-teal"
                data-bs-toggle="modal"
                data-bs-target="#modalTambahPelanggaran">

            <i class="fa fa-plus"></i>
            Tambah

        </button>
    </div>

    @if(session('success'))
        <div class="sw-alert sw-alert-success alert-dismissible fade show" role="alert">
            <i class="fa fa-check-circle"></i>

            <div class="flex-grow-1">
                {{ session('success') }}
            </div>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="sw-alert sw-alert-danger alert-dismissible fade show" role="alert">
            <i class="fa fa-exclamation-circle"></i>

            <div class="flex-grow-1">
                {{ session('error') }}
            </div>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>
        </div>
    @endif

    <div class="sw-info-card">
        <div class="sw-info-icon">
            <i class="fa fa-info"></i>
        </div>

        <div class="sw-info-body">
            <h3>Info</h3>

            <div class="sw-info-stats">
                <div class="sw-stat">
                    <i class="fa fa-check-circle sw-ic-check"></i>
                    <span>Data pelanggaran digunakan untuk mencatat pelanggaran siswa dan poin pelanggaran.</span>
                </div>

                <div class="sw-stat">
                    <i class="fa fa-exclamation-circle sw-ic-warn"></i>
                    <span>Setiap pelanggaran dapat dipakai sebagai dasar notifikasi WhatsApp ke orang tua.</span>
                </div>
            </div>
        </div>
    </div>

    <div class="sw-filter-bar">

        <select class="sw-filter-select" id="swFilterKelas">
            <option value="">Semua Kelas</option>

            @foreach(($kelas ?? []) as $itemKelas)
                <option value="{{ trim(($itemKelas->tingkat ?? '') . ' ' . ($itemKelas->nama_kelas ?? '') . ' ' . ($itemKelas->jurusan ?? '')) }}">
                    {{ $itemKelas->tingkat ?? '' }}
                    {{ $itemKelas->nama_kelas ?? '' }}
                    {{ $itemKelas->jurusan ?? '' }}
                </option>
            @endforeach
        </select>

        <select class="sw-filter-select" id="swFilterStatus">
            <option value="">Semua Status</option>
            <option value="Segera">Segera</option>
            <option value="Terjadwal">Terjadwal</option>
            <option value="Terkirim">Terkirim</option>
        </select>

        <div class="sw-filter-search">
            <i class="fa fa-search"></i>

            <input type="text"
                   id="swFilterKeyword"
                   placeholder="Cari siswa / jenis pelanggaran">
        </div>

        <button type="button"
                class="sw-filter-reset"
                id="swResetFilter"
                title="Reset filter">

            <i class="fa fa-redo"></i>
            Reset

        </button>

        <div class="sw-tahun">
            <span>Tahun Ajaran</span>

            <span class="sw-tahun-pill">
                <i class="fa fa-calendar"></i>
                {{ date('Y') }}/{{ date('Y') + 1 }}
            </span>
        </div>
    </div>

    <div class="sw-table-wrap">
        <table id="swTable" class="sw-table">
            <thead>
                <tr>
                    <th style="width:60px;">No</th>
                    <th style="width:50px;"></th>
                    <th>Siswa</th>
                    <th>Kelas</th>
                    <th>Jenis Pelanggaran</th>
                    <th>Tanggal</th>
                    <th>Poin</th>
                    <th>Status</th>
                    <th style="width:170px; text-align:right;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($pelanggaran as $item)
                    @php
                        $kelasLabel = $item->siswa && $item->siswa->kelas
                            ? trim(($item->siswa->kelas->tingkat ?? '') . ' ' . ($item->siswa->kelas->nama_kelas ?? '') . ' ' . ($item->siswa->kelas->jurusan ?? ''))
                            : '';

                        $statusLabel = match($item->status_notifikasi) {
                            'immediate' => 'Segera',
                            'delayed' => 'Terjadwal',
                            'sent' => 'Terkirim',
                            default => 'Belum Ada'
                        };

                        $statusClass = match($item->status_notifikasi) {
                            'immediate' => 'sw-status-immediate',
                            'delayed' => 'sw-status-delayed',
                            'sent' => 'sw-status-sent',
                            default => 'sw-status-null'
                        };
                    @endphp

                    <tr>
                        <td>
                            <span class="sw-row-no">{{ ($dataTableStart ?? 0) + $loop->iteration }}</span>
                        </td>

                        <td>
                            <span class="sw-check">
                                <i class="fa fa-check"></i>
                            </span>
                        </td>

                        <td>
                            <div class="sw-name">
                                {{ $item->siswa->nama_siswa ?? '-' }}
                            </div>

                            <div class="sw-subtext">
                                {{ $item->siswa->no_ortu ?? '-' }}
                            </div>
                        </td>

                        <td>
                            @if($kelasLabel)
                                <span class="sw-badge-soft">
                                    <i class="fa fa-school"></i>
                                    {{ $kelasLabel }}
                                </span>
                            @else
                                <span class="sw-badge-status sw-status-null">—</span>
                            @endif
                        </td>

                        <td>
                            <div class="sw-name">
                                {{ $item->jenisPelanggaran->nama_pelanggaran ?? '-' }}
                            </div>

                            <div class="sw-subtext">
                                {{ $item->jenisPelanggaran->kategori ?? '-' }}
                            </div>
                        </td>

                        <td>
                            {{ !empty($item->tanggal) ? \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') : '-' }}
                        </td>

                        <td>
                            <span class="sw-badge-poin">
                                <i class="fa fa-exclamation-triangle"></i>
                                {{ $item->poin ?? 0 }} poin
                            </span>
                        </td>

                        <td>
                            <span class="sw-badge-status {{ $statusClass }}">
                                <i class="fa fa-bell"></i>
                                {{ $statusLabel }}
                            </span>
                        </td>

                        <td style="text-align:right;">
                            <div class="sw-action-wrap">

                                <button type="button"
                                        class="sw-btn-ubah btnEditPelanggaran"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditPelanggaran"
                                        data-id="{{ $item->id_pelanggaran }}"
                                        data-siswa="{{ $item->id_siswa }}"
                                        data-jenis="{{ $item->id_jenis_pelanggaran }}"
                                        data-tanggal="{{ $item->tanggal }}"
                                        data-poin="{{ $item->poin }}"
                                        data-catatan="{{ $item->catatan }}"
                                        data-status="{{ $item->status_notifikasi }}"
                                        data-jadwal="{{ $item->jadwal_kirim }}">

                                    <i class="fa fa-edit"></i>
                                    Ubah

                                </button>

                                <form action="{{ route($pelanggaranRoutePrefix.'.delete', $item->id_pelanggaran) }}"
                                      method="POST"
                                      style="display:inline;"
                                      data-confirm-message="Data pelanggaran yang dihapus tidak dapat dikembalikan.">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="sw-btn-delete">
                                        <i class="fa fa-trash"></i>
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>


<div class="modal fade sw-modal-modern"
     id="modalTambahPelanggaran"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form action="{{ route($pelanggaranRoutePrefix.'.store') }}" method="POST">
                @csrf

                <input type="hidden" name="_modal" value="tambah">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fa fa-exclamation-triangle"></i>
                        Tambah Pelanggaran Siswa
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                    </button>
                </div>

                <div class="modal-body">

                    @if($errors->any() && old('_modal') === 'tambah')
                        <div class="sw-alert">
                            <i class="fa fa-exclamation-triangle"></i>
                            <div>Data belum valid. Periksa kembali form tambah pelanggaran.</div>
                        </div>
                    @endif

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="id_siswa" class="form-label">
                                Siswa <span class="text-danger">*</span>
                            </label>

                            <select name="id_siswa"
                                    id="id_siswa"
                                    class="form-select @error('id_siswa') {{ old('_modal') === 'tambah' ? 'is-invalid' : '' }} @enderror"
                                    required>

                                <option value="">Pilih siswa</option>

                                @foreach(($siswa ?? []) as $itemSiswa)
                                    @php
                                        $kelasSiswa = $itemSiswa->kelas
                                            ? trim(($itemSiswa->kelas->tingkat ?? '') . ' ' . ($itemSiswa->kelas->nama_kelas ?? '') . ' ' . ($itemSiswa->kelas->jurusan ?? ''))
                                            : '';
                                    @endphp

                                    <option value="{{ $itemSiswa->id_siswa }}"
                                        {{ old('_modal') === 'tambah' && old('id_siswa') == $itemSiswa->id_siswa ? 'selected' : '' }}>

                                        {{ $itemSiswa->nama_siswa ?? '-' }}
                                        {{ $kelasSiswa ? ' - ' . $kelasSiswa : '' }}

                                    </option>
                                @endforeach
                            </select>

                            @if(old('_modal') === 'tambah')
                                @error('id_siswa')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="id_jenis_pelanggaran" class="form-label">
                                Jenis Pelanggaran <span class="text-danger">*</span>
                            </label>

                            <select name="id_jenis_pelanggaran"
                                    id="id_jenis_pelanggaran"
                                    class="form-select @error('id_jenis_pelanggaran') {{ old('_modal') === 'tambah' ? 'is-invalid' : '' }} @enderror"
                                    required>

                                <option value="">Pilih pelanggaran</option>

                                @foreach(($jenisPelanggaran ?? []) as $jenis)
                                    <option value="{{ $jenis->id }}"
                                            data-poin="{{ $jenis->poin ?? 0 }}"
                                        {{ old('_modal') === 'tambah' && old('id_jenis_pelanggaran') == $jenis->id ? 'selected' : '' }}>
                                        {{ $jenis->nama_pelanggaran ?? '-' }} - {{ $jenis->poin ?? 0 }} poin
                                    </option>
                                @endforeach
                            </select>

                            @if(old('_modal') === 'tambah')
                                @error('id_jenis_pelanggaran')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="tanggal" class="form-label">
                                Tanggal <span class="text-danger">*</span>
                            </label>

                            <input type="date"
                                   name="tanggal"
                                   id="tanggal"
                                   class="form-control @error('tanggal') {{ old('_modal') === 'tambah' ? 'is-invalid' : '' }} @enderror"
                                   value="{{ old('_modal') === 'tambah' ? old('tanggal') : date('Y-m-d') }}"
                                   required>

                            @if(old('_modal') === 'tambah')
                                @error('tanggal')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="poin" class="form-label">
                                Poin
                            </label>

                            <input type="number"
                                   name="poin"
                                   id="poin"
                                   class="form-control @error('poin') {{ old('_modal') === 'tambah' ? 'is-invalid' : '' }} @enderror"
                                   value="{{ old('_modal') === 'tambah' ? old('poin') : '' }}"
                                   min="0"
                                   placeholder="Otomatis mengikuti jenis pelanggaran">

                            @if(old('_modal') === 'tambah')
                                @error('poin')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-12">
                            <label for="catatan" class="form-label">
                                Catatan
                            </label>

                            <textarea name="catatan"
                                      id="catatan"
                                      class="form-control @error('catatan') {{ old('_modal') === 'tambah' ? 'is-invalid' : '' }} @enderror"
                                      placeholder="Masukkan catatan pelanggaran">{{ old('_modal') === 'tambah' ? old('catatan') : '' }}</textarea>

                            @if(old('_modal') === 'tambah')
                                @error('catatan')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="sw-btn-ghost"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="sw-btn-teal">
                        <i class="fa fa-save"></i>
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


<div class="modal fade sw-modal-modern"
     id="modalEditPelanggaran"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form id="formEditPelanggaran" method="POST">
                @csrf
                @method('PUT')

                <input type="hidden" name="_modal" value="edit">
                <input type="hidden" name="id_pelanggaran" id="edit_id_pelanggaran" value="{{ old('id_pelanggaran') }}">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fa fa-edit"></i>
                        Edit Pelanggaran Siswa
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                    </button>
                </div>

                <div class="modal-body">

                    @if($errors->any() && old('_modal') === 'edit')
                        <div class="sw-alert">
                            <i class="fa fa-exclamation-triangle"></i>
                            <div>Data belum valid. Periksa kembali form edit pelanggaran.</div>
                        </div>
                    @endif

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="edit_id_siswa" class="form-label">
                                Siswa <span class="text-danger">*</span>
                            </label>

                            <select name="id_siswa"
                                    id="edit_id_siswa"
                                    class="form-select @error('id_siswa') {{ old('_modal') === 'edit' ? 'is-invalid' : '' }} @enderror"
                                    required>

                                <option value="">Pilih siswa</option>

                                @foreach(($siswa ?? []) as $itemSiswa)
                                    @php
                                        $kelasSiswa = $itemSiswa->kelas
                                            ? trim(($itemSiswa->kelas->tingkat ?? '') . ' ' . ($itemSiswa->kelas->nama_kelas ?? '') . ' ' . ($itemSiswa->kelas->jurusan ?? ''))
                                            : '';
                                    @endphp

                                    <option value="{{ $itemSiswa->id_siswa }}">
                                        {{ $itemSiswa->nama_siswa ?? '-' }}
                                        {{ $kelasSiswa ? ' - ' . $kelasSiswa : '' }}
                                    </option>
                                @endforeach
                            </select>

                            @if(old('_modal') === 'edit')
                                @error('id_siswa')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="edit_id_jenis_pelanggaran" class="form-label">
                                Jenis Pelanggaran <span class="text-danger">*</span>
                            </label>

                            <select name="id_jenis_pelanggaran"
                                    id="edit_id_jenis_pelanggaran"
                                    class="form-select @error('id_jenis_pelanggaran') {{ old('_modal') === 'edit' ? 'is-invalid' : '' }} @enderror"
                                    required>

                                <option value="">Pilih pelanggaran</option>

                                @foreach(($jenisPelanggaran ?? []) as $jenis)
                                    <option value="{{ $jenis->id }}"
                                            data-poin="{{ $jenis->poin ?? 0 }}">
                                        {{ $jenis->nama_pelanggaran ?? '-' }} - {{ $jenis->poin ?? 0 }} poin
                                    </option>
                                @endforeach
                            </select>

                            @if(old('_modal') === 'edit')
                                @error('id_jenis_pelanggaran')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="edit_tanggal" class="form-label">
                                Tanggal <span class="text-danger">*</span>
                            </label>

                            <input type="date"
                                   name="tanggal"
                                   id="edit_tanggal"
                                   class="form-control @error('tanggal') {{ old('_modal') === 'edit' ? 'is-invalid' : '' }} @enderror"
                                   required>

                            @if(old('_modal') === 'edit')
                                @error('tanggal')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="edit_poin" class="form-label">
                                Poin
                            </label>

                            <input type="number"
                                   name="poin"
                                   id="edit_poin"
                                   class="form-control @error('poin') {{ old('_modal') === 'edit' ? 'is-invalid' : '' }} @enderror"
                                   min="0"
                                   placeholder="Poin pelanggaran">

                            @if(old('_modal') === 'edit')
                                @error('poin')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="edit_status_notifikasi" class="form-label">
                                Status Notifikasi
                            </label>

                            <select name="status_notifikasi"
                                    id="edit_status_notifikasi"
                                    class="form-select">

                                <option value="immediate">Segera</option>
                                <option value="delayed">Terjadwal</option>
                                <option value="sent">Terkirim</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="edit_jadwal_kirim" class="form-label">
                                Jadwal Kirim
                            </label>

                            <input type="datetime-local"
                                   name="jadwal_kirim"
                                   id="edit_jadwal_kirim"
                                   class="form-control">
                        </div>

                        <div class="col-md-12">
                            <label for="edit_catatan" class="form-label">
                                Catatan
                            </label>

                            <textarea name="catatan"
                                      id="edit_catatan"
                                      class="form-control"
                                      placeholder="Masukkan catatan pelanggaran"></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="sw-btn-ghost"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="sw-btn-teal">
                        <i class="fa fa-save"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection

@push('scripts')

<script>
    $(document).ready(function () {

        var table = $('#swTable').DataTable({
            processing: true,
            serverSide: true,
            deferRender: true,
            ajax: window.serverSideDataTableAjax(@json(url()->current()), '#swTable'),
            autoWidth: false,
            language: {
                lengthMenu: "_MENU_ / halaman",
                info: "_START_–_END_ dari _TOTAL_",
                infoEmpty: "0 data",
                infoFiltered: "(dari _MAX_)",
                zeroRecords: "Data tidak ditemukan",
                paginate: {
                    previous: "‹",
                    next: "›"
                }
            },
            dom:
                "<'row align-items-center mb-2'<'col-sm-6'l><'col-sm-6'f>>" +
                "<'row'<'col-12'tr>>" +
                "<'row mt-3 align-items-center'<'col-sm-5'i><'col-sm-7'p>>",
            columnDefs: [
                {
                    orderable: false,
                    targets: [1, 8]
                },
                {
                    searchable: false,
                    targets: [0, 1, 8]
                }
            ]
        });

        var $input = $('#swFilterKeyword');

        function applyFilter() {
            var keyword = $input.val();
            var kelas = $('#swFilterKelas').val();
            var status = $('#swFilterStatus').val();

            table.search('');
            table.columns().search('');

            table.search(keyword);

            if (kelas) {
                table.column(3).search(kelas, true, false);
            }

            if (status) {
                table.column(7).search(status, true, false);
            }

            table.draw();
        }

        $input.on('input', applyFilter);
        $('#swFilterKelas, #swFilterStatus').on('change', applyFilter);

        $('#swResetFilter').on('click', function () {
            $input.val('');
            $('#swFilterKelas').val('');
            $('#swFilterStatus').val('');

            table.search('');
            table.columns().search('');
            table.draw();
        });

        $('#id_jenis_pelanggaran').on('change', function () {
            var poin = $(this).find(':selected').data('poin');

            if (poin !== undefined && poin !== '') {
                $('#poin').val(poin);
            }
        });

        $('#edit_id_jenis_pelanggaran').on('change', function () {
            var poin = $(this).find(':selected').data('poin');

            if (poin !== undefined && poin !== '') {
                $('#edit_poin').val(poin);
            }
        });

        function formatDateOnly(value) {
            if (!value) {
                return '';
            }

            return String(value).substring(0, 10);
        }

        function formatDateTimeLocal(value) {
            if (!value) {
                return '';
            }

            return String(value).replace(' ', 'T').substring(0, 16);
        }

        function fillEditPelanggaran(data) {
            var actionUrl = @json(url($pelanggaranUrlPrefix.'/update')) + "/" + data.id;

            $('#formEditPelanggaran').attr('action', actionUrl);

            $('#edit_id_pelanggaran').val(data.id);
            $('#edit_id_siswa').val(data.siswa);
            $('#edit_id_jenis_pelanggaran').val(data.jenis);
            $('#edit_tanggal').val(formatDateOnly(data.tanggal));
            $('#edit_poin').val(data.poin);
            $('#edit_catatan').val(data.catatan);
            $('#edit_status_notifikasi').val(data.status || 'immediate');
            $('#edit_jadwal_kirim').val(formatDateTimeLocal(data.jadwal));
        }

        $(document).on('click', '.btnEditPelanggaran', function () {
            fillEditPelanggaran({
                id: $(this).data('id'),
                siswa: $(this).data('siswa'),
                jenis: $(this).data('jenis'),
                tanggal: $(this).data('tanggal'),
                poin: $(this).data('poin'),
                catatan: $(this).data('catatan'),
                status: $(this).data('status'),
                jadwal: $(this).data('jadwal')
            });
        });

        var oldModal = @json(old('_modal'));

        if (oldModal === 'tambah') {
            var modalTambah = document.getElementById('modalTambahPelanggaran');

            if (modalTambah) {
                new bootstrap.Modal(modalTambah).show();
            }
        }

        if (oldModal === 'edit') {
            fillEditPelanggaran({
                id: @json(old('id_pelanggaran')),
                siswa: @json(old('id_siswa')),
                jenis: @json(old('id_jenis_pelanggaran')),
                tanggal: @json(old('tanggal')),
                poin: @json(old('poin')),
                catatan: @json(old('catatan')),
                status: @json(old('status_notifikasi')),
                jadwal: @json(old('jadwal_kirim'))
            });

            var modalEdit = document.getElementById('modalEditPelanggaran');

            if (modalEdit) {
                new bootstrap.Modal(modalEdit).show();
            }
        }

    });
</script>

@endpush
