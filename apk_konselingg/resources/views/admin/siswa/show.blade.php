@extends('layouts.app')

@section('content')

<style>
#swShowPage {
    --sw-teal-1: #0d5c63;
    --sw-teal-2: #14a0ab;
    --sw-teal-soft: #e5f7f8;
    --sw-border: #e6eef1;
    --sw-text: #1a2a3a;
    --sw-muted: #7a8399;
    --sw-shadow: 0 2px 12px rgba(13,92,99,.08);
    padding: 4px 0 24px;
}

#swShowPage .sw-breadcrumb {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #fff;
    border: 1px solid var(--sw-border);
    border-radius: 12px;
    padding: 8px 16px 8px 8px;
    margin-bottom: 20px;
    font-size: .85rem;
    box-shadow: var(--sw-shadow);
}

#swShowPage .sw-bc-home {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: var(--sw-teal-soft);
    color: var(--sw-teal-2);
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

#swShowPage .sw-bc-text {
    color: var(--sw-muted);
    font-weight: 500;
    text-decoration: none;
}

#swShowPage .sw-bc-sep {
    color: #a8b2c1;
}

#swShowPage .sw-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 24px;
}

#swShowPage .sw-head h1 {
    font-size: 2rem;
    font-weight: 700;
    color: var(--sw-text);
    margin: 0;
}

#swShowPage .sw-card {
    background: #fff;
    border: 1px solid var(--sw-border);
    border-radius: 20px;
    box-shadow: var(--sw-shadow);
    overflow: hidden;
}

#swShowPage .sw-card-header {
    padding: 22px 26px;
    border-bottom: 1px solid var(--sw-border);
    background: #f8fcfd;
}

#swShowPage .sw-card-title {
    margin: 0;
    font-size: 1rem;
    font-weight: 700;
    color: var(--sw-text);
    display: flex;
    align-items: center;
    gap: 10px;
}

#swShowPage .sw-card-title i {
    color: var(--sw-teal-2);
}

#swShowPage .sw-card-body {
    padding: 26px;
}

#swShowPage .sw-profile {
    display: flex;
    align-items: center;
    gap: 18px;
    margin-bottom: 26px;
}

#swShowPage .sw-avatar {
    width: 72px;
    height: 72px;
    border-radius: 18px;
    background: linear-gradient(135deg, var(--sw-teal-1), var(--sw-teal-2));
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.7rem;
    font-weight: 800;
    flex-shrink: 0;
}

#swShowPage .sw-profile-name {
    margin: 0 0 6px;
    font-size: 1.35rem;
    font-weight: 700;
    color: var(--sw-text);
}

#swShowPage .sw-profile-sub {
    color: var(--sw-muted);
    font-size: .9rem;
}

#swShowPage .sw-detail-table {
    width: 100%;
    border-collapse: collapse;
}

#swShowPage .sw-detail-table th,
#swShowPage .sw-detail-table td {
    padding: 16px 0;
    border-bottom: 1px solid #f0f5f7;
    vertical-align: top;
}

#swShowPage .sw-detail-table th {
    width: 230px;
    color: var(--sw-muted);
    font-size: .85rem;
    font-weight: 700;
}

#swShowPage .sw-detail-table td {
    color: var(--sw-text);
    font-size: .9rem;
    font-weight: 500;
}

#swShowPage .sw-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 12px;
    border-radius: 10px;
    font-size: .8rem;
    font-weight: 600;
}

#swShowPage .sw-badge-l {
    background: #e6f7ff;
    color: #0369a1;
}

#swShowPage .sw-badge-p {
    background: #fdf2f8;
    color: #be185d;
}

#swShowPage .sw-badge-kelas {
    background: #fff4d6;
    color: #8a5b00;
}

#swShowPage .sw-link-wa {
    color: var(--sw-teal-2);
    font-weight: 700;
    text-decoration: none;
}

#swShowPage .sw-link-wa:hover {
    text-decoration: underline;
}

