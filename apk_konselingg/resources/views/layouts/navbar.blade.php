@php

    $role = auth()->user()->role;


    $dashboardRoute = match($role) {

        'admin' => 'admin.dashboard',

        'guru_bk' => 'guru_bk.dashboard',

        'wali_kelas' => 'wali_kelas.dashboard',

        default => 'dashboard'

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



    $userInitial = strtoupper(substr(auth()->user()->nama ?? 'U', 0, 1));


    $unreadNotif = 4;

    $unreadMsg = 3;


@endphp

<style>
.header-modern {
    position: fixed;
    top: 0;
    left: 270px;
    right: 0;
    height: 70px;
    background: #ffffff;
    border-bottom: 1px solid rgba(13, 92, 99, 0.08);
    box-shadow: 0 2px 20px rgba(13, 92, 99, 0.06);
    display: flex;
    align-items: center;
    padding: 0 20px;
    z-index: 999;
    transition: left 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    gap: 16px;
}

body.sidebar-collapsed .header-modern {
    left: 78px;
}

.header-toggle {
    width: 40px;
    height: 40px;
    border-radius: 11px;
    background: rgba(13, 92, 99, 0.06);
    border: 1px solid rgba(13, 92, 99, 0.1);
    color: #0d5c63;
    display: grid;
    place-items: center;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 0.95rem;
    flex-shrink: 0;
    display: none;
}

.header-toggle:hover {
    background: linear-gradient(135deg, #0d5c63, #14a0ab);
    color: #ffffff;
    border-color: transparent;
    box-shadow: 0 6px 18px rgba(20, 160, 171, 0.4);
    transform: scale(1.05);
}

.header-search {
    flex: 1;
    max-width: 420px;
    position: relative;
}

.header-search input {
    width: 100%;
    padding: 11px 16px 11px 44px;
    border-radius: 12px;
    border: 1px solid rgba(13, 92, 99, 0.1);
    background: #f8fafc;
    color: #1a2a3a;
    font-size: 0.88rem;
    font-family: inherit;
    font-weight: 500;
    transition: all 0.3s;
    outline: none;
}

.header-search input::placeholder {
    color: #7a8399;
    font-weight: 400;
}

.header-search input:hover {
    border-color: rgba(20, 160, 171, 0.4);
    background: #ffffff;
}

.header-search input:focus {
    border-color: #14a0ab;
    background: #ffffff;
    box-shadow: 0 0 0 4px rgba(20, 160, 171, 0.12);
}

.header-search-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #7a8399;
    font-size: 0.85rem;
    pointer-events: none;
    transition: color 0.3s;
}

.header-search:focus-within .header-search-icon {
    color: #14a0ab;
}

.header-search-shortcut {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    display: inline-flex;
    align-items: center;
    gap: 3px;
    padding: 3px 7px;
    border-radius: 6px;
    background: rgba(13, 92, 99, 0.06);
    border: 1px solid rgba(13, 92, 99, 0.1);
    font-size: 0.65rem;
    font-weight: 700;
    color: #7a8399;
    letter-spacing: 0.5px;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-left: auto;
}

.header-icon-btn {
    position: relative;
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: rgba(13, 92, 99, 0.05);
    border: 1px solid rgba(13, 92, 99, 0.08);
    color: #3d5266;
    display: grid;
    place-items: center;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    font-size: 0.95rem;
    text-decoration: none;
    flex-shrink: 0;
}

.header-icon-btn:hover {
    background: linear-gradient(135deg, rgba(20, 160, 171, 0.15), rgba(131, 56, 236, 0.1));
    color: #0d5c63;
    border-color: rgba(20, 160, 171, 0.4);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(20, 160, 171, 0.2);
}

.header-icon-btn i {
    transition: transform 0.3s;
}

.header-icon-btn:hover i {
    transform: scale(1.1);
}

.header-badge {
    position: absolute;
    top: -4px;
    right: -4px;
    min-width: 20px;
    height: 20px;
    padding: 0 6px;
    border-radius: 10px;
    background: linear-gradient(135deg, #ff006e, #8338ec);
    color: #ffffff;
    font-size: 0.65rem;
    font-weight: 800;
    display: grid;
    place-items: center;
    box-shadow: 0 4px 12px rgba(255, 0, 110, 0.5);
    border: 2px solid #ffffff;
    animation: headerPulse 2s infinite;
    font-family: 'Space Grotesk', sans-serif;
}

@keyframes headerPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.08); }
}

