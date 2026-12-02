@extends('layouts.app')

@section('content')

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
    --sw-bg: #ffffff;
    --sw-bg-page: #f7fafb;
    --sw-border: #e6eef1;
    --sw-text: #1a2a3a;
    --sw-text-muted: #7a8399;
    --sw-text-subtle: #a8b2c1;
    --sw-shadow-card: 0 2px 12px rgba(13,92,99,.08);
    --sw-radius: 20px;
    --sw-radius-sm: 12px;
}

#swPage {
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
    font-size: .9rem;
}

#swPage .sw-bc-text {
    color: var(--sw-text-muted);
    font-weight: 500;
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
    line-height: 1.15;
}

#swPage .sw-btn-teal {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    height: 46px;
    padding: 0 22px;
    background: linear-gradient(135deg, var(--sw-teal-1) 0%, var(--sw-teal-2) 100%);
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
    background: linear-gradient(135deg, var(--sw-teal-1) 0%, var(--sw-teal-2) 100%);
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    font-weight: 700;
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

#swPage .sw-filter-search input::placeholder {
    color: var(--sw-text-subtle);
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
    background: linear-gradient(135deg, var(--sw-teal-1) 0%, var(--sw-teal-2) 100%);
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
    vertical-align: bottom;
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

#swPage table.sw-table tbody tr:last-child td {
    border-bottom: none !important;
}

#swPage table.sw-table tbody tr:hover {
    background: #f8fcfd !important;
}

#swPage .sw-check {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--sw-teal-1) 0%, var(--sw-teal-2) 100%);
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
    gap: 2px;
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

#swPage .sw-badge-soft {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 10px;
    font-size: .78rem;
    font-weight: 500;
    background: var(--sw-gold-soft);
    color: var(--sw-gold-text);
    white-space: nowrap;
    max-width: 200px;
    line-height: 1.3;
}

#swPage .sw-badge-soft i {
    font-size: .85rem;
    color: var(--sw-gold);
}

#swPage .sw-badge-jk {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    border-radius: 8px;
    font-size: .75rem;
    font-weight: 500;
}

#swPage .sw-badge-l {
    background: #e6f7ff;
    color: #0369a1;
}

#swPage .sw-badge-p {
    background: #fdf2f8;
    color: #be185d;
}

#swPage .sw-badge-n {
    background: #f1f5f9;
    color: #6b7280;
}

#swPage .sw-link-wa {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--sw-teal-2);
    font-weight: 600;
    font-size: .85rem;
    text-decoration: none;
}

#swPage .sw-link-wa:hover {
    color: var(--sw-teal-1);
    text-decoration: underline;
}

#swPage .sw-action-wrap {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 8px;
}

#swPage .sw-btn-detail,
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

#swPage .sw-btn-detail {
    background: #fff;
    color: var(--sw-teal-text);
    border: 1px solid rgba(20,160,171,.25);
}

#swPage .sw-btn-detail:hover {
    background: var(--sw-teal-soft);
    color: var(--sw-teal-text);
    transform: translateY(-1px);
}

#swPage .sw-btn-ubah {
    background: linear-gradient(135deg, var(--sw-teal-1) 0%, var(--sw-teal-2) 100%);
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

#swPage .sw-empty {
    text-align: center;
    padding: 60px 16px;
    color: var(--sw-text-muted);
}

#swPage .sw-empty i {
    font-size: 2.4rem;
    color: var(--sw-text-subtle);
    display: block;
    margin-bottom: 10px;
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
    background: linear-gradient(135deg, var(--sw-teal-1) 0%, var(--sw-teal-2) 100%);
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
    height: 46px;
    border-radius: 12px;
    border: 1px solid #e6eef1;
    font-size: .875rem;
    padding: 0 14px;
    background: #fff;
    width: 100%;
}

.sw-modal-modern .form-control:focus,
.sw-modal-modern .form-select:focus {
    border-color: #14a0ab;
    box-shadow: 0 0 0 4px rgba(20,160,171,.12);
    outline: none;
}

.sw-modal-modern .sw-input-icon {
    position: relative;
}

.sw-modal-modern .sw-input-icon .sw-icon-addon {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #14a0ab;
    font-size: .95rem;
    pointer-events: none;
}

.sw-modal-modern .sw-input-icon input {
    padding-right: 38px !important;
}

