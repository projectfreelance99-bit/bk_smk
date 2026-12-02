@php

    $role = auth()->user()->role;


    $dashboardRoute = match($role) {

        'admin' => 'admin.dashboard',

        'guru_bk' => 'guru_bk.dashboard',

        'wali_kelas' => 'wali_kelas.dashboard',

        default => 'login'

    };



    $roleLabel = match($role) {

        'admin' => 'Administrator',

        'guru_bk' => 'Guru BK',

        'wali_kelas' => 'Wali Kelas',

        default => 'Pengguna'

    };



    $roleColor = match($role) {

        'admin' => 'linear-gradient(135deg, #0d5c63, #14a0ab)',

        'guru_bk' => 'linear-gradient(135deg, #ff006e, #8338ec)',

        'wali_kelas' => 'linear-gradient(135deg, #ffb703, #fb8500)',

        default => 'linear-gradient(135deg, #0d5c63, #14a0ab)'

    };



    $userInitial = strtoupper(
        substr(auth()->user()->nama ?? 'U', 0, 1)
    );

@endphp

<style>
.sidebar-modern {
    position: fixed;
    top: 0;
    left: 0;
    width: 270px;
    height: 100vh;
    background: linear-gradient(180deg, #070a1c 0%, #0a0e27 50%, #0d1a2e 100%);
    border-right: 1px solid rgba(20, 160, 171, 0.12);
    display: flex;
    flex-direction: column;
    z-index: 1000;
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    overflow: hidden;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
}

.sidebar-modern::before {
    content: '';
    position: absolute;
    top: -100px;
    right: -80px;
    width: 220px;
    height: 220px;
    background: radial-gradient(circle, rgba(20, 160, 171, 0.35), transparent 70%);
    border-radius: 50%;
    filter: blur(60px);
    pointer-events: none;
    z-index: 0;
}

.sidebar-modern::after {
    content: '';
    position: absolute;
    bottom: -100px;
    left: -80px;
    width: 200px;
    height: 200px;
    background: radial-gradient(circle, rgba(131, 56, 236, 0.25), transparent 70%);
    border-radius: 50%;
    filter: blur(60px);
    pointer-events: none;
    z-index: 0;
}

.sidebar-grid {
    position: absolute;
    inset: 0;
    opacity: 0.06;
    background-image:
        linear-gradient(rgba(20, 160, 171, 0.6) 1px, transparent 1px),
        linear-gradient(90deg, rgba(20, 160, 171, 0.6) 1px, transparent 1px);
    background-size: 40px 40px;
    pointer-events: none;
    z-index: 0;
}

.sidebar-toggle {
    position: absolute;
    top: 22px;
    right: 16px;
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: #a0a8bd;
    display: none;
    place-items: center;
    cursor: pointer;
    z-index: 10;
    transition: all 0.3s;
    font-size: 0.72rem;
    padding: 0;
}

.sidebar-toggle:hover {
    background: linear-gradient(135deg, #0d5c63, #14a0ab);
    color: #070a1c;
    border-color: transparent;
    transform: scale(1.08);
    box-shadow: 0 6px 18px rgba(20, 160, 171, 0.5);
}

.sidebar-toggle i {
    transition: transform 0.3s;
    line-height: 1;
}

.sidebar-header {
    position: relative;
    z-index: 2;
    padding: 20px 18px;
    border-bottom: 1px solid rgba(20, 160, 171, 0.1);
    flex-shrink: 0;
}

.sidebar-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    transition: transform 0.3s;
    padding-right: 42px;
}

.sidebar-brand:hover {
    transform: translateY(-2px);
}

.sidebar-brand-logo {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: linear-gradient(135deg, #0d5c63 0%, #14a0ab 100%);
    display: grid;
    place-items: center;
    padding: 5px;
    box-shadow: 0 8px 24px rgba(20, 160, 171, 0.4);
    position: relative;
    overflow: hidden;
    flex-shrink: 0;
}

.sidebar-brand-logo img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    position: relative;
    z-index: 1;
}

.sidebar-brand-logo::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, transparent 40%, rgba(255,255,255,0.4) 50%, transparent 60%);
    transform: translateX(-100%);
    animation: sidebarShine 3s infinite;
    pointer-events: none;
    z-index: 2;
}

@keyframes sidebarShine {
    100% { transform: translateX(100%); }
}