.header-user {
    position: relative;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 6px 12px 6px 6px;
    border-radius: 14px;
    background: rgba(13, 92, 99, 0.04);
    border: 1px solid rgba(13, 92, 99, 0.08);
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
    flex-shrink: 0;
    margin-left: 4px;
}

.header-user:hover {
    background: rgba(20, 160, 171, 0.08);
    border-color: rgba(20, 160, 171, 0.3);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 92, 99, 0.1);
}

.header-user-avatar {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: var(--role-color, linear-gradient(135deg, #0d5c63, #14a0ab));
    display: grid;
    place-items: center;
    color: #ffffff;
    font-weight: 800;
    font-size: 0.95rem;
    font-family: 'Space Grotesk', sans-serif;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(20, 160, 171, 0.35);
    position: relative;
    overflow: hidden;
}

.header-user-avatar::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, transparent 40%, rgba(255,255,255,0.4) 50%, transparent 60%);
    transform: translateX(-100%);
    animation: headerShine 3s infinite;
    pointer-events: none;
}

@keyframes headerShine {
    100% { transform: translateX(100%); }
}

.header-user-info {
    display: flex;
    flex-direction: column;
    line-height: 1.2;
    min-width: 0;
    text-align: left;
}

.header-user-greeting {
    font-size: 0.7rem;
    color: #7a8399;
    font-weight: 600;
    letter-spacing: 0.3px;
}

.header-user-name {
    font-size: 0.83rem;
    font-weight: 700;
    color: #1a2a3a;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 120px;
}

.header-user-caret {
    color: #7a8399;
    font-size: 0.7rem;
    transition: transform 0.3s;
    margin-left: 2px;
}

.header-user[aria-expanded="true"] .header-user-caret {
    transform: rotate(180deg);
}

.header-dropdown {
    position: absolute;
    top: calc(100% + 12px);
    right: 0;
    min-width: 320px;
    max-width: 90vw;
    background: #ffffff;
    border: 1px solid rgba(13, 92, 99, 0.08);
    border-radius: 18px;
    box-shadow: 0 20px 60px rgba(13, 92, 99, 0.15), 0 0 0 1px rgba(20, 160, 171, 0.05);
    padding: 0;
    overflow: hidden;
    z-index: 1000;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}

.header-dropdown.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.header-dropdown::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #14a0ab, #8338ec, #ff006e);
}

.dropdown-modern-header {
    padding: 16px 18px;
    border-bottom: 1px solid rgba(13, 92, 99, 0.06);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

.dropdown-modern-title {
    font-size: 0.95rem;
    font-weight: 700;
    color: #1a2a3a;
    font-family: 'Space Grotesk', sans-serif;
}

.dropdown-modern-subtitle {
    font-size: 0.72rem;
    color: #7a8399;
    font-weight: 500;
    margin-top: 2px;
}

.dropdown-modern-action {
    font-size: 0.72rem;
    font-weight: 700;
    color: #0d5c63;
    text-decoration: none;
    padding: 5px 10px;
    border-radius: 8px;
    transition: all 0.3s;
    background: rgba(20, 160, 171, 0.1);
}

.dropdown-modern-action:hover {
    background: rgba(20, 160, 171, 0.2);
    color: #0d5c63;
}

.dropdown-modern-body {
    max-height: 380px;
    overflow-y: auto;
    padding: 8px;
    scrollbar-width: thin;
    scrollbar-color: rgba(20, 160, 171, 0.3) transparent;
}

.dropdown-modern-body::-webkit-scrollbar {
    width: 4px;
}

.dropdown-modern-body::-webkit-scrollbar-thumb {
    background: rgba(20, 160, 171, 0.3);
    border-radius: 4px;
}

.dropdown-modern-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 12px;
    border-radius: 12px;
    text-decoration: none;
    transition: all 0.3s;
    border: 1px solid transparent;
}

.dropdown-modern-item:hover {
    background: rgba(20, 160, 171, 0.06);
    border-color: rgba(20, 160, 171, 0.15);
    transform: translateX(4px);
}

.dropdown-modern-icon {
    width: 40px;
    height: 40px;
    border-radius: 11px;
    display: grid;
    place-items: center;
    font-size: 0.9rem;
    color: #ffffff;
    flex-shrink: 0;
    position: relative;
    overflow: hidden;
}

