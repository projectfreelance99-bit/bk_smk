<div class="lap-breadcrumb">
    <span class="lap-breadcrumb-icon"><i class="fa fa-home"></i></span>
    <a href="{{ route('wali_kelas.dashboard') }}">Dashboard</a><span>&rsaquo;</span><span>Laporan Kelas</span>
</div>

<div class="lap-header">
    <div>
        <h1>Laporan Wali Kelas</h1>
        <p>Rekap konseling dan pelanggaran siswa periode {{ $periodLabel }}.</p>
    </div>
    <div class="lap-export-actions">
        <a href="{{ route('wali_kelas.laporan.export.excel', request()->query()) }}" class="lap-btn lap-btn-excel">
            <i class="fa fa-file-excel"></i> Export Excel
        </a>
        <a href="{{ route('wali_kelas.laporan.export.pdf', request()->query()) }}" class="lap-btn lap-btn-pdf">
            <i class="fa fa-file-pdf"></i> Export PDF
        </a>
    </div>
</div>
