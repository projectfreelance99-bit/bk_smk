@extends('layouts.app')

@section('content')

<style>
.dashboard-modern {
    padding: 4px 0 24px;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
}

.dashboard-hero {
    position: relative;
    background: linear-gradient(135deg, #0d5c63 0%, #14a0ab 100%);
    border-radius: 24px;
    padding: 32px;
    margin-bottom: 28px;
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(20, 160, 171, 0.25);
}

.dashboard-hero::before {
    content: '';
    position: absolute;
    top: -100px;
    right: -100px;
    width: 300px;
    height: 300px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(255, 183, 3, 0.4) 0%, transparent 70%);
    pointer-events: none;
}

.dashboard-hero::after {
    content: '';
    position: absolute;
    bottom: -80px;
    left: 20%;
    width: 250px;
    height: 250px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(131, 56, 236, 0.3) 0%, transparent 70%);
    pointer-events: none;
}

.hero-content {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    flex-wrap: wrap;
}

.hero-text {
    flex: 1;
    min-width: 260px;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    border-radius: 100px;
    background: rgba(250, 232, 176, 0.25);
    border: 1px solid rgba(250, 232, 176, 0.4);
    color: #fae8b0;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    margin-bottom: 14px;
    backdrop-filter: blur(10px);
}

.hero-badge .live-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #06d6a0;
    box-shadow: 0 0 10px #06d6a0;
    animation: heroPulse 2s infinite;
}

@keyframes heroPulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}

.hero-title {
    font-size: clamp(1.4rem, 2.8vw, 2rem);
    font-weight: 800;
    color: #ffffff;
    margin: 0 0 8px;
    line-height: 1.2;
    letter-spacing: -0.02em;
}

.hero-subtitle {
    font-size: 0.92rem;
    color: rgba(255, 255, 255, 0.85);
    margin: 0;
    font-weight: 500;
}

.hero-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.hero-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 22px;
    border-radius: 12px;
    font-size: 0.88rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    white-space: nowrap;
}

.hero-btn-glass {
    background: rgba(255, 255, 255, 0.15);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(10px);
}

.hero-btn-glass:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateY(-2px);
    color: #ffffff;
}

.hero-btn-gold {
    background: linear-gradient(135deg, #ffb703 0%, #fb8500 100%);
    color: #070a1c;
    box-shadow: 0 8px 24px rgba(255, 183, 3, 0.4);
}

.hero-btn-gold:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 32px rgba(255, 183, 3, 0.55);
    color: #070a1c;
}

.stats-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 18px;
    margin-bottom: 28px;
}

.stat-card-modern {
    position: relative;
    background: #ffffff;
    border: 1px solid rgba(13, 92, 99, 0.08);
    border-radius: 20px;
    padding: 22px;
    transition: all 0.4s ease;
    overflow: hidden;
    isolation: isolate;
    box-shadow: 0 2px 12px rgba(13, 92, 99, 0.04);
}

.stat-card-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: var(--card-accent, linear-gradient(90deg, #0d5c63, #14a0ab));
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s;
}

.stat-card-modern:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 50px rgba(13, 92, 99, 0.12);
    border-color: rgba(20, 160, 171, 0.25);
}

.stat-card-modern:hover::before {
    transform: scaleX(1);
}

.stat-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
}

.stat-icon-modern {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: grid;
    place-items: center;
    font-size: 1.15rem;
    color: #ffffff;
    position: relative;
    overflow: hidden;
    transition: transform 0.4s;
}

.stat-card-modern:hover .stat-icon-modern {
    transform: scale(1.08) rotate(-6deg);
}

