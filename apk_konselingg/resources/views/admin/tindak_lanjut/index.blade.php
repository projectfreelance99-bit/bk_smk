@extends('layouts.app')

@section('content')

<style>
#swPage {
    --sw-teal-1: #0d5c63;
    --sw-teal-2: #14a0ab;
    --sw-teal-soft: #e5f7f8;
    --sw-teal-text: #0d5c63;
    --sw-gold-soft: #fff4d6;
    --sw-gold-text: #8a5b00;
    --sw-blue-soft: #eff6ff;
    --sw-blue-text: #1d4ed8;
    --sw-green-soft: #ecfdf5;
    --sw-green-text: #047857;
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

#swPage .sw-stat i {
    color: var(--sw-teal-2);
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
    min-width: 190px;
    cursor: pointer;
    outline: none;
    transition: all .15s ease;
    appearance: none;
    box-shadow: var(--sw-shadow-card);
}

#swPage .sw-filter-search {
    position: relative;
    flex: 1 1 260px;
    min-width: 220px;
    max-width: 520px;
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

#swPage .sw-filter-select:focus,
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
    font-weight: 700;
    color: var(--sw-text);
    text-transform: uppercase;
    font-size: .8rem;
    letter-spacing: .02em;
}

#swPage .sw-subtext {
    color: var(--sw-text-muted);
    font-size: .8rem;
    line-height: 1.45;
    margin-top: 3px;
}

#swPage .sw-badge {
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

#swPage .sw-badge-kelas {
    background: var(--sw-gold-soft);
    color: var(--sw-gold-text);
}

#swPage .sw-badge-proses {
    background: var(--sw-blue-soft);
    color: var(--sw-blue-text);
}

#swPage .sw-badge-selesai {
    background: var(--sw-green-soft);
    color: var(--sw-green-text);
}

#swPage .sw-badge-null {
    background: #f1f5f9;
    color: #64748b;
}

#swPage .sw-action-wrap {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 8px;
}

#swPage .sw-btn-detail {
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
    background: linear-gradient(135deg, var(--sw-teal-1), var(--sw-teal-2));
    color: #fff;
    border: none;
    box-shadow: 0 6px 14px rgba(20,160,171,.25);
}

#swPage .sw-btn-detail:hover {
    transform: translateY(-1px);
    box-shadow: 0 10px 20px rgba(20,160,171,.35);
    color: #fff;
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