.sw-modal-modern .sw-btn-teal {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    height: 46px;
    padding: 0 24px;
    background: linear-gradient(135deg, #0d5c63 0%, #14a0ab 100%);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-size: .85rem;
    font-weight: 700;
    cursor: pointer;
    transition: all .18s ease;
    box-shadow: 0 8px 20px rgba(20,160,171,.25);
}

.sw-modal-modern .sw-btn-teal:hover {
    transform: translateY(-1px);
    box-shadow: 0 12px 24px rgba(20,160,171,.35);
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
    transition: all .15s ease;
}

.sw-modal-modern .sw-btn-ghost:hover {
    background: #f8fcfd;
    color: #1a2a3a;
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

        <span class="sw-bc-text">Siswa</span>

        <span class="sw-bc-sep">›</span>

        <span class="sw-bc-text">Daftar Siswa</span>
    </div>

    <div class="sw-head">
        <h1>Daftar Siswa</h1>

        <button type="button"
                class="sw-btn-teal"
                data-bs-toggle="modal"
                data-bs-target="#modalTambahSiswa">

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
                    <span>Status data siswa ditampilkan berdasarkan data yang sudah tersimpan.</span>
                </div>

                <div class="sw-stat">
                    <i class="fa fa-exclamation-circle sw-ic-warn"></i>
                    <span>Pastikan nama siswa, kelas, jenis kelamin, dan nomor orang tua sudah benar.</span>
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

        <select class="sw-filter-select" id="swFilterJK">
            <option value="">Semua Jenis Kelamin</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>

        <div class="sw-filter-search">
            <i class="fa fa-search"></i>

            <input type="text"
                   id="swFilterKeyword"
                   placeholder="Cari nama / no. WhatsApp">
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
                    <th>Nama Lengkap</th>
                    <th>Kelas</th>
                    <th>Jenis Kelamin</th>
                    <th>WhatsApp Orang Tua</th>
                    <th style="width:260px; text-align:right;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($siswa as $item)
                    @php
                        $kelasLabel = $item->kelas
                            ? trim(($item->kelas->tingkat ?? '') . ' ' . ($item->kelas->nama_kelas ?? '') . ' ' . ($item->kelas->jurusan ?? ''))
                            : '';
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
                                {{ $item->nama_siswa ?? '-' }}
                            </div>
                        </td>

                        <td>
                            @if($kelasLabel)
                                <span class="sw-badge-soft">
                                    <i class="fa fa-info-circle"></i>
                                    {{ $kelasLabel }}
                                </span>
                            @else
                                <span class="sw-badge-jk sw-badge-n">—</span>
                            @endif
                        </td>

                        <td>
                            @if($item->jenis_kelamin === 'L')
                                <span class="sw-badge-jk sw-badge-l">
                                    <i class="fa fa-mars"></i>
                                    Laki-laki
                                </span>
                            @elseif($item->jenis_kelamin === 'P')
                                <span class="sw-badge-jk sw-badge-p">
                                    <i class="fa fa-venus"></i>
                                    Perempuan
                                </span>
                            @else
                                <span class="sw-badge-jk sw-badge-n">—</span>
                            @endif
                        </td>

                        <td>
                            @if(!empty($item->no_ortu))
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $item->no_ortu) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="sw-link-wa">

                                    <i class="fab fa-whatsapp"></i>
                                    {{ $item->no_ortu }}

                                </a>
                            @else
                                <span style="color:#9ca3af;">—</span>
                            @endif
                        </td>

                        <td style="text-align:right;">
                            <div class="sw-action-wrap">

                                <a href="{{ route('admin.siswa.show', $item->id_siswa) }}"
                                   class="sw-btn-detail">

                                    <i class="fa fa-eye"></i>
                                    Detail

                                </a>

                                <button type="button"
                                        class="sw-btn-ubah btnEditSiswa"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditSiswa"
                                        data-id="{{ $item->id_siswa }}"
                                        data-nama="{{ $item->nama_siswa }}"
                                        data-kelas="{{ $item->id_kelas }}"
                                        data-jk="{{ $item->jenis_kelamin }}"
                                        data-no="{{ $item->no_ortu }}">

                                    <i class="fa fa-edit"></i>
                                    Ubah

                                </button>

                                <form action="{{ route('admin.siswa.delete', $item->id_siswa) }}"
                                      method="POST"
                                      style="display:inline;"
                                      data-confirm-message="Data siswa yang dihapus tidak dapat dikembalikan.">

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
     id="modalTambahSiswa"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form action="{{ route('admin.siswa.store') }}" method="POST">
                @csrf

                <input type="hidden" name="_modal" value="tambah">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fa fa-user-plus"></i>
                        Tambah Data Siswa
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
                            <div>Data belum valid. Periksa kembali form tambah siswa.</div>
                        </div>
                    @endif

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="nama_siswa" class="form-label">
                                Nama Siswa <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="nama_siswa"
                                   id="nama_siswa"
                                   class="form-control @error('nama_siswa') {{ old('_modal') === 'tambah' ? 'is-invalid' : '' }} @enderror"
                                   value="{{ old('_modal') === 'tambah' ? old('nama_siswa') : '' }}"
                                   placeholder="Masukkan nama siswa"
                                   required>

                            @if(old('_modal') === 'tambah')
                                @error('nama_siswa')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="id_kelas" class="form-label">
                                Kelas <span class="text-danger">*</span>
                            </label>

                            <select name="id_kelas"
                                    id="id_kelas"
                                    class="form-select @error('id_kelas') {{ old('_modal') === 'tambah' ? 'is-invalid' : '' }} @enderror"
                                    required>

                                <option value="">Pilih kelas</option>

                                @foreach(($kelas ?? []) as $itemKelas)
                                    <option value="{{ $itemKelas->id_kelas }}"
                                        {{ old('_modal') === 'tambah' && old('id_kelas') == $itemKelas->id_kelas ? 'selected' : '' }}>

                                        {{ $itemKelas->tingkat ?? '' }}
                                        {{ $itemKelas->nama_kelas ?? '' }}
                                        {{ $itemKelas->jurusan ?? '' }}

                                    </option>
                                @endforeach
                            </select>

                            @if(old('_modal') === 'tambah')
                                @error('id_kelas')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Jenis Kelamin <span class="text-danger">*</span>
                            </label>

                            <div class="d-flex gap-4 pt-2">

                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="radio"
                                           name="jenis_kelamin"
                                           id="jk_l"
                                           value="L"
                                           {{ old('_modal') === 'tambah' && old('jenis_kelamin') == 'L' ? 'checked' : '' }}
                                           required>

                                    <label class="form-check-label" for="jk_l">
                                        Laki-laki
                                    </label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="radio"
                                           name="jenis_kelamin"
                                           id="jk_p"
                                           value="P"
                                           {{ old('_modal') === 'tambah' && old('jenis_kelamin') == 'P' ? 'checked' : '' }}
                                           required>

                                    <label class="form-check-label" for="jk_p">
                                        Perempuan
                                    </label>
                                </div>

                            </div>

                            @if(old('_modal') === 'tambah')
                                @error('jenis_kelamin')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="no_ortu" class="form-label">
                                WhatsApp Orang Tua <span class="text-danger">*</span>
                            </label>

                            <div class="sw-input-icon">
                                <input type="text"
                                       name="no_ortu"
                                       id="no_ortu"
                                       class="form-control @error('no_ortu') {{ old('_modal') === 'tambah' ? 'is-invalid' : '' }} @enderror"
                                       value="{{ old('_modal') === 'tambah' ? old('no_ortu') : '' }}"
                                       placeholder="081234567890"
                                       required>

                                <span class="sw-icon-addon">
                                    <i class="fab fa-whatsapp"></i>
                                </span>
                            </div>

                            @if(old('_modal') === 'tambah')
                                @error('no_ortu')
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
     id="modalEditSiswa"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form id="formEditSiswa" method="POST">
                @csrf
                @method('PUT')

                <input type="hidden" name="_modal" value="edit">
                <input type="hidden" name="id_siswa" id="edit_id_siswa" value="{{ old('id_siswa') }}">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fa fa-edit"></i>
                        Edit Data Siswa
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
                            <div>Data belum valid. Periksa kembali form edit siswa.</div>
                        </div>
                    @endif

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="edit_nama_siswa" class="form-label">
                                Nama Siswa <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="nama_siswa"
                                   id="edit_nama_siswa"
                                   class="form-control @error('nama_siswa') {{ old('_modal') === 'edit' ? 'is-invalid' : '' }} @enderror"
                                   placeholder="Masukkan nama siswa"
                                   required>

                            @if(old('_modal') === 'edit')
                                @error('nama_siswa')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="edit_id_kelas" class="form-label">
                                Kelas <span class="text-danger">*</span>
                            </label>

                            <select name="id_kelas"
                                    id="edit_id_kelas"
                                    class="form-select @error('id_kelas') {{ old('_modal') === 'edit' ? 'is-invalid' : '' }} @enderror"
                                    required>

                                <option value="">Pilih kelas</option>

                                @foreach(($kelas ?? []) as $itemKelas)
                                    <option value="{{ $itemKelas->id_kelas }}">
                                        {{ $itemKelas->tingkat ?? '' }}
                                        {{ $itemKelas->nama_kelas ?? '' }}
                                        {{ $itemKelas->jurusan ?? '' }}
                                    </option>
                                @endforeach
                            </select>

                            @if(old('_modal') === 'edit')
                                @error('id_kelas')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Jenis Kelamin <span class="text-danger">*</span>
                            </label>

                            <div class="d-flex gap-4 pt-2">

                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="radio"
                                           name="jenis_kelamin"
                                           id="edit_jk_l"
                                           value="L"
                                           required>

                                    <label class="form-check-label" for="edit_jk_l">
                                        Laki-laki
                                    </label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="radio"
                                           name="jenis_kelamin"
                                           id="edit_jk_p"
                                           value="P"
                                           required>

                                    <label class="form-check-label" for="edit_jk_p">
                                        Perempuan
                                    </label>
                                </div>

                            </div>

                            @if(old('_modal') === 'edit')
                                @error('jenis_kelamin')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="edit_no_ortu" class="form-label">
                                WhatsApp Orang Tua <span class="text-danger">*</span>
                            </label>

                            <div class="sw-input-icon">
                                <input type="text"
                                       name="no_ortu"
                                       id="edit_no_ortu"
                                       class="form-control @error('no_ortu') {{ old('_modal') === 'edit' ? 'is-invalid' : '' }} @enderror"
                                       placeholder="081234567890"
                                       required>

                                <span class="sw-icon-addon">
                                    <i class="fab fa-whatsapp"></i>
                                </span>
                            </div>

                            @if(old('_modal') === 'edit')
                                @error('no_ortu')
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
                    targets: [1, 6]
                },
                {
                    searchable: false,
                    targets: [0, 1, 6]
                }
            ]
        });

        var $input = $('#swFilterKeyword');

        function applyFilter() {
            var keyword = $input.val();
            var kelas = $('#swFilterKelas').val();
            var jk = $('#swFilterJK').val();

            table.search('');
            table.columns().search('');

            table.search(keyword);

            if (kelas) {
                table.column(3).search(kelas, true, false);
            }

            if (jk) {
                table.column(4).search(jk, true, false);
            }

            table.draw();
        }

        $input.on('input', applyFilter);
        $('#swFilterKelas, #swFilterJK').on('change', applyFilter);

        $('#swResetFilter').on('click', function () {
            $input.val('');
            $('#swFilterKelas').val('');
            $('#swFilterJK').val('');

            table.search('');
            table.columns().search('');
            table.draw();
        });

        function fillEditModal(data) {
            var actionUrl = "{{ url('/admin/siswa/update') }}/" + data.id;

            $('#formEditSiswa').attr('action', actionUrl);

            $('#edit_id_siswa').val(data.id);
            $('#edit_nama_siswa').val(data.nama);
            $('#edit_id_kelas').val(data.kelas);
            $('#edit_no_ortu').val(data.no);

            $('#formEditSiswa input[name="jenis_kelamin"]').prop('checked', false);

            if (data.jk === 'L') {
                $('#edit_jk_l').prop('checked', true);
            }

            if (data.jk === 'P') {
                $('#edit_jk_p').prop('checked', true);
            }
        }

        $(document).on('click', '.btnEditSiswa', function () {
            fillEditModal({
                id: $(this).data('id'),
                nama: $(this).data('nama'),
                kelas: $(this).data('kelas'),
                jk: $(this).data('jk'),
                no: $(this).data('no')
            });
        });

        var oldModal = @json(old('_modal'));

        if (oldModal === 'tambah') {
            var modalTambah = document.getElementById('modalTambahSiswa');

            if (modalTambah) {
                new bootstrap.Modal(modalTambah).show();
            }
        }

        if (oldModal === 'edit') {
            fillEditModal({
                id: @json(old('id_siswa')),
                nama: @json(old('nama_siswa')),
                kelas: @json(old('id_kelas')),
                jk: @json(old('jenis_kelamin')),
                no: @json(old('no_ortu'))
            });

            var modalEdit = document.getElementById('modalEditSiswa');

            if (modalEdit) {
                new bootstrap.Modal(modalEdit).show();
            }
        }

    });
</script>

@endpush