.stat-icon-modern.teal {
    background: linear-gradient(135deg, #0d5c63, #14a0ab);
    box-shadow: 0 8px 24px rgba(20, 160, 171, 0.35);
}

.stat-icon-modern.pink {
    background: linear-gradient(135deg, #ff006e, #8338ec);
    box-shadow: 0 8px 24px rgba(255, 0, 110, 0.35);
}

.stat-icon-modern.green {
    background: linear-gradient(135deg, #06d6a0, #14a0ab);
    box-shadow: 0 8px 24px rgba(6, 214, 160, 0.35);
}

.stat-icon-modern.gold {
    background: linear-gradient(135deg, #ffb703, #fb8500);
    box-shadow: 0 8px 24px rgba(255, 183, 3, 0.35);
}

.stat-trend {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 0.7rem;
    font-weight: 700;
    padding: 4px 9px;
    border-radius: 8px;
    background: rgba(6, 214, 160, 0.12);
    color: #0d9b6c;
}

.stat-trend.down {
    background: rgba(255, 0, 110, 0.1);
    color: #d63384;
}

.stat-label-modern {
    font-size: 0.78rem;
    color: #6b7f95;
    font-weight: 700;
    letter-spacing: 0.3px;
    margin-bottom: 6px;
    text-transform: uppercase;
}

.stat-value-modern {
    font-size: clamp(1.6rem, 3vw, 2.1rem);
    font-weight: 800;
    color: #1a2a3a;
    line-height: 1;
    letter-spacing: -0.02em;
}

.stat-footer-modern {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 12px;
    font-size: 0.72rem;
    color: #7a8399;
    font-weight: 500;
}

.stat-footer-modern i {
    font-size: 0.7rem;
    color: #14a0ab;
}

.content-grid {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 20px;
    margin-bottom: 24px;
}

.card-modern {
    background: #ffffff;
    border: 1px solid rgba(13, 92, 99, 0.08);
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.3s;
    box-shadow: 0 2px 12px rgba(13, 92, 99, 0.04);
}

.card-modern:hover {
    border-color: rgba(20, 160, 171, 0.2);
    box-shadow: 0 8px 30px rgba(13, 92, 99, 0.08);
}

.card-modern-header {
    padding: 20px 24px;
    border-bottom: 1px solid rgba(13, 92, 99, 0.06);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    position: relative;
}

.card-modern-header::before {
    content: '';
    position: absolute;
    left: 24px;
    right: 24px;
    top: 0;
    height: 2px;
    background: linear-gradient(90deg, #14a0ab, #8338ec, #ff006e);
    border-radius: 2px;
    opacity: 0.6;
}

.card-modern-title {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 1.02rem;
    font-weight: 800;
    color: #1a2a3a;
    letter-spacing: -0.01em;
}

.card-modern-title-icon {
    width: 32px;
    height: 32px;
    border-radius: 9px;
    background: rgba(20, 160, 171, 0.12);
    color: #0d5c63;
    display: grid;
    place-items: center;
    font-size: 0.8rem;
    flex-shrink: 0;
}

.card-modern-action {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border-radius: 10px;
    background: rgba(20, 160, 171, 0.1);
    color: #0d5c63;
    font-size: 0.78rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s;
    border: 1px solid rgba(20, 160, 171, 0.2);
}

.card-modern-action:hover {
    background: rgba(20, 160, 171, 0.2);
    color: #0d5c63;
    border-color: rgba(20, 160, 171, 0.4);
    transform: translateX(3px);
}

.card-modern-body {
    padding: 8px;
}

.table-modern {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

.table-modern thead th {
    font-size: 0.72rem;
    font-weight: 800;
    color: #7a8399;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    padding: 12px 16px;
    text-align: left;
    border-bottom: 1px solid rgba(13, 92, 99, 0.06);
    white-space: nowrap;
}

.table-modern tbody tr {
    transition: all 0.3s;
}

.table-modern tbody tr:hover {
    background: rgba(20, 160, 171, 0.05);
}

.table-modern tbody td {
    padding: 14px 16px;
    font-size: 0.86rem;
    color: #3d5266;
    border-bottom: 1px solid rgba(13, 92, 99, 0.04);
    font-weight: 500;
    vertical-align: middle;
}

.table-modern tbody tr:last-child td {
    border-bottom: none;
}

.table-student-name {
    display: flex;
    align-items: center;
    gap: 10px;
}

.table-avatar {
    width: 32px;
    height: 32px;
    border-radius: 9px;
    background: linear-gradient(135deg, #0d5c63, #14a0ab);
    color: #ffffff;
    display: grid;
    place-items: center;
    font-weight: 800;
    font-size: 0.78rem;
    flex-shrink: 0;
}

.table-name-text {
    color: #1a2a3a;
    font-weight: 700;
    font-size: 0.86rem;
}

.table-issue {
    max-width: 260px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    color: #6b7f95;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    border-radius: 100px;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.3px;
    text-transform: uppercase;
}

.status-badge i {
    font-size: 0.55rem;
}

.status-badge.success {
    background: rgba(6, 214, 160, 0.12);
    color: #0d9b6c;
    border: 1px solid rgba(6, 214, 160, 0.25);
}

.status-badge.warning {
    background: rgba(255, 183, 3, 0.12);
    color: #d48a00;
    border: 1px solid rgba(255, 183, 3, 0.3);
}

.status-badge.info {
    background: rgba(58, 134, 255, 0.1);
    color: #2d7fc4;
    border: 1px solid rgba(58, 134, 255, 0.25);
}

.empty-state-modern {
    padding: 40px 20px;
    text-align: center;
    color: #7a8399;
}

.empty-state-modern-icon {
    width: 60px;
    height: 60px;
    border-radius: 18px;
    background: rgba(20, 160, 171, 0.1);
    display: grid;
    place-items: center;
    margin: 0 auto 14px;
    color: #0d5c63;
    font-size: 1.4rem;
}

.empty-state-modern h6 {
    color: #3d5266;
    font-size: 0.92rem;
    font-weight: 700;
    margin-bottom: 4px;
}

.empty-state-modern p {
    font-size: 0.8rem;
    margin: 0;
    color: #7a8399;
}

.quick-menu {
    display: flex;
    flex-direction: column;
    gap: 10px;
    padding: 16px;
}

.quick-menu-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 16px;
    border-radius: 14px;
    background: #f8fafc;
    border: 1px solid rgba(13, 92, 99, 0.06);
    text-decoration: none;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.quick-menu-item:hover {
    transform: translateX(6px);
    background: rgba(20, 160, 171, 0.06);
    border-color: rgba(20, 160, 171, 0.25);
    box-shadow: 0 6px 20px rgba(13, 92, 99, 0.08);
}

.quick-menu-item::before {
    content: '';
    position: absolute;
    left: 0;
    top: 20%;
    bottom: 20%;
    width: 3px;
    border-radius: 0 3px 3px 0;
    background: var(--item-accent, #14a0ab);
    transform: scaleY(0);
    transition: transform 0.3s;
}

.quick-menu-item:hover::before {
    transform: scaleY(1);
}

.quick-menu-icon {
    width: 40px;
    height: 40px;
    border-radius: 11px;
    display: grid;
    place-items: center;
    font-size: 0.95rem;
    color: #ffffff;
    flex-shrink: 0;
    transition: all 0.3s;
}

.quick-menu-item:hover .quick-menu-icon {
    transform: scale(1.1) rotate(-5deg);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

.quick-menu-icon.teal {
    background: linear-gradient(135deg, #0d5c63, #14a0ab);
    box-shadow: 0 4px 12px rgba(20, 160, 171, 0.3);
}

.quick-menu-icon.pink {
    background: linear-gradient(135deg, #ff006e, #8338ec);
    box-shadow: 0 4px 12px rgba(255, 0, 110, 0.3);
}

.quick-menu-icon.green {
    background: linear-gradient(135deg, #06d6a0, #14a0ab);
    box-shadow: 0 4px 12px rgba(6, 214, 160, 0.3);
}

.quick-menu-icon.gold {
    background: linear-gradient(135deg, #ffb703, #fb8500);
    box-shadow: 0 4px 12px rgba(255, 183, 3, 0.3);
}

.quick-menu-content {
    flex: 1;
    min-width: 0;
}

.quick-menu-title {
    color: #1a2a3a;
    font-weight: 800;
    font-size: 0.88rem;
    margin: 0;
    line-height: 1.2;
}

.quick-menu-desc {
    color: #7a8399;
    font-size: 0.74rem;
    margin-top: 3px;
    font-weight: 500;
}

.quick-menu-arrow {
    color: #7a8399;
    font-size: 0.75rem;
    transition: all 0.3s;
}

.quick-menu-item:hover .quick-menu-arrow {
    color: #14a0ab;
    transform: translateX(3px);
}

@media (max-width: 1100px) {
    .content-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .dashboard-hero {
        padding: 24px 20px;
        border-radius: 20px;
    }

    .hero-actions {
        width: 100%;
    }

    .hero-btn {
        flex: 1;
        justify-content: center;
    }

    .stats-row {
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 12px;
    }

    .stat-card-modern {
        padding: 18px;
        border-radius: 16px;
    }

    .stat-icon-modern {
        width: 42px;
        height: 42px;
        font-size: 1rem;
    }

    .card-modern-header {
        padding: 16px 18px;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .table-modern {
        min-width: 760px;
    }
}

@media (max-width: 480px) {
    .stats-row {
        grid-template-columns: 1fr 1fr;
    }

    .hero-title {
        font-size: 1.3rem;
    }
}

/* Pedoman poin pelanggaran tata tertib peserta didik */
.content-grid.guide-grid {
    grid-template-columns: minmax(0, 1fr);
}

.guide-subtitle {
    margin: 5px 0 0;
    color: #7a8399;
    font-size: 0.78rem;
    font-weight: 500;
}

.guide-body {
    padding: 22px;
}

.guide-threshold {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px 20px;
    margin-bottom: 18px;
    border: 1px solid rgba(255, 183, 3, 0.35);
    border-radius: 16px;
    background: linear-gradient(135deg, rgba(255, 183, 3, 0.13), rgba(251, 133, 0, 0.07));
}

.guide-threshold-icon {
    width: 44px;
    height: 44px;
    display: grid;
    place-items: center;
    flex: 0 0 44px;
    border-radius: 13px;
    color: #9a5b00;
    background: rgba(255, 183, 3, 0.2);
    font-size: 1.1rem;
}

.guide-threshold-label {
    display: block;
    color: #77551a;
    font-size: 0.78rem;
    font-weight: 700;
}

.guide-threshold-value {
    display: block;
    margin-top: 2px;
    color: #8a4b00;
    font-size: 1.35rem;
    font-weight: 800;
    line-height: 1.15;
}

.guide-note {
    margin: 0 0 18px;
    color: #6b7f95;
    font-size: 0.82rem;
    line-height: 1.6;
}

.discipline-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
}

.discipline-point-card {
    min-width: 0;
    padding: 18px 18px 16px;
    border: 1px solid rgba(13, 92, 99, 0.1);
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 2px 10px rgba(13, 92, 99, 0.035);
}

.discipline-point-heading {
    display: flex;
    align-items: center;
    gap: 10px;
    padding-bottom: 12px;
    margin-bottom: 12px;
    border-bottom: 1px solid rgba(13, 92, 99, 0.08);
}

.discipline-point-number {
    width: 36px;
    height: 36px;
    display: grid;
    place-items: center;
    flex: 0 0 36px;
    border-radius: 11px;
    color: #fff;
    background: linear-gradient(135deg, #0d5c63, #14a0ab);
    font-size: 0.82rem;
    font-weight: 800;
}

.discipline-point-title {
    margin: 0;
    color: #1a2a3a;
    font-size: 0.95rem;
    font-weight: 800;
}

.discipline-point-list {
    margin: 0;
    padding-left: 22px;
    color: #3d5266;
    font-size: 0.81rem;
    line-height: 1.55;
}

.discipline-point-list li {
    padding-left: 3px;
    margin-bottom: 8px;
}

.discipline-point-list li:last-child {
    margin-bottom: 0;
}

@media (max-width: 1100px) {
    .discipline-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .guide-body {
        padding: 16px;
    }

    .discipline-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .discipline-point-card {
        padding: 16px;
    }
}

</style>

<div class="dashboard-modern">

    <div class="dashboard-hero">
        <div class="hero-content">

            <div class="hero-text">
                <div class="hero-badge">
                    <span class="live-dot"></span>
                    Dashboard Guru BK
                </div>

                <h1 class="hero-title">
                    Selamat Datang, {{ auth()->user()->nama ?? auth()->user()->username ?? 'Guru BK' }} 👋
                </h1>

                <p class="hero-subtitle">
                    Berikut ringkasan aktivitas bimbingan konseling siswa.
                </p>
            </div>

            <div class="hero-actions">
                <a href="{{ route('guru_bk.siswa.index') }}" class="hero-btn hero-btn-glass">
                    <i class="fas fa-users"></i>
                    Data Siswa
                </a>

                <a href="{{ route('guru_bk.konseling.create') }}" class="hero-btn hero-btn-gold">
                    <i class="fas fa-plus"></i>
                    Tambah Konseling
                </a>
            </div>

        </div>
    </div>

    <div class="stats-row">

        <div class="stat-card-modern" style="--card-accent: linear-gradient(90deg, #0d5c63, #14a0ab);">
            <div class="stat-card-header">
                <div class="stat-icon-modern teal">
                    <i class="fas fa-users"></i>
                </div>

                <span class="stat-trend">
                    <i class="fas fa-arrow-up"></i>
                    Aktif
                </span>
            </div>

            <div class="stat-label-modern">Total Siswa</div>

            <div class="stat-value-modern">
                {{ $jumlahSiswa ?? 0 }}
            </div>

            <div class="stat-footer-modern">
                <i class="fas fa-user-graduate"></i>
                Siswa terdaftar
            </div>
        </div>

        <div class="stat-card-modern" style="--card-accent: linear-gradient(90deg, #ff006e, #8338ec);">
            <div class="stat-card-header">
                <div class="stat-icon-modern pink">
                    <i class="fas fa-comments"></i>
                </div>

                <span class="stat-trend">
                    <i class="fas fa-arrow-up"></i>
                    Total
                </span>
            </div>

            <div class="stat-label-modern">Konseling</div>

            <div class="stat-value-modern">
                {{ $jumlahKonseling ?? 0 }}
            </div>

            <div class="stat-footer-modern">
                <i class="fas fa-comment-dots"></i>
                Sesi konseling
            </div>
        </div>

        <div class="stat-card-modern" style="--card-accent: linear-gradient(90deg, #06d6a0, #14a0ab);">
            <div class="stat-card-header">
                <div class="stat-icon-modern green">
                    <i class="fas fa-clipboard-check"></i>
                </div>

                <span class="stat-trend">
                    <i class="fas fa-check"></i>
                    Monitoring
                </span>
            </div>

            <div class="stat-label-modern">Tindak Lanjut</div>

            <div class="stat-value-modern">
                {{ $jumlahTindakLanjut ?? 0 }}
            </div>

            <div class="stat-footer-modern">
                <i class="fas fa-check-circle"></i>
                Telah ditindaklanjuti
            </div>
        </div>

        <div class="stat-card-modern" style="--card-accent: linear-gradient(90deg, #ffb703, #fb8500);">
            <div class="stat-card-header">
                <div class="stat-icon-modern gold">
                    <i class="fas fa-triangle-exclamation"></i>
                </div>

                <span class="stat-trend down">
                    <i class="fas fa-clock"></i>
                    Data
                </span>
            </div>

            <div class="stat-label-modern">Data Pelanggaran</div>

            <div class="stat-value-modern">
                {{ $jumlahPelanggaran ?? 0 }}
            </div>

            <div class="stat-footer-modern">
                <i class="fas fa-exclamation-circle"></i>
                Catatan pelanggaran siswa
            </div>
        </div>

    </div>

    <div class="content-grid guide-grid">

        <section class="card-modern">
            <div class="card-modern-header">
                <div>
                    <div class="card-modern-title">
                        <div class="card-modern-title-icon">
                            <i class="fas fa-scale-balanced"></i>
                        </div>
                        Pedoman Poin Pelanggaran Tata Tertib Peserta Didik
                    </div>
                    <p class="guide-subtitle">Daftar jenis pelanggaran dan bobot poin sesuai ketentuan sekolah.</p>
                </div>
            </div>

            <div class="card-modern-body guide-body">

                <div class="guide-threshold">
                    <div class="guide-threshold-icon">
                        <i class="fas fa-user-group"></i>
                    </div>
                    <div>
                        <span class="guide-threshold-label">Batas skor pemanggilan orang tua</span>
                        <strong class="guide-threshold-value">15 poin</strong>
                    </div>
                </div>

                <p class="guide-note">
                    Setiap jenis pelanggaran memiliki bobot poin sebagaimana tercantum pada masing-masing kategori.
                </p>

                <div class="discipline-grid">

                    <article class="discipline-point-card">
                        <div class="discipline-point-heading">
                            <span class="discipline-point-number">1</span>
                            <h3 class="discipline-point-title">Poin 1</h3>
                        </div>
                        <ol class="discipline-point-list">
                            <li>Datang terlambat.</li>
                            <li>Membuang sampah dan meludah sembarangan.</li>
                            <li>Atribut tidak rapi atau tidak lengkap.</li>
                            <li>Tidak melaksanakan piket.</li>
                        </ol>
                    </article>

                    <article class="discipline-point-card">
                        <div class="discipline-point-heading">
                            <span class="discipline-point-number">2</span>
                            <h3 class="discipline-point-title">Poin 2</h3>
                        </div>
                        <ol class="discipline-point-list">
                            <li>Keluar dari kelas tanpa izin.</li>
                            <li><strong>(PUTRA)</strong> Kuku panjang atau dicat; memakai gelang, anting, kalung, cincin, atau gelang kaki.</li>
                            <li><strong>(PUTRI)</strong> Menggunakan makeup, berkuku panjang, atau memakai perhiasan.</li>
                            <li>Memakai seragam tidak sesuai ketentuan sekolah.</li>
                            <li>Membuat kegaduhan di kelas.</li>
                            <li>Mencorat-coret seragam sendiri atau milik orang lain.</li>
                            <li>Model rambut tidak sesuai aturan pesantren (tidak rapi, gondrong, atau bergaris).</li>
                            <li>Tidak masuk sekolah tanpa keterangan atau pulang sebelum waktunya tanpa izin.</li>
                            <li>Tidak membawa buku pelajaran atau tidak mengerjakan PR.</li>
                            <li>Alis bergaris atau berpenampilan premanisme.</li>
                            <li>Duduk di jendela atau pagar.</li>
                        </ol>
                    </article>

                    <article class="discipline-point-card">
                        <div class="discipline-point-heading">
                            <span class="discipline-point-number">3</span>
                            <h3 class="discipline-point-title">Poin 3</h3>
                        </div>
                        <ol class="discipline-point-list">
                            <li>Tidak masuk sekolah tanpa keterangan.</li>
                            <li>Tidak hadir dalam kegiatan sekolah.</li>
                            <li>Berada di luar kelas saat jam pelajaran berlangsung.</li>
                            <li>Tidak mengindahkan nasihat guru.</li>
                            <li>Memakai sandal saat jam aktif sekolah.</li>
                        </ol>
                    </article>

                    <article class="discipline-point-card">
                        <div class="discipline-point-heading">
                            <span class="discipline-point-number">4</span>
                            <h3 class="discipline-point-title">Poin 4</h3>
                        </div>
                        <ol class="discipline-point-list">
                            <li>Berbohong, membuat, atau membantu menyampaikan pernyataan palsu.</li>
                            <li>Merusak sarana dan prasarana sekolah.</li>
                            <li>Menyontek atau memberi contekan.</li>
                            <li>Menggunakan cat rambut.</li>
                        </ol>
                    </article>

                    <article class="discipline-point-card">
                        <div class="discipline-point-heading">
                            <span class="discipline-point-number">5</span>
                            <h3 class="discipline-point-title">Poin 5</h3>
                        </div>
                        <ol class="discipline-point-list">
                            <li>Menerima tamu dari luar tanpa izin sekolah.</li>
                            <li>Mengambil milik orang lain secara tidak sah.</li>
                            <li>Mengganggu kelas lain.</li>
                            <li>Melompat melalui jendela.</li>
                            <li>Berkelahi antar teman atau dengan siswa sekolah lain.</li>
                            <li>Mengoperasikan HP, flashdisk, atau headset (disita).</li>
                            <li>Meminta uang secara paksa, dengan ancaman, atau intimidasi kepada teman dan orang lain.</li>
                        </ol>
                    </article>

                    <article class="discipline-point-card">
                        <div class="discipline-point-heading">
                            <span class="discipline-point-number">6</span>
                            <h3 class="discipline-point-title">Poin 6</h3>
                        </div>
                        <ol class="discipline-point-list">
                            <li>BAB/BAK di sekolah.</li>
                            <li>Berkelahi yang melibatkan teman/geng.</li>
                            <li>Bersikap atau berkata kotor, mengolok-olok, atau menggoda guru/staf.</li>
                            <li>Melakukan perundungan (bullying) dan penganiayaan.</li>
                            <li>Memalsukan surat atau tanda tangan kepala sekolah, wali kelas, guru, dan staf.</li>
                            <li>Mengubah atau memalsukan rapor.</li>
                            <li>Menyalahgunakan uang sekolah, tabungan, atau uang dari orang tua.</li>
                            <li>Merokok atau membantu teman merokok di dalam/luar sekolah (rokok, rokok elektronik, dan lain-lain).</li>
                            <li>Tidak mengikuti ujian tanpa keterangan.</li>
                        </ol>
                    </article>

                    <article class="discipline-point-card">
                        <div class="discipline-point-heading">
                            <span class="discipline-point-number">7</span>
                            <h3 class="discipline-point-title">Poin 7</h3>
                        </div>
                        <ol class="discipline-point-list">
                            <li>Membawa senjata tajam.</li>
                            <li>Membawa atau membaca buku, novel, atau sejenisnya yang bersifat pornografi.</li>
                            <li>Menonton film yang mengandung unsur pornografi di kelas.</li>
                        </ol>
                    </article>

                    <article class="discipline-point-card">
                        <div class="discipline-point-heading">
                            <span class="discipline-point-number">8</span>
                            <h3 class="discipline-point-title">Poin 8</h3>
                        </div>
                        <ol class="discipline-point-list">
                            <li>Terbukti berpacaran dengan sesama siswa/i SMK.</li>
                            <li>Melakukan chat, DM, inbox, atau message antara siswa dan siswi SMK.</li>
                            <li>Membuka aplikasi WhatsApp, Instagram, Facebook, atau aplikasi lain yang dilarang oleh sekolah.</li>
                            <li>Berbicara, duduk-duduk, dan aktivitas sejenis antara putra dan putri.</li>
                            <li>Mengoperasikan laptop di luar jam sekolah.</li>
                        </ol>
                    </article>

                    <article class="discipline-point-card">
                        <div class="discipline-point-heading">
                            <span class="discipline-point-number">9</span>
                            <h3 class="discipline-point-title">Poin 9</h3>
                        </div>
                        <ol class="discipline-point-list">
                            <li>Berurusan dengan pihak berwajib.</li>
                            <li>Terbukti membawa dan/atau mengonsumsi minuman keras, narkoba, atau barang terlarang lainnya.</li>
                            <li>Melakukan tindak asusila di dalam/luar sekolah.</li>
                        </ol>
                    </article>

                </div>
            </div>
        </section>

    </div>

</div>

@endsection
