@extends('layouts.app')

@section('content')

    <div class="page-header">
        <h3 class="fw-bold mb-3">Data Siswa</h3>

        <ul class="breadcrumbs mb-3">

            <li class="nav-home">
                <a href="{{ route('bk.dashboard') }}">
                    <i class="icon-home"></i>
                </a>
            </li>

            <li class="separator">
                <i class="icon-arrow-right"></i>
            </li>

            <li class="nav-item">
                <a href="{{ route('bk.siswa.index') }}">
                    Data Siswa
                </a>
            </li>

            <li class="separator">
                <i class="icon-arrow-right"></i>
            </li>

            <li class="nav-item">
                <a href="#">
                    Tambah Siswa
                </a>
            </li>

        </ul>
    </div>


    <div class="row">
        <div class="col-md-12">

            <div class="card">

                <div class="card-header">
                    <div class="card-title">
                        Form Tambah Data Siswa
                    </div>
                </div>

                <form action="{{ route('bk.siswa.store') }}" method="POST">
                    @csrf

                    <div class="card-body">

                        {{-- Error validasi --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">

                                <strong>Terjadi kesalahan!</strong>

                                <ul class="mb-0 mt-2">

                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach

                                </ul>

                            </div>
                        @endif


                        <div class="row">

                            {{-- ========================= --}}
                            {{-- NIS --}}
                            {{-- ========================= --}}
                            <div class="col-md-6">

                                <div class="form-group form-group-default">

                                    <label for="nis">
                                        NIS <span class="text-danger">*</span>
                                    </label>

                                    <input type="text" name="nis" id="nis"
                                        class="form-control @error('nis') is-invalid @enderror" placeholder="Masukkan NIS"
                                        value="{{ old('nis') }}" required>

                                    @error('nis')
                                        <small class="text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror

                                </div>

                            </div>


                            {{-- ========================= --}}
                            {{-- NISN --}}
                            {{-- ========================= --}}
                            <div class="col-md-6">

                                <div class="form-group form-group-default">

                                    <label for="nisn">
                                        NISN <span class="text-danger">*</span>
                                    </label>

                                    <input type="text" name="nisn" id="nisn"
                                        class="form-control @error('nisn') is-invalid @enderror" placeholder="Masukkan NISN"
                                        value="{{ old('nisn') }}" required>

                                    @error('nisn')
                                        <small class="text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror

                                </div>

                            </div>


                            {{-- ========================= --}}
                            {{-- NAMA --}}
                            {{-- ========================= --}}
                            <div class="col-md-12">

                                <div class="form-group form-group-default">

                                    <label for="nama">
                                        Nama Lengkap Siswa <span class="text-danger">*</span>
                                    </label>

                                    <input type="text" name="nama" id="nama"
                                        class="form-control @error('nama') is-invalid @enderror"
                                        placeholder="Masukkan nama lengkap siswa" value="{{ old('nama') }}" required>

                                    @error('nama')
                                        <small class="text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror

                                </div>

                            </div>


                            {{-- ========================= --}}
                            {{-- JENIS KELAMIN --}}
                            {{-- ========================= --}}
                            <div class="col-md-6">

                                <div class="form-group form-group-default">

                                    <label for="jenis_kelamin">
                                        Jenis Kelamin <span class="text-danger">*</span>
                                    </label>

                                    <select name="jenis_kelamin" id="jenis_kelamin"
                                        class="form-select @error('jenis_kelamin') is-invalid @enderror" required>

                                        <option value="">
                                            -- Pilih Jenis Kelamin --
                                        </option>

                                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>
                                            Laki-laki
                                        </option>

                                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>
                                            Perempuan
                                        </option>

                                    </select>

                                    @error('jenis_kelamin')
                                        <small class="text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror

                                </div>

                            </div>


                            {{-- ========================= --}}
                            {{-- TEMPAT LAHIR --}}
                            {{-- ========================= --}}
                            <div class="col-md-6">

                                <div class="form-group form-group-default">

                                    <label for="tempat_lahir">
                                        Tempat Lahir
                                    </label>

                                    <input type="text" name="tempat_lahir" id="tempat_lahir"
                                        class="form-control @error('tempat_lahir') is-invalid @enderror"
                                        placeholder="Contoh: Jember" value="{{ old('tempat_lahir') }}">

                                    @error('tempat_lahir')
                                        <small class="text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror

                                </div>

                            </div>


                            {{-- ========================= --}}
                            {{-- TANGGAL LAHIR --}}
                            {{-- ========================= --}}
                            <div class="col-md-6">

                                <div class="form-group form-group-default">

                                    <label for="tanggal_lahir">
                                        Tanggal Lahir
                                    </label>

                                    <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                                        class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                        value="{{ old('tanggal_lahir') }}">

                                    @error('tanggal_lahir')
                                        <small class="text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror

                                </div>

                            </div>


                            {{-- ========================= --}}
                            {{-- KELAS --}}
                            {{-- ========================= --}}
                            <div class="col-md-6">

                                <div class="form-group form-group-default">

                                    <label for="kelas">
                                        Kelas <span class="text-danger">*</span>
                                    </label>

                                    <input type="text" name="kelas" id="kelas"
                                        class="form-control @error('kelas') is-invalid @enderror"
                                        placeholder="Contoh: XI RPL 1" value="{{ old('kelas') }}" required>

                                    @error('kelas')
                                        <small class="text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror

                                </div>

                            </div>


                            {{-- ========================= --}}
                            {{-- JURUSAN --}}
                            {{-- ========================= --}}
                            <div class="col-md-6">

                                <div class="form-group form-group-default">

                                    <label for="jurusan">
                                        Jurusan
                                    </label>

                                    <input type="text" name="jurusan" id="jurusan"
                                        class="form-control @error('jurusan') is-invalid @enderror"
                                        placeholder="Contoh: Rekayasa Perangkat Lunak" value="{{ old('jurusan') }}">

                                    @error('jurusan')
                                        <small class="text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror

                                </div>

                            </div>


                            {{-- ========================= --}}
                            {{-- ALAMAT --}}
                            {{-- ========================= --}}
                            <div class="col-md-12">

                                <div class="form-group form-group-default">

                                    <label for="alamat">
                                        Alamat
                                    </label>

                                    <textarea name="alamat" id="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror"
                                        placeholder="Masukkan alamat lengkap siswa">{{ old('alamat') }}</textarea>

                                    @error('alamat')
                                        <small class="text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror

                                </div>

                            </div>


                            {{-- ========================= --}}
                            {{-- NAMA AYAH --}}
                            {{-- ========================= --}}
                            <div class="col-md-6">

                                <div class="form-group form-group-default">

                                    <label for="nama_ayah">
                                        Nama Ayah
                                    </label>

                                    <input type="text" name="nama_ayah" id="nama_ayah"
                                        class="form-control @error('nama_ayah') is-invalid @enderror"
                                        placeholder="Masukkan nama ayah" value="{{ old('nama_ayah') }}">

                                    @error('nama_ayah')
                                        <small class="text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror

                                </div>

                            </div>


                            {{-- ========================= --}}
                            {{-- NAMA IBU --}}
                            {{-- ========================= --}}
                            <div class="col-md-6">

                                <div class="form-group form-group-default">

                                    <label for="nama_ibu">
                                        Nama Ibu
                                    </label>

                                    <input type="text" name="nama_ibu" id="nama_ibu"
                                        class="form-control @error('nama_ibu') is-invalid @enderror"
                                        placeholder="Masukkan nama ibu" value="{{ old('nama_ibu') }}">

                                    @error('nama_ibu')
                                        <small class="text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror

                                </div>

                            </div>


                            {{-- ========================= --}}
                            {{-- NO WHATSAPP ORANG TUA --}}
                            {{-- ========================= --}}
                            <div class="col-md-6">

                                <div class="form-group form-group-default">

                                    <label for="no_wa_orang_tua">
                                        No. WhatsApp Orang Tua
                                    </label>

                                    <input type="text" name="no_wa_orang_tua" id="no_wa_orang_tua"
                                        class="form-control @error('no_wa_orang_tua') is-invalid @enderror"
                                        placeholder="Contoh: 081234567890" value="{{ old('no_wa_orang_tua') }}">

                                    @error('no_wa_orang_tua')
                                        <small class="text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ========================= --}}
                    {{-- TOMBOL --}}
                    {{-- ========================= --}}
                    <div class="card-action">

                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-save"></i>
                            Simpan
                        </button>

                        <a href="{{ route('bk.siswa.index') }}" class="btn btn-danger">
                            <i class="fa fa-times"></i>
                            Batal
                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>

@endsection
