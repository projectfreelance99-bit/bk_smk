<div class="lap-breadcrumb">
    <span class="lap-breadcrumb-icon"><i class="fa fa-home"></i></span>
    <a href="{{ route('guru_bk.dashboard') }}">Dashboard</a>
    <span class="lap-breadcrumb-separator">&rsaquo;</span>
    <span>Laporan BK</span>
</div>

<div class="lap-header">
    <div>
        <h1>Laporan Bimbingan dan Konseling</h1>
        <p>Rekap data konseling dan pelanggaran siswa periode {{ $periodLabel }}.</p>
    </div>
    <div class="lap-export-actions">
        <a href="{{ route('guru_bk.laporan.export.excel', request()->query()) }}" class="lap-btn lap-btn-excel">
            <i class="fa fa-file-excel"></i> Export Excel
        </a>
        <a href="{{ route('guru_bk.laporan.export.pdf', request()->query()) }}" class="lap-btn lap-btn-pdf">
            <i class="fa fa-file-pdf"></i> Export PDF
        </a>
    </div>
</div>
