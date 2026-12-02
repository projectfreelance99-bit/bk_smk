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

#swPage .sw-btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    height: 46px;
    padding: 0 22px;
    background: #fff;
    color: var(--sw-text-muted);
    border: 1px solid var(--sw-border);
    border-radius: 12px;
    font-size: .875rem;
    font-weight: 700;
    cursor: pointer;
    transition: all .18s ease;
    text-decoration: none;
    white-space: nowrap;
    box-shadow: var(--sw-shadow-card);
}

#swPage .sw-btn-back:hover {
    background: var(--sw-teal-soft);
    color: var(--sw-teal-text);
    border-color: rgba(20,160,171,.3);
}

#swPage .sw-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 22px;
}

#swPage .sw-card {
    background: #fff;
    border: 1px solid var(--sw-border);
    border-radius: var(--sw-radius);
    box-shadow: var(--sw-shadow-card);
    overflow: hidden;
}

#swPage .sw-card-full {
    grid-column: 1 / -1;
}

#swPage .sw-card-head {
    padding: 20px 24px;
    border-bottom: 1px solid var(--sw-border);
    background: #f8fcfd;
    display: flex;
    align-items: center;
    gap: 12px;
}

#swPage .sw-card-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--sw-teal-1), var(--sw-teal-2));
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

#swPage .sw-card-title {
    margin: 0;
    font-size: 1rem;
    font-weight: 700;
    color: var(--sw-text);
}

#swPage .sw-card-body {
    padding: 24px;
}

#swPage .sw-detail-list {
    display: grid;
    gap: 16px;
}

#swPage .sw-detail-item {
    display: grid;
    grid-template-columns: 170px 1fr;
    gap: 14px;
    align-items: flex-start;
}

#swPage .sw-label {
    color: var(--sw-text-muted);
    font-size: .82rem;
    font-weight: 600;
}

#swPage .sw-value {
    color: var(--sw-text);
    font-size: .9rem;
    font-weight: 600;
    line-height: 1.55;
}

#swPage .sw-text-box {
    background: #f8fcfd;
    border: 1px solid var(--sw-border);
    border-radius: 14px;
    padding: 16px 18px;
    color: var(--sw-text);
    font-size: .9rem;
    line-height: 1.7;
    white-space: pre-line;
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

#swPage .sw-empty {
    padding: 18px;
    border: 1px dashed var(--sw-border);
    border-radius: 14px;
    color: var(--sw-text-muted);
    background: #f8fcfd;
    font-size: .9rem;
}

#swPage .sw-timeline {
    display: grid;
    gap: 14px;
}

#swPage .sw-timeline-item {
    border: 1px solid var(--sw-border);
    border-radius: 14px;
    padding: 16px 18px;
    background: #fff;
}

#swPage .sw-timeline-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 10px;
    flex-wrap: wrap;
}

#swPage .sw-timeline-title {
    font-size: .92rem;
    font-weight: 700;
    color: var(--sw-text);
}

#swPage .sw-timeline-date {
    font-size: .8rem;
    color: var(--sw-text-muted);
}

#swPage .sw-timeline-text {
    color: var(--sw-text-muted);
    font-size: .875rem;
    line-height: 1.6;
}

@media (max-width: 992px) {
    #swPage .sw-grid {
        grid-template-columns: 1fr;
    }

    #swPage .sw-detail-item {
        grid-template-columns: 1fr;
        gap: 4px;
    }

    #swPage .sw-head h1 {
        font-size: 1.5rem;
    }
}
</style>

