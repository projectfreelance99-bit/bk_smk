<div class="lap-summary">
    <div class="lap-summary-icon"><i class="fa fa-chart-bar"></i></div>
    <div class="lap-summary-body">
        <h3>Ringkasan Laporan</h3>
        <div class="lap-summary-stats">
            <article class="lap-stat lap-stat-total">
                <span class="lap-stat-icon"><i class="fa fa-database"></i></span>
                <div><span>Total Data</span><strong>{{ number_format($stats['total']) }}</strong></div>
            </article>
            <article class="lap-stat lap-stat-counseling">
                <span class="lap-stat-icon"><i class="fa fa-comments"></i></span>
                <div><span>Konseling</span><strong>{{ number_format($stats['konseling']) }}</strong></div>
            </article>
            <article class="lap-stat lap-stat-violation">
                <span class="lap-stat-icon"><i class="fa fa-exclamation-triangle"></i></span>
                <div><span>Pelanggaran</span><strong>{{ number_format($stats['pelanggaran']) }}</strong></div>
            </article>
            <article class="lap-stat lap-stat-finished">
                <span class="lap-stat-icon"><i class="fa fa-check-circle"></i></span>
                <div><span>Konseling Selesai</span><strong>{{ number_format($stats['selesai']) }}</strong></div>
            </article>
            <article class="lap-stat lap-stat-point">
                <span class="lap-stat-icon"><i class="fa fa-star"></i></span>
                <div><span>Total Poin</span><strong>{{ number_format($stats['poin']) }}</strong></div>
            </article>
        </div>
    </div>
</div>