.sidebar-brand-text {
    display: flex;
    flex-direction: column;
    line-height: 1.2;
    min-width: 0;
}

.sidebar-brand-text .brand-title {
    color: #e8ecf5;
    font-size: 12.5px;
    font-weight: 800;
    letter-spacing: 0.3px;
    white-space: nowrap;
    font-family: 'Space Grotesk', sans-serif;
}

.sidebar-brand-text .brand-subtitle {
    color: #7a8399;
    font-size: 9px;
    letter-spacing: 1px;
    margin-top: 3px;
    font-weight: 600;
    text-transform: uppercase;
}

.sidebar-user {
    position: relative;
    z-index: 2;
    margin: 16px 14px 8px;
    padding: 14px;
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: all 0.3s;
    backdrop-filter: blur(10px);
}

.sidebar-user:hover {
    background: rgba(255, 255, 255, 0.07);
    border-color: rgba(20, 160, 171, 0.3);
    transform: translateY(-2px);
}

.sidebar-user-avatar {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: var(--role-color, linear-gradient(135deg, #0d5c63, #14a0ab));
    display: grid;
    place-items: center;
    color: #070a1c;
    font-weight: 800;
    font-size: 1.1rem;
    font-family: 'Space Grotesk', sans-serif;
    box-shadow: 0 8px 20px rgba(20, 160, 171, 0.35);
    flex-shrink: 0;
    position: relative;
    overflow: hidden;
}

.sidebar-user-avatar::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, transparent 40%, rgba(255,255,255,0.4) 50%, transparent 60%);
    transform: translateX(-100%);
    animation: sidebarShine 3s infinite;
    pointer-events: none;
}

.sidebar-user-info {
    flex: 1;
    min-width: 0;
}

.sidebar-user-name {
    color: #e8ecf5;
    font-size: 13px;
    font-weight: 700;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.3;
}