@media (max-width: 768px) {
    #swPage .sw-head h1 {
        font-size: 1.5rem;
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

        <span class="sw-bc-text">
            Tindak Lanjut
        </span>
    </div>

    <div class="sw-head">
        <h1>Tindak Lanjut Konseling</h1>
    </div>

    <div class="sw-info-card">
        <div class="sw-info-icon">
            <i class="fa fa-clipboard-check"></i>
        </div>

        <div class="sw-info-body">
            <h3>Info</h3>

            <div class="sw-info-stats">
                <div class="sw-stat">
                    <i class="fa fa-check-circle"></i>
                    <span>Admin dapat melihat seluruh tindak lanjut dari proses konseling siswa.</span>
                </div>

                <div class="sw-stat">
                    <i class="fa fa-user-shield"></i>
                    <span>Input dan perubahan data tindak lanjut dilakukan oleh Guru BK.</span>
                </div>
            </div>
        </div>
    </div>

    <div class="sw-filter-bar">

        <select class="sw-filter-select" id="swFilterStatus">
            <option value="">Semua Status</option>
            <option value="Proses">Proses</option>
            <option value="Selesai">Selesai</option>
        </select>

        <div class="sw-filter-search">
            <i class="fa fa-search"></i>

            <input type="text"
                   id="swFilterKeyword"
                   placeholder="Cari siswa / kelas / guru BK / tindakan">
        </div>

        <button type="button"
                class="sw-filter-reset"
                id="swResetFilter">
            <i class="fa fa-redo"></i>
            Reset
        </button>

    </div>

    <div class="sw-table-wrap">
        <table id="swTable" class="sw-table">
            <thead>
                <tr>
                    <th style="width:60px;">No</th>
                    <th style="width:50px;"></th>
                    <th>Siswa</th>
                    <th>Kelas</th>
                    <th>Guru BK</th>
                    <th>Tanggal</th>
                    <th>Tindakan</th>
                    <th>Status</th>
                    <th style="width:130px; text-align:right;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($tindakLanjut as $item)
                    @php
                        $konseling = $item->konseling;

                        $kelasLabel = $konseling && $konseling->siswa && $konseling->siswa->kelas
                            ? trim(($konseling->siswa->kelas->tingkat ?? '') . ' ' . ($konseling->siswa->kelas->nama_kelas ?? '') . ' ' . ($konseling->siswa->kelas->jurusan ?? ''))
                            : '';

                        $statusValue = strtolower($item->status ?? '-');

                        $statusLabel = match($statusValue) {
                            'proses' => 'Proses',
                            'selesai' => 'Selesai',
                            default => '-'
                        };

                        $statusClass = match($statusValue) {
                            'proses' => 'sw-badge-proses',
                            'selesai' => 'sw-badge-selesai',
                            default => 'sw-badge-null'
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
                                {{ $konseling->siswa->nama_siswa ?? '-' }}
                            </div>

                            <div class="sw-subtext">
                                No. Ortu: {{ $konseling->siswa->no_ortu ?? '-' }}
                            </div>
                        </td>

                        <td>
                            @if($kelasLabel)
                                <span class="sw-badge sw-badge-kelas">
                                    <i class="fa fa-school"></i>
                                    {{ $kelasLabel }}
                                </span>
                            @else
                                <span class="sw-badge sw-badge-null">—</span>
                            @endif
                        </td>

                        <td>
                            <div class="sw-name">
                                {{ $konseling->guruBk->nama ?? $konseling->guruBk->username ?? '-' }}
                            </div>
                        </td>

                        <td>
                            {{ !empty($item->tanggal_monitoring) ? \Carbon\Carbon::parse($item->tanggal_monitoring)->format('d/m/Y') : '-' }}
                        </td>

                        <td>
                            <div class="sw-name">
                                {{ \Illuminate\Support\Str::limit($item->tindakan ?? '-', 45) }}
                            </div>

                            <div class="sw-subtext">
                                Hasil: {{ \Illuminate\Support\Str::limit($item->hasil_monitoring ?? '-', 60) }}
                            </div>
                        </td>

                        <td>
                            <span class="sw-badge {{ $statusClass }}">
                                <i class="fa fa-circle"></i>
                                {{ $statusLabel }}
                            </span>
                        </td>

                        <td style="text-align:right;">
                            <div class="sw-action-wrap">
                                <a href="{{ route('admin.tindak_lanjut.show', $item->id_tindak_lanjut) }}"
                                   class="sw-btn-detail">
                                    <i class="fa fa-eye"></i>
                                    Detail
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>
    </div>

</div>

@endsection

@push('scripts')

<script>
    $(document).ready(function () {

        var table;

        if ($.fn.DataTable.isDataTable('#swTable')) {
            table = $('#swTable').DataTable();
        } else {
            table = $('#swTable').DataTable({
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
        }

        var $input = $('#swFilterKeyword');

        function applyFilter() {
            var keyword = $input.val();
            var status = $('#swFilterStatus').val();

            table.search('');
            table.columns().search('');

            table.search(keyword);

            if (status) {
                table.column(7).search(status, true, false);
            }

            table.draw();
        }

        $input.on('input', applyFilter);
        $('#swFilterStatus').on('change', applyFilter);

        $('#swResetFilter').on('click', function () {
            $input.val('');
            $('#swFilterStatus').val('');

            table.search('');
            table.columns().search('');
            table.draw();
        });

    });
</script>

@endpush
