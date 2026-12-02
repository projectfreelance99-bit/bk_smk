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
    line-height: 1.3;
}

#swPage .sw-badge-soft i {
    font-size: .85rem;
    color: var(--sw-gold);
}

#swPage .sw-badge-wali {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 10px;
    font-size: .78rem;
    font-weight: 500;
    background: var(--sw-teal-soft);
    color: var(--sw-teal-text);
    white-space: nowrap;
    line-height: 1.3;
}

#swPage .sw-badge-null {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 10px;
    font-size: .78rem;
    font-weight: 500;
    background: #f1f5f9;
    color: #64748b;
    white-space: nowrap;
    line-height: 1.3;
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

        <span class="sw-bc-text">Kelas</span>

        <span class="sw-bc-sep">›</span>

        <span class="sw-bc-text">Daftar Kelas</span>
    </div>

    <div class="sw-head">
        <h1>Daftar Kelas</h1>

        <button type="button"
                class="sw-btn-teal"
                data-bs-toggle="modal"
                data-bs-target="#modalTambahKelas">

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
                    <span>Data kelas digunakan untuk mengelompokkan siswa berdasarkan tingkat, kelas, dan jurusan.</span>
                </div>

                <div class="sw-stat">
                    <i class="fa fa-exclamation-circle sw-ic-warn"></i>
                    <span>Pastikan wali kelas dipilih agar akses monitoring wali kelas berjalan sesuai kelasnya.</span>
                </div>
            </div>
        </div>
    </div>

    <div class="sw-filter-bar">

        <select class="sw-filter-select" id="swFilterTingkat">
            <option value="">Semua Tingkat</option>
            <option value="X">X</option>
            <option value="XI">XI</option>
            <option value="XII">XII</option>
        </select>

        <select class="sw-filter-select" id="swFilterWali">
            <option value="">Semua Wali Kelas</option>

            @foreach(($waliKelas ?? []) as $wali)
                <option value="{{ $wali->nama ?? '' }}">
                    {{ $wali->nama ?? '-' }}
                </option>
            @endforeach
        </select>

        <div class="sw-filter-search">
            <i class="fa fa-search"></i>

            <input type="text"
                   id="swFilterKeyword"
                   placeholder="Cari kelas / jurusan / wali kelas">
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
                    <th>Tingkat</th>
                    <th>Nama Kelas</th>
                    <th>Jurusan</th>
                    <th>Wali Kelas</th>
                    <th style="width:170px; text-align:right;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($kelas as $item)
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
                            <span class="sw-badge-soft">
                                <i class="fa fa-layer-group"></i>
                                {{ $item->tingkat ?? '-' }}
                            </span>
                        </td>

                        <td>
                            <div class="sw-name">
                                {{ $item->nama_kelas ?? '-' }}
                            </div>
                        </td>

                        <td>
                            @if(!empty($item->jurusan))
                                <span class="sw-badge-soft">
                                    <i class="fa fa-graduation-cap"></i>
                                    {{ $item->jurusan }}
                                </span>
                            @else
                                <span class="sw-badge-null">—</span>
                            @endif
                        </td>

                        <td>
                            @if($item->waliKelas)
                                <span class="sw-badge-wali">
                                    <i class="fa fa-user-tie"></i>
                                    {{ $item->waliKelas->nama ?? '-' }}
                                </span>
                            @else
                                <span class="sw-badge-null">
                                    <i class="fa fa-exclamation-circle"></i>
                                    Belum ditentukan
                                </span>
                            @endif
                        </td>

                        <td style="text-align:right;">
                            <div class="sw-action-wrap">

                                <button type="button"
                                        class="sw-btn-ubah btnEditKelas"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditKelas"
                                        data-id="{{ $item->id_kelas }}"
                                        data-tingkat="{{ $item->tingkat }}"
                                        data-nama_kelas="{{ $item->nama_kelas }}"
                                        data-jurusan="{{ $item->jurusan }}"
                                        data-wali="{{ $item->id_wali_kelas }}">

                                    <i class="fa fa-edit"></i>
                                    Ubah

                                </button>

                                <form action="{{ route('admin.kelas.delete', $item->id_kelas) }}"
                                      method="POST"
                                      style="display:inline;"
                                      data-confirm-message="Data kelas yang dihapus tidak dapat dikembalikan.">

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
     id="modalTambahKelas"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form action="{{ route('admin.kelas.store') }}" method="POST">
                @csrf

                <input type="hidden" name="_modal" value="tambah">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fa fa-school"></i>
                        Tambah Data Kelas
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
                            <div>Data belum valid. Periksa kembali form tambah kelas.</div>
                        </div>
                    @endif

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="tingkat" class="form-label">
                                Tingkat <span class="text-danger">*</span>
                            </label>

                            <select name="tingkat"
                                    id="tingkat"
                                    class="form-select @error('tingkat') {{ old('_modal') === 'tambah' ? 'is-invalid' : '' }} @enderror"
                                    required>

                                <option value="">Pilih tingkat</option>
                                <option value="X" {{ old('_modal') === 'tambah' && old('tingkat') == 'X' ? 'selected' : '' }}>X</option>
                                <option value="XI" {{ old('_modal') === 'tambah' && old('tingkat') == 'XI' ? 'selected' : '' }}>XI</option>
                                <option value="XII" {{ old('_modal') === 'tambah' && old('tingkat') == 'XII' ? 'selected' : '' }}>XII</option>
                            </select>

                            @if(old('_modal') === 'tambah')
                                @error('tingkat')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="nama_kelas" class="form-label">
                                Nama Kelas <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="nama_kelas"
                                   id="nama_kelas"
                                   class="form-control @error('nama_kelas') {{ old('_modal') === 'tambah' ? 'is-invalid' : '' }} @enderror"
                                   value="{{ old('_modal') === 'tambah' ? old('nama_kelas') : '' }}"
                                   placeholder="Contoh: RPL 1"
                                   required>

                            @if(old('_modal') === 'tambah')
                                @error('nama_kelas')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="jurusan" class="form-label">
                                Jurusan
                            </label>

                            <input type="text"
                                   name="jurusan"
                                   id="jurusan"
                                   class="form-control @error('jurusan') {{ old('_modal') === 'tambah' ? 'is-invalid' : '' }} @enderror"
                                   value="{{ old('_modal') === 'tambah' ? old('jurusan') : '' }}"
                                   placeholder="Contoh: Rekayasa Perangkat Lunak">

                            @if(old('_modal') === 'tambah')
                                @error('jurusan')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="id_wali_kelas" class="form-label">
                                Wali Kelas
                            </label>

                            <select name="id_wali_kelas"
                                    id="id_wali_kelas"
                                    class="form-select @error('id_wali_kelas') {{ old('_modal') === 'tambah' ? 'is-invalid' : '' }} @enderror">

                                <option value="">Pilih wali kelas</option>

                                @foreach(($waliKelas ?? []) as $wali)
                                    <option value="{{ $wali->id }}"
                                        {{ old('_modal') === 'tambah' && old('id_wali_kelas') == $wali->id ? 'selected' : '' }}>

                                        {{ $wali->nama ?? '-' }}

                                    </option>
                                @endforeach
                            </select>

                            @if(old('_modal') === 'tambah')
                                @error('id_wali_kelas')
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
     id="modalEditKelas"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form id="formEditKelas" method="POST">
                @csrf
                @method('PUT')

                <input type="hidden" name="_modal" value="edit">
                <input type="hidden" name="id_kelas" id="edit_id_kelas_hidden" value="{{ old('id_kelas') }}">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fa fa-edit"></i>
                        Edit Data Kelas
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
                            <div>Data belum valid. Periksa kembali form edit kelas.</div>
                        </div>
                    @endif

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="edit_tingkat" class="form-label">
                                Tingkat <span class="text-danger">*</span>
                            </label>

                            <select name="tingkat"
                                    id="edit_tingkat"
                                    class="form-select @error('tingkat') {{ old('_modal') === 'edit' ? 'is-invalid' : '' }} @enderror"
                                    required>

                                <option value="">Pilih tingkat</option>
                                <option value="X">X</option>
                                <option value="XI">XI</option>
                                <option value="XII">XII</option>
                            </select>

                            @if(old('_modal') === 'edit')
                                @error('tingkat')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="edit_nama_kelas" class="form-label">
                                Nama Kelas <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="nama_kelas"
                                   id="edit_nama_kelas"
                                   class="form-control @error('nama_kelas') {{ old('_modal') === 'edit' ? 'is-invalid' : '' }} @enderror"
                                   placeholder="Contoh: RPL 1"
                                   required>

                            @if(old('_modal') === 'edit')
                                @error('nama_kelas')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="edit_jurusan" class="form-label">
                                Jurusan
                            </label>

                            <input type="text"
                                   name="jurusan"
                                   id="edit_jurusan"
                                   class="form-control @error('jurusan') {{ old('_modal') === 'edit' ? 'is-invalid' : '' }} @enderror"
                                   placeholder="Contoh: Rekayasa Perangkat Lunak">

                            @if(old('_modal') === 'edit')
                                @error('jurusan')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="edit_id_wali_kelas" class="form-label">
                                Wali Kelas
                            </label>

                            <select name="id_wali_kelas"
                                    id="edit_id_wali_kelas"
                                    class="form-select @error('id_wali_kelas') {{ old('_modal') === 'edit' ? 'is-invalid' : '' }} @enderror">

                                <option value="">Pilih wali kelas</option>

                                @foreach(($waliKelas ?? []) as $wali)
                                    <option value="{{ $wali->id }}">
                                        {{ $wali->nama ?? '-' }}
                                    </option>
                                @endforeach
                            </select>

                            @if(old('_modal') === 'edit')
                                @error('id_wali_kelas')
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
            var tingkat = $('#swFilterTingkat').val();
            var wali = $('#swFilterWali').val();

            table.search('');
            table.columns().search('');

            table.search(keyword);

            if (tingkat) {
                table.column(2).search('^' + tingkat + '$', true, false);
            }

            if (wali) {
                table.column(5).search(wali, true, false);
            }

            table.draw();
        }

        $input.on('input', applyFilter);
        $('#swFilterTingkat, #swFilterWali').on('change', applyFilter);

        $('#swResetFilter').on('click', function () {
            $input.val('');
            $('#swFilterTingkat').val('');
            $('#swFilterWali').val('');

            table.search('');
            table.columns().search('');
            table.draw();
        });

        function fillEditKelas(data) {
            var actionUrl = "{{ url('/admin/kelas/update') }}/" + data.id;

            $('#formEditKelas').attr('action', actionUrl);

            $('#edit_id_kelas_hidden').val(data.id);
            $('#edit_tingkat').val(data.tingkat);
            $('#edit_nama_kelas').val(data.nama_kelas);
            $('#edit_jurusan').val(data.jurusan);
            $('#edit_id_wali_kelas').val(data.wali);
        }

        $(document).on('click', '.btnEditKelas', function () {
            fillEditKelas({
                id: $(this).data('id'),
                tingkat: $(this).data('tingkat'),
                nama_kelas: $(this).data('nama_kelas'),
                jurusan: $(this).data('jurusan'),
                wali: $(this).data('wali')
            });
        });

        var oldModal = @json(old('_modal'));

        if (oldModal === 'tambah') {
            var modalTambah = document.getElementById('modalTambahKelas');

            if (modalTambah) {
                new bootstrap.Modal(modalTambah).show();
            }
        }

        if (oldModal === 'edit') {
            fillEditKelas({
                id: @json(old('id_kelas')),
                tingkat: @json(old('tingkat')),
                nama_kelas: @json(old('nama_kelas')),
                jurusan: @json(old('jurusan')),
                wali: @json(old('id_wali_kelas'))
            });

            var modalEdit = document.getElementById('modalEditKelas');

            if (modalEdit) {
                new bootstrap.Modal(modalEdit).show();
            }
        }

    });
</script>

@endpush