.sidebar-user-role {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 9.5px;
    font-weight: 700;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    padding: 3px 8px;
    border-radius: 6px;
    background: var(--role-color, linear-gradient(135deg, #0d5c63, #14a0ab));
    color: #070a1c;
    margin-top: 4px;
}

.sidebar-user-role i {
    font-size: 8px;
}

.sidebar-nav {
    position: relative;
    z-index: 2;
    flex: 1;
    overflow-y: auto;
    overflow-x: hidden;
    padding: 8px 14px 20px;
    scrollbar-width: thin;
    scrollbar-color: rgba(20, 160, 171, 0.3) transparent;
}

.sidebar-nav::-webkit-scrollbar {
    width: 4px;
}

.sidebar-nav::-webkit-scrollbar-track {
    background: transparent;
}

.sidebar-nav::-webkit-scrollbar-thumb {
    background: rgba(20, 160, 171, 0.3);
    border-radius: 4px;
}

.sidebar-nav::-webkit-scrollbar-thumb:hover {
    background: rgba(20, 160, 171, 0.5);
}

.nav-section-label {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 16px 12px 8px;
    font-size: 9.5px;
    font-weight: 800;
    color: #7a8399;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    position: relative;
}

.nav-section-label::after {
    content: '';
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, rgba(20, 160, 171, 0.2), transparent);
}

.nav-section-label .dot {
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: linear-gradient(135deg, #14a0ab, #8338ec);
    box-shadow: 0 0 8px rgba(20, 160, 171, 0.6);
}

.sidebar-nav-item {
    margin-bottom: 4px;
}

.sidebar-nav-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 12px;
    border-radius: 12px;
    color: #a0a8bd;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    border: none;
    background: transparent;
    width: 100%;
    text-align: left;
    cursor: pointer;
    font-family: inherit;
}

.sidebar-nav-link:hover {
    background: rgba(20, 160, 171, 0.1);
    color: #e8ecf5;
    transform: translateX(4px);
}

.sidebar-nav-link:hover .sidebar-nav-icon {
    background: linear-gradient(135deg, #14a0ab, #0d5c63);
    color: #070a1c;
    transform: scale(1.08) rotate(-5deg);
    box-shadow: 0 6px 18px rgba(20, 160, 171, 0.5);
}

.sidebar-nav-link.active {
    background: linear-gradient(135deg, rgba(20, 160, 171, 0.2), rgba(131, 56, 236, 0.15));
    color: #e8ecf5;
    border: 1px solid rgba(20, 160, 171, 0.3);
    box-shadow: 0 8px 24px rgba(20, 160, 171, 0.15);
}

.sidebar-nav-link.active::before {
    content: '';
    position: absolute;
    left: 0;
    top: 20%;
    bottom: 20%;
    width: 3px;
    border-radius: 0 3px 3px 0;
    background: linear-gradient(180deg, #14a0ab, #8338ec);
    box-shadow: 0 0 12px rgba(20, 160, 171, 0.6);
}

.sidebar-nav-link.active .sidebar-nav-icon {
    background: linear-gradient(135deg, #14a0ab, #0d5c63);
    color: #070a1c;
    box-shadow: 0 6px 18px rgba(20, 160, 171, 0.5);
}

.sidebar-nav-icon {
    width: 32px;
    height: 32px;
    border-radius: 9px;
    background: rgba(20, 160, 171, 0.1);
    display: grid;
    place-items: center;
    color: #14a0ab;
    font-size: 0.85rem;
    flex-shrink: 0;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.sidebar-nav-text {
    flex: 1;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.sidebar-logout {
    color: #ff5599 !important;
}

.sidebar-logout:hover {
    background: rgba(255, 0, 110, 0.12) !important;
    color: #ff5599 !important;
}

.sidebar-logout .sidebar-nav-icon {
    background: rgba(255, 0, 110, 0.15);
    color: #ff5599;
}

.sidebar-logout:hover .sidebar-nav-icon {
    background: linear-gradient(135deg, #ff006e, #8338ec);
    color: #070a1c;
    box-shadow: 0 6px 18px rgba(255, 0, 110, 0.5);
}

.sidebar-footer {
    position: relative;
    z-index: 2;
    padding: 12px 14px 16px;
    border-top: 1px solid rgba(20, 160, 171, 0.1);
    flex-shrink: 0;
}

.sidebar-footer-text {
    color: #7a8399;
    font-size: 9.5px;
    font-weight: 600;
    text-align: center;
    letter-spacing: 0.5px;
}

.sidebar-footer-text .heart {
    color: #ff006e;
}

.sidebar-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(7, 10, 28, 0.65);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    z-index: 999;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s, visibility 0.3s;
    cursor: pointer;
}

.sidebar-modern.collapsed {
    width: 78px;
}

.sidebar-modern.collapsed .sidebar-brand-text,
.sidebar-modern.collapsed .sidebar-user-info,
.sidebar-modern.collapsed .sidebar-nav-text,
.sidebar-modern.collapsed .nav-section-label,
.sidebar-modern.collapsed .sidebar-footer-text,
.sidebar-modern.collapsed .sidebar-toggle {
    display: none;
}

.sidebar-modern.collapsed .sidebar-brand {
    justify-content: center;
    padding-right: 0;
}

.sidebar-modern.collapsed .sidebar-user {
    justify-content: center;
    padding: 10px;
    margin: 16px 12px 8px;
}

.sidebar-modern.collapsed .sidebar-nav-link {
    justify-content: center;
    padding: 11px 8px;
}

@media (max-width: 991px) {
    .sidebar-modern {
        transform: translateX(-100%);
        box-shadow: 20px 0 60px rgba(0, 0, 0, 0.6);
        width: 280px;
    }

    .sidebar-modern.open {
        transform: translateX(0);
    }

    .sidebar-modern.open ~ .sidebar-backdrop {
        opacity: 1;
        visibility: visible;
    }

    .sidebar-toggle {
        display: grid;
        right: 16px;
    }

    .sidebar-brand {
        padding-right: 46px;
    }
}

@media (max-width: 480px) {
    .sidebar-modern {
        width: 260px;
    }

    .sidebar-toggle {
        width: 32px;
        height: 32px;
        top: 20px;
        right: 14px;
    }

    .sidebar-user {
        margin: 14px 12px 6px;
        padding: 12px;
    }

    .sidebar-user-avatar {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }

    .sidebar-user-name {
        font-size: 12px;
    }

    .sidebar-nav {
        padding: 6px 12px 16px;
    }

    .sidebar-nav-link {
        font-size: 12.5px;
        padding: 10px 11px;
    }
}
</style>

<aside class="sidebar-modern" id="sidebarModern" style="--role-color: {{ $roleColor }}">

    <div class="sidebar-grid"></div>

    <button class="sidebar-toggle" id="sidebarToggle" type="button" aria-label="Toggle Sidebar">
        <i class="fas fa-xmark" id="sidebarToggleIcon"></i>
    </button>


    <div class="sidebar-header">

        <a href="{{ route($dashboardRoute) }}" class="sidebar-brand">

            <div class="sidebar-brand-logo">
                <img src="{{ asset('logosmk.png') }}" alt="Logo SMK Nurul Qarnain">
            </div>

            <div class="sidebar-brand-text">

                <span class="brand-title">
                    SMK NURUL QARNAIN
                </span>

                <span class="brand-subtitle">
                    Sistem Informasi BK
                </span>

            </div>

        </a>

    </div>


    <div class="sidebar-user">

        <div class="sidebar-user-avatar" style="--role-color: {{ $roleColor }}">
            {{ $userInitial }}
        </div>

        <div class="sidebar-user-info">

            <div class="sidebar-user-name">
                {{ auth()->user()->nama ?? auth()->user()->username ?? 'User' }}
            </div>

            <div class="sidebar-user-role">
                <i class="fa-solid fa-circle-user"></i>
                {{ $roleLabel }}
            </div>

        </div>

    </div>


    <nav class="sidebar-nav">

        <div class="nav-section-label">
            <span class="dot"></span>
            Menu Utama
        </div>


        <div class="sidebar-nav-item">

            <a href="{{ route($dashboardRoute) }}"
               class="sidebar-nav-link {{ request()->routeIs('admin.dashboard', 'guru_bk.dashboard', 'wali_kelas.dashboard') ? 'active' : '' }}">

                <div class="sidebar-nav-icon">
                    <i class="fas fa-home"></i>
                </div>

                <span class="sidebar-nav-text">
                    Dashboard
                </span>

            </a>

        </div>


        {{-- ================= ADMIN ================= --}}
        @if($role === 'admin')

            <div class="nav-section-label">
                <span class="dot"></span>
                Administrator
            </div>

            <div class="sidebar-nav-item">
                <a href="{{ route('admin.user.index') }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">

                    <div class="sidebar-nav-icon">
                        <i class="fas fa-users-cog"></i>
                    </div>

                    <span class="sidebar-nav-text">
                        Kelola User
                    </span>

                </a>
            </div>


            <div class="nav-section-label">
                <span class="dot"></span>
                Data Sekolah
            </div>

            <div class="sidebar-nav-item">
                <a href="{{ route('admin.kelas.index') }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}">

                    <div class="sidebar-nav-icon">
                        <i class="fas fa-school"></i>
                    </div>

                    <span class="sidebar-nav-text">
                        Data Kelas
                    </span>

                </a>
            </div>

            <div class="sidebar-nav-item">
                <a href="{{ route('admin.siswa.index') }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">

                    <div class="sidebar-nav-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>

                    <span class="sidebar-nav-text">
                        Data Siswa
                    </span>

                </a>
            </div>


            <div class="nav-section-label">
                <span class="dot"></span>
                Master Data
            </div>

            <div class="sidebar-nav-item">
                <a href="{{ Route::has('admin.jenis_pelanggaran.index') ? route('admin.jenis_pelanggaran.index') : '#' }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.jenis_pelanggaran.*') ? 'active' : '' }} {{ Route::has('admin.jenis_pelanggaran.index') ? '' : 'disabled' }}">

                    <div class="sidebar-nav-icon">
                        <i class="fas fa-list-alt"></i>
                    </div>

                    <span class="sidebar-nav-text">
                        Jenis Pelanggaran
                    </span>

                </a>
            </div>

            <div class="sidebar-nav-item">
                <a href="{{ Route::has('admin.kategori_konseling.index') ? route('admin.kategori_konseling.index') : '#' }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.kategori_konseling.*') ? 'active' : '' }} {{ Route::has('admin.kategori_konseling.index') ? '' : 'disabled' }}">

                    <div class="sidebar-nav-icon">
                        <i class="fas fa-tags"></i>
                    </div>

                    <span class="sidebar-nav-text">
                        Kategori Konseling
                    </span>

                </a>
            </div>


            <div class="nav-section-label">
                <span class="dot"></span>
                Layanan BK
            </div>

            <div class="sidebar-nav-item">
                <a href="{{ route('admin.pelanggaran.index') }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.pelanggaran.*') ? 'active' : '' }}">

                    <div class="sidebar-nav-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>

                    <span class="sidebar-nav-text">
                        Data Pelanggaran
                    </span>

                </a>
            </div>

            <div class="sidebar-nav-item">
                <a href="{{ Route::has('admin.konseling.index') ? route('admin.konseling.index') : '#' }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.konseling.*') ? 'active' : '' }} {{ Route::has('admin.konseling.index') ? '' : 'disabled' }}">

                    <div class="sidebar-nav-icon">
                        <i class="fas fa-comments"></i>
                    </div>

                    <span class="sidebar-nav-text">
                        Konseling Siswa
                    </span>

                </a>
            </div>

            <div class="sidebar-nav-item">
                <a href="{{ Route::has('admin.tindak_lanjut.index') ? route('admin.tindak_lanjut.index') : '#' }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.tindak_lanjut.*') ? 'active' : '' }} {{ Route::has('admin.tindak_lanjut.index') ? '' : 'disabled' }}">

                    <div class="sidebar-nav-icon">
                        <i class="fas fa-clipboard-check"></i>
                    </div>

                    <span class="sidebar-nav-text">
                        Tindak Lanjut
                    </span>

                </a>
            </div>


            <div class="nav-section-label">
                <span class="dot"></span>
                Notifikasi
            </div>

            <div class="sidebar-nav-item">
                <a href="{{ Route::has('admin.notifikasi.index') ? route('admin.notifikasi.index') : '#' }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.notifikasi.*') ? 'active' : '' }} {{ Route::has('admin.notifikasi.index') ? '' : 'disabled' }}">

                    <div class="sidebar-nav-icon">
                        <i class="fab fa-whatsapp"></i>
                    </div>

                    <span class="sidebar-nav-text">
                        Notifikasi WhatsApp
                    </span>

                </a>
            </div>


            <div class="nav-section-label">
                <span class="dot"></span>
                Laporan
            </div>

            <div class="sidebar-nav-item">
                <a href="{{ route('admin.laporan') }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.laporan') ? 'active' : '' }}">

                    <div class="sidebar-nav-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>

                    <span class="sidebar-nav-text">
                        Laporan Sistem
                    </span>

                </a>
            </div>

        @endif



        {{-- ================= GURU BK ================= --}}
        @if($role === 'guru_bk')

            <div class="nav-section-label">
                <span class="dot"></span>
                Guru BK
            </div>


            <div class="sidebar-nav-item">

                <a href="{{ route('guru_bk.siswa.index') }}"
                   class="sidebar-nav-link {{ request()->routeIs('guru_bk.siswa.*') ? 'active' : '' }}">

                    <div class="sidebar-nav-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>

                    <span class="sidebar-nav-text">
                        Data Siswa
                    </span>

                </a>

            </div>


            <div class="sidebar-nav-item">

                <a href="{{ route('guru_bk.konseling.index') }}"
                   class="sidebar-nav-link {{ request()->routeIs('guru_bk.konseling.*') ? 'active' : '' }}">

                    <div class="sidebar-nav-icon">
                        <i class="fas fa-comments"></i>
                    </div>

                    <span class="sidebar-nav-text">
                        Konseling Siswa
                    </span>

                </a>

            </div>


            <div class="sidebar-nav-item">

                <a href="{{ route('guru_bk.tindak_lanjut.index') }}"
                   class="sidebar-nav-link {{ request()->routeIs('guru_bk.tindak_lanjut.*') ? 'active' : '' }}">

                    <div class="sidebar-nav-icon">
                        <i class="fas fa-clipboard-check"></i>
                    </div>

                    <span class="sidebar-nav-text">
                        Tindak Lanjut
                    </span>

                </a>

            </div>


            <div class="sidebar-nav-item">

                <a href="{{ route('guru_bk.template_whatsapp.index') }}"
                   class="sidebar-nav-link {{ request()->routeIs('guru_bk.template_whatsapp.*') ? 'active' : '' }}">

                    <div class="sidebar-nav-icon">
                        <i class="fab fa-whatsapp"></i>
                    </div>

                    <span class="sidebar-nav-text">
                        Template WhatsApp
                    </span>

                </a>

            </div>





            <div class="sidebar-nav-item">

                <a href="{{ route('guru_bk.laporan') }}"
                   class="sidebar-nav-link {{ request()->routeIs('guru_bk.laporan') ? 'active' : '' }}">

                    <div class="sidebar-nav-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>

                    <span class="sidebar-nav-text">
                        Laporan
                    </span>

                </a>

            </div>

        @endif



        {{-- ================= WALI KELAS ================= --}}
        @if($role === 'wali_kelas')

            <div class="nav-section-label">
                <span class="dot"></span>
                Wali Kelas
            </div>


            <div class="sidebar-nav-item">

                <a href="{{ route('wali_kelas.siswa.index') }}"
                   class="sidebar-nav-link {{ request()->routeIs('wali_kelas.siswa.*') ? 'active' : '' }}">

                    <div class="sidebar-nav-icon">
                        <i class="fas fa-users"></i>
                    </div>

                    <span class="sidebar-nav-text">
                        Data Siswa Kelas
                    </span>

                </a>

            </div>


            <div class="sidebar-nav-item">

                <a href="{{ route('wali_kelas.monitoring') }}"
                   class="sidebar-nav-link {{ request()->routeIs('wali_kelas.monitoring') ? 'active' : '' }}">

                    <div class="sidebar-nav-icon">
                        <i class="fas fa-eye"></i>
                    </div>

                    <span class="sidebar-nav-text">
                        Monitoring Siswa
                    </span>

                </a>

            </div>


            <div class="sidebar-nav-item">

                <a href="{{ route('wali_kelas.laporan') }}"
                   class="sidebar-nav-link {{ request()->routeIs('wali_kelas.laporan') ? 'active' : '' }}">

                    <div class="sidebar-nav-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>

                    <span class="sidebar-nav-text">
                        Laporan
                    </span>

                </a>

            </div>

        @endif



        <div class="nav-section-label">
            <span class="dot"></span>
            Akun
        </div>


        <div class="sidebar-nav-item">

            <form action="{{ route('logout') }}" method="POST">

                @csrf

                <button type="submit" class="sidebar-nav-link sidebar-logout">

                    <div class="sidebar-nav-icon">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>

                    <span class="sidebar-nav-text">
                        Logout
                    </span>

                </button>

            </form>

        </div>

    </nav>


    <div class="sidebar-footer">

        <div class="sidebar-footer-text">
            © 2025 SIBK v2.0 · Made with <span class="heart">❤</span>
        </div>

    </div>

</aside>

<div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

<script>
(function() {
    const sidebar = document.getElementById('sidebarModern');
    const toggle = document.getElementById('sidebarToggle');
    const toggleIcon = document.getElementById('sidebarToggleIcon');
    const backdrop = document.getElementById('sidebarBackdrop');

    const isMobile = () => window.innerWidth <= 991;

    function openSidebar() {
        sidebar.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        sidebar.classList.remove('open');
        document.body.style.overflow = '';
    }

    function toggleSidebarMobile() {
        if (sidebar.classList.contains('open')) {
            closeSidebar();
        } else {
            openSidebar();
        }
    }

    if (toggle) {
        toggle.addEventListener('click', function(e) {
            e.stopPropagation();

            if (isMobile()) {
                toggleSidebarMobile();
            } else {
                sidebar.classList.toggle('collapsed');
                const isCollapsed = sidebar.classList.contains('collapsed');
                localStorage.setItem('sibk_sidebar_collapsed', isCollapsed ? '1' : '0');
                if (toggleIcon) {
                    toggleIcon.className = isCollapsed
                        ? 'fas fa-chevron-right'
                        : 'fas fa-chevron-left';
                }
            }
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', function() {
            closeSidebar();
        });
    }

    if (!isMobile()) {
        const savedState = localStorage.getItem('sibk_sidebar_collapsed');
        if (savedState === '1') {
            sidebar.classList.add('collapsed');
            if (toggleIcon) {
                toggleIcon.className = 'fas fa-chevron-right';
            }
        }
    }

    window.toggleSIBKSidebar = function() {
        if (isMobile()) {
            toggleSidebarMobile();
        } else {
            sidebar.classList.toggle('collapsed');
            const isCollapsed = sidebar.classList.contains('collapsed');
            localStorage.setItem('sibk_sidebar_collapsed', isCollapsed ? '1' : '0');
        }
    };

    window.addEventListener('resize', function() {
        if (!isMobile() && sidebar.classList.contains('open')) {
            closeSidebar();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && sidebar.classList.contains('open')) {
            closeSidebar();
        }
    });
})();
</script>