.dropdown-modern-icon.teal {
    background: linear-gradient(135deg, #0d5c63, #14a0ab);
    box-shadow: 0 6px 16px rgba(20, 160, 171, 0.35);
}

.dropdown-modern-icon.pink {
    background: linear-gradient(135deg, #ff006e, #8338ec);
    box-shadow: 0 6px 16px rgba(255, 0, 110, 0.35);
}

.dropdown-modern-icon.gold {
    background: linear-gradient(135deg, #ffb703, #fb8500);
    box-shadow: 0 6px 16px rgba(255, 183, 3, 0.35);
}

.dropdown-modern-icon.green {
    background: linear-gradient(135deg, #06d6a0, #14a0ab);
    box-shadow: 0 6px 16px rgba(6, 214, 160, 0.35);
}

.dropdown-modern-icon.blue {
    background: linear-gradient(135deg, #3a86ff, #8338ec);
    box-shadow: 0 6px 16px rgba(58, 134, 255, 0.35);
}

.dropdown-modern-icon img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 11px;
}

.dropdown-modern-content {
    flex: 1;
    min-width: 0;
}

.dropdown-modern-subject {
    font-size: 0.85rem;
    font-weight: 700;
    color: #1a2a3a;
    margin-bottom: 3px;
    line-height: 1.3;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.dropdown-modern-text {
    font-size: 0.78rem;
    color: #6b7f95;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.dropdown-modern-time {
    font-size: 0.7rem;
    color: #7a8399;
    font-weight: 600;
    margin-top: 4px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.dropdown-modern-time i {
    font-size: 0.65rem;
}

.dropdown-modern-divider {
    height: 1px;
    background: rgba(13, 92, 99, 0.06);
    margin: 6px 12px;
}

.dropdown-modern-footer {
    padding: 12px 18px;
    border-top: 1px solid rgba(13, 92, 99, 0.06);
    text-align: center;
}

.dropdown-modern-footer a {
    color: #0d5c63;
    text-decoration: none;
    font-size: 0.82rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.3s;
}

.dropdown-modern-footer a:hover {
    color: #14a0ab;
    transform: translateX(3px);
}

.dropdown-user-modern {
    min-width: 280px;
}

.user-profile-head {
    padding: 20px 18px;
    background: linear-gradient(135deg, rgba(20, 160, 171, 0.1), rgba(131, 56, 236, 0.06));
    display: flex;
    align-items: center;
    gap: 14px;
    border-bottom: 1px solid rgba(13, 92, 99, 0.06);
}

.user-profile-avatar {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: var(--role-color, linear-gradient(135deg, #0d5c63, #14a0ab));
    display: grid;
    place-items: center;
    color: #ffffff;
    font-weight: 800;
    font-size: 1.3rem;
    font-family: 'Space Grotesk', sans-serif;
    flex-shrink: 0;
    box-shadow: 0 8px 24px rgba(20, 160, 171, 0.4);
    position: relative;
    overflow: hidden;
}

.user-profile-info {
    flex: 1;
    min-width: 0;
}

.user-profile-name {
    font-size: 0.95rem;
    font-weight: 700;
    color: #1a2a3a;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    font-family: 'Space Grotesk', sans-serif;
}

.user-profile-email {
    font-size: 0.75rem;
    color: #6b7f95;
    margin-top: 3px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.user-profile-role {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 0.68rem;
    font-weight: 800;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    padding: 3px 9px;
    border-radius: 7px;
    background: var(--role-color, linear-gradient(135deg, #0d5c63, #14a0ab));
    color: #ffffff;
    margin-top: 6px;
}

.user-profile-role i {
    font-size: 7px;
}

.dropdown-user-menu {
    padding: 8px;
}

.dropdown-user-menu a,
.dropdown-user-menu button {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 12px;
    border-radius: 10px;
    text-decoration: none;
    color: #3d5266;
    font-size: 0.86rem;
    font-weight: 600;
    transition: all 0.3s;
    width: 100%;
    border: none;
    background: transparent;
    cursor: pointer;
    font-family: inherit;
    text-align: left;
}

.dropdown-user-menu a:hover,
.dropdown-user-menu button:hover {
    background: rgba(20, 160, 171, 0.08);
    color: #0d5c63;
    transform: translateX(4px);
}

.dropdown-user-menu a i,
.dropdown-user-menu button i {
    width: 32px;
    height: 32px;
    border-radius: 9px;
    background: rgba(20, 160, 171, 0.1);
    color: #14a0ab;
    display: grid;
    place-items: center;
    font-size: 0.82rem;
    flex-shrink: 0;
    transition: all 0.3s;
}

.dropdown-user-menu a:hover i,
.dropdown-user-menu button:hover i {
    background: linear-gradient(135deg, #14a0ab, #0d5c63);
    color: #ffffff;
    transform: scale(1.08) rotate(-5deg);
    box-shadow: 0 6px 16px rgba(20, 160, 171, 0.4);
}

.dropdown-user-menu .logout-btn {
    color: #d63384;
}

.dropdown-user-menu .logout-btn i {
    background: rgba(255, 0, 110, 0.1);
    color: #d63384;
}

.dropdown-user-menu .logout-btn:hover {
    background: rgba(255, 0, 110, 0.08);
    color: #d63384;
}

.dropdown-user-menu .logout-btn:hover i {
    background: linear-gradient(135deg, #ff006e, #8338ec);
    color: #ffffff;
    box-shadow: 0 6px 16px rgba(255, 0, 110, 0.4);
}

@media (max-width: 991px) {
    .header-modern {
        left: 0;
        padding: 0 14px;
        height: 64px;
        gap: 10px;
    }

    .header-toggle {
        display: grid;
    }

    .header-search {
        max-width: none;
        flex: 1;
    }

    .header-search-shortcut {
        display: none;
    }

    .header-user-info {
        display: none;
    }

    .header-user {
        padding: 5px;
    }

    .header-user-caret {
        display: none;
    }
}

@media (max-width: 640px) {
    .header-search {
        display: none;
    }

    .header-actions {
        margin-left: auto;
    }
}

@media (max-width: 480px) {
    .header-modern {
        padding: 0 12px;
        gap: 8px;
    }

    .header-icon-btn {
        width: 38px;
        height: 38px;
        font-size: 0.88rem;
    }

    .header-user-avatar {
        width: 34px;
        height: 34px;
        font-size: 0.85rem;
    }

    .header-dropdown {
        min-width: 280px;
        right: -60px;
    }
}
</style>

<header class="header-modern" id="headerModern" style="--role-color: {{ $roleColor }}">

    <button class="header-toggle" type="button" onclick="toggleSIBKSidebar()" aria-label="Buka Menu">
        <i class="fas fa-bars"></i>
    </button>

    <div class="header-search">
        <i class="fas fa-search header-search-icon"></i>
        <input type="text" placeholder="Cari siswa, konseling, laporan..." id="globalSearch">
        <span class="header-search-shortcut">
            <i class="fas fa-command"></i>K
        </span>
    </div>

    <div class="header-actions">

        <a href="#" class="header-icon-btn" data-dropdown="messagesDropdown" aria-label="Pesan">
            <i class="fas fa-envelope"></i>
            @if($unreadMsg > 0)
                <span class="header-badge">{{ $unreadMsg > 9 ? '9+' : $unreadMsg }}</span>
            @endif
        </a>

        <a href="#" class="header-icon-btn" data-dropdown="notifDropdown" aria-label="Notifikasi">
            <i class="fas fa-bell"></i>
            @if($unreadNotif > 0)
                <span class="header-badge">{{ $unreadNotif > 9 ? '9+' : $unreadNotif }}</span>
            @endif
        </a>

        <a href="#" class="header-icon-btn d-none d-md-grid" data-dropdown="quickActionsDropdown" aria-label="Aksi Cepat">
            <i class="fas fa-bolt"></i>
        </a>

        <a href="#" class="header-user" data-dropdown="userDropdown" aria-label="Profil">
            <div class="header-user-avatar" style="--role-color: {{ $roleColor }}">
                {{ $userInitial }}
            </div>
            <div class="header-user-info">
                <span class="header-user-greeting">Hai,</span>
                <span class="header-user-name">{{ auth()->user()->nama }}</span>
            </div>
            <i class="fas fa-chevron-down header-user-caret"></i>
        </a>

    </div>

    <div class="header-dropdown" id="messagesDropdown">
        <div class="dropdown-modern-header">
            <div>
                <div class="dropdown-modern-title">Pesan</div>
                <div class="dropdown-modern-subtitle">{{ $unreadMsg }} pesan belum dibaca</div>
            </div>
            <a href="#" class="dropdown-modern-action">Tandai dibaca</a>
        </div>
        <div class="dropdown-modern-body">
            <a href="#" class="dropdown-modern-item">
                <div class="dropdown-modern-icon teal"><i class="fas fa-user"></i></div>
                <div class="dropdown-modern-content">
                    <div class="dropdown-modern-subject">Ahmad Siswa</div>
                    <div class="dropdown-modern-text">Selamat pagi Bu, saya ingin menjadwalkan konseling...</div>
                    <div class="dropdown-modern-time"><i class="fas fa-clock"></i> 5 menit lalu</div>
                </div>
            </a>
            <a href="#" class="dropdown-modern-item">
                <div class="dropdown-modern-icon pink"><i class="fas fa-user"></i></div>
                <div class="dropdown-modern-content">
                    <div class="dropdown-modern-subject">Siti Nurhaliza</div>
                    <div class="dropdown-modern-text">Terima kasih atas bimbingannya kemarin Bu...</div>
                    <div class="dropdown-modern-time"><i class="fas fa-clock"></i> 12 menit lalu</div>
                </div>
            </a>
            <a href="#" class="dropdown-modern-item">
                <div class="dropdown-modern-icon gold"><i class="fas fa-user"></i></div>
                <div class="dropdown-modern-content">
                    <div class="dropdown-modern-subject">Budi Santoso</div>
                    <div class="dropdown-modern-text">Maaf Bu, apakah jadwal konseling besok bisa diubah?</div>
                    <div class="dropdown-modern-time"><i class="fas fa-clock"></i> 1 jam lalu</div>
                </div>
            </a>
        </div>
        <div class="dropdown-modern-footer">
            <a href="#">Lihat Semua Pesan <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>

    <div class="header-dropdown" id="notifDropdown">
        <div class="dropdown-modern-header">
            <div>
                <div class="dropdown-modern-title">Notifikasi</div>
                <div class="dropdown-modern-subtitle">{{ $unreadNotif }} notifikasi baru</div>
            </div>
            <a href="#" class="dropdown-modern-action">Tandai dibaca</a>
        </div>
        <div class="dropdown-modern-body">
            <a href="#" class="dropdown-modern-item">
                <div class="dropdown-modern-icon teal"><i class="fas fa-calendar-check"></i></div>
                <div class="dropdown-modern-content">
                    <div class="dropdown-modern-subject">Jadwal Konseling Baru</div>
                    <div class="dropdown-modern-text">Ahmad Siswa mengajukan konseling untuk besok 10:00</div>
                    <div class="dropdown-modern-time"><i class="fas fa-clock"></i> 5 menit lalu</div>
                </div>
            </a>
            <a href="#" class="dropdown-modern-item">
                <div class="dropdown-modern-icon green"><i class="fas fa-user-check"></i></div>
                <div class="dropdown-modern-content">
                    <div class="dropdown-modern-subject">Data Siswa Baru</div>
                    <div class="dropdown-modern-text">1 siswa baru telah terdaftar di sistem</div>
                    <div class="dropdown-modern-time"><i class="fas fa-clock"></i> 30 menit lalu</div>
                </div>
            </a>
            <a href="#" class="dropdown-modern-item">
                <div class="dropdown-modern-icon pink"><i class="fas fa-file-alt"></i></div>
                <div class="dropdown-modern-content">
                    <div class="dropdown-modern-subject">Laporan Bulanan Siap</div>
                    <div class="dropdown-modern-text">Laporan konseling bulan ini siap diunduh</div>
                    <div class="dropdown-modern-time"><i class="fas fa-clock"></i> 2 jam lalu</div>
                </div>
            </a>
            <a href="#" class="dropdown-modern-item">
                <div class="dropdown-modern-icon blue"><i class="fas fa-comments"></i></div>
                <div class="dropdown-modern-content">
                    <div class="dropdown-modern-subject">Pesan Baru</div>
                    <div class="dropdown-modern-text">Anda mendapat pesan dari Siti Nurhaliza</div>
                    <div class="dropdown-modern-time"><i class="fas fa-clock"></i> 3 jam lalu</div>
                </div>
            </a>
        </div>
        <div class="dropdown-modern-footer">
            <a href="#">Lihat Semua Notifikasi <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>

    <div class="header-dropdown" id="quickActionsDropdown" style="min-width: 340px;">
        <div class="dropdown-modern-header">
            <div>
                <div class="dropdown-modern-title">Aksi Cepat</div>
                <div class="dropdown-modern-subtitle">Shortcut menu utama</div>
            </div>
        </div>
        <div class="dropdown-modern-body" style="padding: 12px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">

                @if($role === 'admin')

                <a href="{{ route('admin.siswa.index') }}"
                class="dropdown-modern-item"
                style="flex-direction: column; text-align: center; gap: 8px; padding: 16px 12px;">

                    <div class="dropdown-modern-icon teal" style="width: 44px; height: 44px;">
                        <i class="fas fa-user-graduate"></i>
                    </div>

                    <div style="font-size: 0.78rem; font-weight: 700; color: #1a2a3a;">
                        Data Siswa
                    </div>

                </a>


                <a href="{{ route('admin.user.index') }}"
                class="dropdown-modern-item"
                style="flex-direction: column; text-align: center; gap: 8px; padding: 16px 12px;">

                    <div class="dropdown-modern-icon pink" style="width: 44px; height: 44px;">
                        <i class="fas fa-users-cog"></i>
                    </div>

                    <div style="font-size: 0.78rem; font-weight: 700; color: #1a2a3a;">
                        Kelola User
                    </div>

                </a>


                <a href="{{ route('admin.pelanggaran.index') }}"
                class="dropdown-modern-item"
                style="flex-direction: column; text-align: center; gap: 8px; padding: 16px 12px;">

                    <div class="dropdown-modern-icon gold" style="width: 44px; height: 44px;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>

                    <div style="font-size: 0.78rem; font-weight: 700; color: #1a2a3a;">
                        Pelanggaran
                    </div>

                </a>


                <a href="{{ route('admin.laporan') }}"
                class="dropdown-modern-item"
                style="flex-direction: column; text-align: center; gap: 8px; padding: 16px 12px;">

                    <div class="dropdown-modern-icon green" style="width: 44px; height: 44px;">
                        <i class="fas fa-chart-line"></i>
                    </div>

                    <div style="font-size: 0.78rem; font-weight: 700; color: #1a2a3a;">
                        Laporan
                    </div>

                </a>



                @elseif($role === 'guru_bk')


                <a href="{{ route('guru_bk.siswa.index') }}"
                class="dropdown-modern-item"
                style="flex-direction: column; text-align: center; gap: 8px; padding: 16px 12px;">

                    <div class="dropdown-modern-icon teal" style="width: 44px; height: 44px;">
                        <i class="fas fa-user-graduate"></i>
                    </div>

                    <div style="font-size: 0.78rem; font-weight: 700; color: #1a2a3a;">
                        Data Siswa
                    </div>

                </a>


                <a href="{{ route('guru_bk.konseling.index') }}"
                class="dropdown-modern-item"
                style="flex-direction: column; text-align: center; gap: 8px; padding: 16px 12px;">

                    <div class="dropdown-modern-icon pink" style="width: 44px; height: 44px;">
                        <i class="fas fa-comments"></i>
                    </div>

                    <div style="font-size: 0.78rem; font-weight: 700; color: #1a2a3a;">
                        Konseling
                    </div>

                </a>


                <a href="{{ route('guru_bk.laporan') }}"
                class="dropdown-modern-item"
                style="flex-direction: column; text-align: center; gap: 8px; padding: 16px 12px;">

                    <div class="dropdown-modern-icon gold" style="width: 44px; height: 44px;">
                        <i class="fas fa-chart-line"></i>
                    </div>

                    <div style="font-size: 0.78rem; font-weight: 700; color: #1a2a3a;">
                        Laporan
                    </div>

                </a>



                @elseif($role === 'wali_kelas')


                <a href="{{ route('wali_kelas.siswa.index') }}"
                class="dropdown-modern-item"
                style="flex-direction: column; text-align: center; gap: 8px; padding: 16px 12px;">

                    <div class="dropdown-modern-icon teal" style="width: 44px; height: 44px;">
                        <i class="fas fa-user-graduate"></i>
                    </div>

                    <div style="font-size: 0.78rem; font-weight: 700; color: #1a2a3a;">
                        Data Siswa
                    </div>

                </a>


                <a href="{{ route('wali_kelas.monitoring') }}"
                class="dropdown-modern-item"
                style="flex-direction: column; text-align: center; gap: 8px; padding: 16px 12px;">

                    <div class="dropdown-modern-icon green" style="width: 44px; height: 44px;">
                        <i class="fas fa-eye"></i>
                    </div>

                    <div style="font-size: 0.78rem; font-weight: 700; color: #1a2a3a;">
                        Monitoring
                    </div>

                </a>


                <a href="{{ route('wali_kelas.laporan') }}"
                class="dropdown-modern-item"
                style="flex-direction: column; text-align: center; gap: 8px; padding: 16px 12px;">

                    <div class="dropdown-modern-icon gold" style="width: 44px; height: 44px;">
                        <i class="fas fa-chart-line"></i>
                    </div>

                    <div style="font-size: 0.78rem; font-weight: 700; color: #1a2a3a;">
                        Laporan
                    </div>

                </a>


                @endif



                <a href="{{ route($dashboardRoute) }}"
                class="dropdown-modern-item"
                style="flex-direction: column; text-align: center; gap: 8px; padding: 16px 12px;">

                    <div class="dropdown-modern-icon green" style="width: 44px; height: 44px;">
                        <i class="fas fa-home"></i>
                    </div>

                    <div style="font-size: 0.78rem; font-weight: 700; color: #1a2a3a;">
                        Dashboard
                    </div>

                </a>


                </div>
        </div>
    </div>

    <div class="header-dropdown dropdown-user-modern" id="userDropdown" style="--role-color: {{ $roleColor }}">
        <div class="user-profile-head">
            <div class="user-profile-avatar" style="--role-color: {{ $roleColor }}">
                {{ $userInitial }}
            </div>
            <div class="user-profile-info">
                <div class="user-profile-name">{{ auth()->user()->nama }}</div>
                <div class="user-profile-email">{{ '@'.auth()->user()->username }}</div>
                <div class="user-profile-role">
                    <i class="fas fa-circle"></i>
                    {{ $roleLabel }}
                </div>
            </div>
        </div>
        <div class="dropdown-user-menu">
            <a href="#">
                <i class="fas fa-user"></i>
                Profil Saya
            </a>
            <a href="#">
                <i class="fas fa-cog"></i>
                Pengaturan Akun
            </a>
            <a href="#">
                <i class="fas fa-shield-halved"></i>
                Keamanan
            </a>
            <div class="dropdown-modern-divider"></div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </button>
            </form>
        </div>
    </div>

</header>

<script>
(function() {
    const dropdowns = document.querySelectorAll('.header-dropdown');
    const triggers = document.querySelectorAll('[data-dropdown]');

    triggers.forEach(trigger => {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();

            const targetId = this.getAttribute('data-dropdown');
            const target = document.getElementById(targetId);
            const isOpen = target.classList.contains('show');

            dropdowns.forEach(d => d.classList.remove('show'));
            triggers.forEach(t => t.setAttribute('aria-expanded', 'false'));

            if (!isOpen) {
                target.classList.add('show');
                this.setAttribute('aria-expanded', 'true');
            }
        });
    });

    document.addEventListener('click', function(e) {
        if (!e.target.closest('[data-dropdown]') && !e.target.closest('.header-dropdown')) {
            dropdowns.forEach(d => d.classList.remove('show'));
            triggers.forEach(t => t.setAttribute('aria-expanded', 'false'));
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            dropdowns.forEach(d => d.classList.remove('show'));
            triggers.forEach(t => t.setAttribute('aria-expanded', 'false'));
        }
    });

    const searchInput = document.getElementById('globalSearch');
    document.addEventListener('keydown', function(e) {
        if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
            e.preventDefault();
            if (searchInput) {
                searchInput.focus();
                searchInput.select();
            }
        }
    });

    const sidebar = document.getElementById('sidebarModern');
    if (sidebar) {
        const observer = new MutationObserver(() => {
            if (sidebar.classList.contains('collapsed')) {
                document.body.classList.add('sidebar-collapsed');
            } else {
                document.body.classList.remove('sidebar-collapsed');
            }
        });
        observer.observe(sidebar, { attributes: true, attributeFilter: ['class'] });

        if (sidebar.classList.contains('collapsed')) {
            document.body.classList.add('sidebar-collapsed');
        }
    }
})();
</script>
