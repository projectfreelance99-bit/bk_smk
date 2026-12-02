@extends('layouts.app')

@section('content')

<style>

.dashboard-modern {
    padding: 4px 0;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
}


.dashboard-hero {
    position: relative;
    background: linear-gradient(135deg, #0d5c63 0%, #14a0ab 100%);
    border-radius: 24px;
    padding: 32px;
    margin-bottom: 28px;
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(20,160,171,0.25);
}


.dashboard-hero::before {
    content:'';
    position:absolute;
    top:-100px;
    right:-100px;
    width:300px;
    height:300px;
    border-radius:50%;
    background:rgba(255,183,3,.3);
}


.dashboard-hero::after {
    content:'';
    position:absolute;
    bottom:-80px;
    left:20%;
    width:250px;
    height:250px;
    border-radius:50%;
    background:rgba(131,56,236,.3);
}


.hero-content {
    position:relative;
    z-index:2;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;
    flex-wrap:wrap;
}


.hero-badge {
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:6px 14px;
    border-radius:100px;
    background:rgba(250,232,176,.25);
    color:#fae8b0;
    font-size:.72rem;
    font-weight:700;
}


.live-dot {
    width:6px;
    height:6px;
    background:#06d6a0;
    border-radius:50%;
}


.hero-title {
    color:white;
    font-size:2rem;
    font-weight:700;
    margin-top:14px;
}


.hero-subtitle {
    color:rgba(255,255,255,.85);
}


.hero-btn {
    padding:12px 22px;
    border-radius:12px;
    text-decoration:none;
    font-weight:700;
    display:inline-flex;
    gap:8px;
    align-items:center;
}


.hero-btn-glass {
    background:rgba(255,255,255,.15);
    color:white;
}


.hero-btn-gold {
    background:#ffb703;
    color:#070a1c;
}



.stats-row {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:18px;
    margin-bottom:28px;
}



.stat-card-modern {
    background:white;
    border-radius:20px;
    padding:22px;
    box-shadow:0 2px 12px rgba(13,92,99,.08);
}


.stat-card-header {
    display:flex;
    justify-content:space-between;
    align-items:center;
}


.stat-icon-modern {
    width:48px;
    height:48px;
    border-radius:14px;
    display:grid;
    place-items:center;
    color:white;
}



.teal {
    background:linear-gradient(135deg,#0d5c63,#14a0ab);
}


.pink {
    background:linear-gradient(135deg,#ff006e,#8338ec);
}


.green {
    background:linear-gradient(135deg,#06d6a0,#14a0ab);
}


.gold {
    background:linear-gradient(135deg,#ffb703,#fb8500);
}



.stat-label-modern {
    margin-top:15px;
    color:#6b7f95;
    font-size:.8rem;
}


.stat-value-modern {
    font-size:2rem;
    font-weight:700;
}


.stat-footer-modern {
    margin-top:10px;
    color:#7a8399;
}




.content-grid {
    display:grid;
    grid-template-columns:1fr 340px;
    gap:20px;
}



.card-modern {
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 2px 12px rgba(13,92,99,.08);
}



.card-modern-header {
    padding:20px;
    border-bottom:1px solid #eee;
    display:flex;
    justify-content:space-between;
}



.card-modern-title {
    font-weight:700;
    display:flex;
    align-items:center;
    gap:10px;
}



.card-modern-title-icon {
    width:32px;
    height:32px;
    background:#e5f7f8;
    border-radius:9px;
    display:grid;
    place-items:center;
}



.card-modern-body {
    padding:15px;
}



.table-modern {
    width:100%;
    border-collapse:collapse;
}


.table-modern th {
    font-size:.75rem;
    color:#7a8399;
    padding:12px;
}



.table-modern td {
    padding:12px;
    border-bottom:1px solid #eee;
}



.status-badge {
    padding:5px 12px;
    border-radius:100px;
    background:#e5f7f8;
    color:#0d5c63;
    font-size:.75rem;
}




.quick-menu {
    padding:15px;
    display:flex;
    flex-direction:column;
    gap:10px;
}



.quick-menu-item {
    display:flex;
    align-items:center;
    gap:12px;
    padding:14px;
    background:#f8fafc;
    border-radius:14px;
    text-decoration:none;
}



.quick-menu-icon {
    width:40px;
    height:40px;
    border-radius:10px;
    display:grid;
    place-items:center;
    color:white;
}



.quick-menu-content {
    flex:1;
}



.quick-menu-title {
    font-weight:700;
    color:#1a2a3a;
}



.quick-menu-desc {
    font-size:.75rem;
    color:#7a8399;
}


</style>



<div class="dashboard-modern">


    <div class="dashboard-hero">

        <div class="hero-content">


            <div>


                <div class="hero-badge">

                    <span class="live-dot"></span>

                    Dashboard Admin

                </div>



                <h1 class="hero-title">

                    Selamat Datang,
                    {{ auth()->user()->nama }} 👋

                </h1>



                <p class="hero-subtitle">

                    Monitoring dan pengelolaan Sistem Informasi BK SMK

                </p>


            </div>



            <div>


                <a href="{{ route('admin.siswa.index') }}"
                   class="hero-btn hero-btn-glass">

                    <i class="fas fa-users"></i>

                    Data Siswa

                </a>



                <a href="{{ route('admin.user.index') }}"
                   class="hero-btn hero-btn-gold">

                    <i class="fas fa-user-cog"></i>

                    Kelola User

                </a>


            </div>


        </div>


    </div>





    <div class="stats-row">


        <div class="stat-card-modern">

            <div class="stat-card-header">

                <div class="stat-icon-modern teal">

                    <i class="fas fa-user-graduate"></i>

                </div>

            </div>


            <div class="stat-label-modern">

                Total Siswa

            </div>


            <div class="stat-value-modern">

                {{ $jumlahSiswa ?? 0 }}

            </div>


            <div class="stat-footer-modern">

                Siswa terdaftar

            </div>


        </div>





        <div class="stat-card-modern">

            <div class="stat-card-header">

                <div class="stat-icon-modern pink">

                    <i class="fas fa-user-tie"></i>

                </div>

            </div>


            <div class="stat-label-modern">

                Guru BK

            </div>


            <div class="stat-value-modern">

                {{ $jumlahGuruBk ?? 0 }}

            </div>


            <div class="stat-footer-modern">

                Guru BK aktif

            </div>


        </div>





        <div class="stat-card-modern">

            <div class="stat-card-header">

                <div class="stat-icon-modern green">

                    <i class="fas fa-users"></i>

                </div>

            </div>


            <div class="stat-label-modern">

                Wali Kelas

            </div>


            <div class="stat-value-modern">

                {{ $jumlahWaliKelas ?? 0 }}

            </div>


            <div class="stat-footer-modern">

                Wali kelas aktif

            </div>


        </div>





        <div class="stat-card-modern">

            <div class="stat-card-header">

                <div class="stat-icon-modern gold">

                    <i class="fas fa-exclamation-triangle"></i>

                </div>

            </div>


            <div class="stat-label-modern">

                Pelanggaran

            </div>


            <div class="stat-value-modern">

                {{ $jumlahPelanggaran ?? 0 }}

            </div>


            <div class="stat-footer-modern">

                Data pelanggaran siswa

            </div>


        </div>


    </div>





    <div class="content-grid">


        <div class="card-modern">


            <div class="card-modern-header">


                <div class="card-modern-title">


                    <div class="card-modern-title-icon">

                        <i class="fas fa-history"></i>

                    </div>


                    Konseling Terbaru


                </div>


            </div>




            <div class="card-modern-body">


                <table class="table-modern">


                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Siswa</th>

                            <th>Kelas</th>

                            <th>Status</th>

                        </tr>

                    </thead>



                    <tbody>


                    @forelse($konselingTerbaru ?? [] as $item)


                        <tr>


                            <td>

                                {{ $loop->iteration }}

                            </td>


                            <td>

                                {{ $item->siswa->nama_siswa ?? '-' }}

                            </td>


                            <td>

                                {{ $item->siswa->kelas->nama_kelas ?? '-' }}

                            </td>


                            <td>

                                <span class="status-badge">

                                    {{ $item->status_kasus ?? 'Proses' }}

                                </span>

                            </td>


                        </tr>


                    @empty


                        <tr>

                            <td colspan="4" class="text-center">

                                Belum ada data

                            </td>

                        </tr>


                    @endforelse


                    </tbody>


                </table>


            </div>


        </div>





        <div class="card-modern">


            <div class="card-modern-header">


                <div class="card-modern-title">

                    Menu Cepat

                </div>


            </div>




            <div class="quick-menu">


                <a href="{{ route('admin.user.index') }}"
                   class="quick-menu-item">


                    <div class="quick-menu-icon teal">

                        <i class="fas fa-user-cog"></i>

                    </div>


                    <div class="quick-menu-content">

                        <div class="quick-menu-title">

                            Kelola User

                        </div>


                        <div class="quick-menu-desc">

                            Admin, Guru BK, Wali Kelas

                        </div>


                    </div>


                </a>





                <a href="{{ route('admin.kelas.index') }}"
                   class="quick-menu-item">


                    <div class="quick-menu-icon green">

                        <i class="fas fa-school"></i>

                    </div>


                    <div class="quick-menu-content">

                        <div class="quick-menu-title">

                            Data Kelas

                        </div>


                        <div class="quick-menu-desc">

                            Kelola kelas dan jurusan

                        </div>


                    </div>


                </a>





                <a href="{{ route('admin.siswa.index') }}"
                   class="quick-menu-item">


                    <div class="quick-menu-icon pink">

                        <i class="fas fa-user-graduate"></i>

                    </div>


                    <div class="quick-menu-content">

                        <div class="quick-menu-title">

                            Data Siswa

                        </div>


                        <div class="quick-menu-desc">

                            Manajemen siswa

                        </div>


                    </div>


                </a>





                <a href="{{ route('admin.pelanggaran.index') }}"
                   class="quick-menu-item">


                    <div class="quick-menu-icon gold">

                        <i class="fas fa-exclamation-circle"></i>

                    </div>


                    <div class="quick-menu-content">

                        <div class="quick-menu-title">

                            Master Pelanggaran

                        </div>


                        <div class="quick-menu-desc">

                            Atur poin pelanggaran

                        </div>


                    </div>


                </a>


            </div>


        </div>


    </div>


</div>


@endsection