<div id="swPage">

    @php
        $kelasLabel = $konseling->siswa && $konseling->siswa->kelas
            ? trim(($konseling->siswa->kelas->tingkat ?? '') . ' ' . ($konseling->siswa->kelas->nama_kelas ?? '') . ' ' . ($konseling->siswa->kelas->jurusan ?? ''))
            : '';

        $statusValue = strtolower($konseling->status ?? '-');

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

    <div class="sw-breadcrumb">
        <span class="sw-bc-home">
            <i class="fa fa-home"></i>
        </span>

        <a href="{{ route('admin.dashboard') }}" class="sw-bc-text">
            Dashboard
        </a>

        <span class="sw-bc-sep">›</span>

        <a href="{{ route('admin.konseling.index') }}" class="sw-bc-text">
            Konseling Siswa
        </a>

        <span class="sw-bc-sep">›</span>

        <span class="sw-bc-text">
            Detail
        </span>
    </div>

    <div class="sw-head">
        <h1>Detail Konseling</h1>

        <a href="{{ route('admin.konseling.index') }}" class="sw-btn-back">
            <i class="fa fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    <div class="sw-grid">

        <div class="sw-card">
            <div class="sw-card-head">
                <div class="sw-card-icon">
                    <i class="fa fa-user-graduate"></i>
                </div>

                <h3 class="sw-card-title">
                    Data Siswa
                </h3>
            </div>

            <div class="sw-card-body">
                <div class="sw-detail-list">

                    <div class="sw-detail-item">
                        <div class="sw-label">Nama Siswa</div>
                        <div class="sw-value">{{ $konseling->siswa->nama_siswa ?? '-' }}</div>
                    </div>

                    <div class="sw-detail-item">
                        <div class="sw-label">Kelas</div>
                        <div class="sw-value">
                            @if($kelasLabel)
                                <span class="sw-badge sw-badge-kelas">
                                    <i class="fa fa-school"></i>
                                    {{ $kelasLabel }}
                                </span>
                            @else
                                <span class="sw-badge sw-badge-null">—</span>
                            @endif
                        </div>
                    </div>

                    <div class="sw-detail-item">
                        <div class="sw-label">Nomor Orang Tua</div>
                        <div class="sw-value">{{ $konseling->siswa->no_ortu ?? '-' }}</div>
                    </div>

                </div>
            </div>
        </div>

        <div class="sw-card">
            <div class="sw-card-head">
                <div class="sw-card-icon">
                    <i class="fa fa-comments"></i>
                </div>

                <h3 class="sw-card-title">
                    Data Konseling
                </h3>
            </div>

            <div class="sw-card-body">
                <div class="sw-detail-list">

                    <div class="sw-detail-item">
                        <div class="sw-label">Tanggal</div>
                        <div class="sw-value">
                            {{ !empty($konseling->tanggal) ? \Carbon\Carbon::parse($konseling->tanggal)->format('d/m/Y') : '-' }}
                        </div>
                    </div>

                    <div class="sw-detail-item">
                        <div class="sw-label">Jenis Konseling</div>
                        <div class="sw-value">{{ $konseling->jenis_konseling ?? '-' }}</div>
                    </div>

                    <div class="sw-detail-item">
                        <div class="sw-label">Guru BK</div>
                        <div class="sw-value">
                            {{ $konseling->guruBk->nama ?? $konseling->guruBk->username ?? '-' }}
                        </div>
                    </div>

                    <div class="sw-detail-item">
                        <div class="sw-label">Status</div>
                        <div class="sw-value">
                            <span class="sw-badge {{ $statusClass }}">
                                <i class="fa fa-circle"></i>
                                {{ $statusLabel }}
                            </span>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="sw-card sw-card-full">
            <div class="sw-card-head">
                <div class="sw-card-icon">
                    <i class="fa fa-circle-question"></i>
                </div>

                <h3 class="sw-card-title">
                    Permasalahan
                </h3>
            </div>

            <div class="sw-card-body">
                <div class="sw-text-box">
                    {{ $konseling->permasalahan ?? '-' }}
                </div>
            </div>
        </div>

        <div class="sw-card sw-card-full">
            <div class="sw-card-head">
                <div class="sw-card-icon">
                    <i class="fa fa-clipboard-check"></i>
                </div>

                <h3 class="sw-card-title">
                    Hasil Konseling
                </h3>
            </div>

            <div class="sw-card-body">
                <div class="sw-text-box">
                    {{ $konseling->hasil_konseling ?? 'Belum ada hasil konseling.' }}
                </div>
            </div>
        </div>

        <div class="sw-card sw-card-full">
            <div class="sw-card-head">
                <div class="sw-card-icon">
                    <i class="fa fa-list-check"></i>
                </div>

                <h3 class="sw-card-title">
                    Tindak Lanjut
                </h3>
            </div>

            <div class="sw-card-body">

                @if(isset($konseling->tindakLanjut) && $konseling->tindakLanjut->count() > 0)

                    <div class="sw-timeline">
                        @foreach($konseling->tindakLanjut as $item)
                            <div class="sw-timeline-item">

                                <div class="sw-timeline-top">
                                    <div class="sw-timeline-title">
                                        {{ $item->tindakan ?? 'Tindak Lanjut' }}
                                    </div>

                                    <div class="sw-timeline-date">
                                        {{ !empty($item->tanggal) ? \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') : '-' }}
                                    </div>
                                </div>

                                <div class="sw-timeline-text">
                                    <strong>Hasil:</strong>
                                    {{ $item->hasil ?? '-' }}
                                </div>

                                <div class="sw-timeline-text">
                                    <strong>Status:</strong>
                                    {{ $item->status ?? '-' }}
                                </div>

                            </div>
                        @endforeach
                    </div>

                @else

                    <div class="sw-empty">
                        Belum ada data tindak lanjut untuk konseling ini.
                    </div>

                @endif

            </div>
        </div>

    </div>

</div>

@endsection