#swShowPage .sw-card-footer {
    padding: 18px 26px;
    border-top: 1px solid var(--sw-border);
    background: #f8fcfd;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

#swShowPage .sw-btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    height: 44px;
    padding: 0 18px;
    border-radius: 12px;
    background: #fff;
    border: 1px solid var(--sw-border);
    color: var(--sw-muted);
    font-weight: 700;
    text-decoration: none;
}

#swShowPage .sw-btn-back:hover {
    background: var(--sw-teal-soft);
    color: var(--sw-teal-1);
}

#swShowPage .sw-btn-main {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    height: 44px;
    padding: 0 18px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--sw-teal-1), var(--sw-teal-2));
    color: #fff;
    font-weight: 700;
    text-decoration: none;
}

#swShowPage .sw-btn-main:hover {
    color: #fff;
}
</style>

<div id="swShowPage">

    <div class="sw-breadcrumb">
        <span class="sw-bc-home">
            <i class="fa fa-home"></i>
        </span>

        <a href="{{ route('admin.dashboard') }}" class="sw-bc-text">
            Dashboard
        </a>

        <span class="sw-bc-sep">›</span>

        <a href="{{ route('admin.siswa.index') }}" class="sw-bc-text">
            Data Siswa
        </a>

        <span class="sw-bc-sep">›</span>

        <span class="sw-bc-text">
            Detail Siswa
        </span>
    </div>

    <div class="sw-head">
        <h1>Detail Siswa</h1>
    </div>

    <div class="row">
        <div class="col-md-8">

            <div class="sw-card">

                <div class="sw-card-header">
                    <h4 class="sw-card-title">
                        <i class="fa fa-user-graduate"></i>
                        Informasi Data Siswa
                    </h4>
                </div>

                <div class="sw-card-body">

                    <div class="sw-profile">
                        <div class="sw-avatar">
                            {{ strtoupper(substr($siswa->nama_siswa ?? 'S', 0, 1)) }}
                        </div>

                        <div>
                            <h2 class="sw-profile-name">
                                {{ $siswa->nama_siswa ?? '-' }}
                            </h2>

                            <div class="sw-profile-sub">
                                ID Siswa: {{ $siswa->id_siswa ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <table class="sw-detail-table">
                        <tr>
                            <th>Nama Siswa</th>
                            <td>{{ $siswa->nama_siswa ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Kelas</th>
                            <td>
                                @if($siswa->kelas)
                                    <span class="sw-badge sw-badge-kelas">
                                        <i class="fa fa-school"></i>
                                        {{ $siswa->kelas->tingkat ?? '' }}
                                        {{ $siswa->kelas->nama_kelas ?? '' }}
                                        {{ $siswa->kelas->jurusan ?? '' }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>
                                @if($siswa->jenis_kelamin === 'L')
                                    <span class="sw-badge sw-badge-l">
                                        <i class="fa fa-mars"></i>
                                        Laki-laki
                                    </span>
                                @elseif($siswa->jenis_kelamin === 'P')
                                    <span class="sw-badge sw-badge-p">
                                        <i class="fa fa-venus"></i>
                                        Perempuan
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <th>No. WhatsApp Orang Tua</th>
                            <td>
                                @if(!empty($siswa->no_ortu))
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siswa->no_ortu) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="sw-link-wa">

                                        <i class="fab fa-whatsapp"></i>
                                        {{ $siswa->no_ortu }}

                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    </table>

                </div>

                <div class="sw-card-footer">
                    <a href="{{ route('admin.siswa.index') }}" class="sw-btn-back">
                        <i class="fa fa-arrow-left"></i>
                        Kembali
                    </a>

                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siswa->no_ortu ?? '') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="sw-btn-main">

                        <i class="fab fa-whatsapp"></i>
                        Hubungi Orang Tua

                    </a>
                </div>

            </div>

        </div>
    </div>

</div>

@endsection
