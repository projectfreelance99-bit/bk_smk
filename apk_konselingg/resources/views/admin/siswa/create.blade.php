@extends('layouts.app')

@section('content')

<div class="container">
    <div class="page-inner">

        <div class="page-header">
            <h3 class="fw-bold mb-3">Tambah Data Siswa</h3>

            <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="icon-home"></i>
                    </a>
                </li>

                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>

                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.siswa.index') }}">Data Siswa</a>
                </li>

                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>

                <li class="nav-item">
                    <a href="#">Tambah Siswa</a>
                </li>
            </ul>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Terjadi kesalahan!</strong> Periksa kembali data yang Anda masukkan.

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close">
                </button>
            </div>
        @endif

        <div class="row">
            <div class="col-md-12">

                <div class="card">

                    <form action="{{ route('admin.siswa.store') }}" method="POST">
                        @csrf

                        <div class="card-header">
                            <div class="card-title">Form Tambah Data Siswa</div>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label for="nama_siswa">Nama Siswa</label>

                                        <input type="text"
                                               name="nama_siswa"
                                               id="nama_siswa"
                                               class="form-control @error('nama_siswa') is-invalid @enderror"
                                               value="{{ old('nama_siswa') }}"
                                               placeholder="Masukkan nama siswa"
                                               required>

                                        @error('nama_siswa')
                                            <small class="text-danger">
                                                {{ $message }}
                                            </small>
                                        @enderror
                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label for="id_kelas">Kelas</label>

                                        <select name="id_kelas"
                                                id="id_kelas"
                                                class="form-select @error('id_kelas') is-invalid @enderror"
                                                required>

                                            <option value="">-- Pilih Kelas --</option>

                                            @foreach ($kelas as $item)
                                                <option value="{{ $item->id_kelas }}"
                                                    {{ old('id_kelas') == $item->id_kelas ? 'selected' : '' }}>

                                                    {{ $item->tingkat ?? '' }}
                                                    {{ $item->nama_kelas ?? '' }}
                                                    {{ $item->jurusan ?? '' }}

                                                </option>
                                            @endforeach

                                        </select>

                                        @error('id_kelas')
                                            <small class="text-danger">
                                                {{ $message }}
                                            </small>
                                        @enderror
                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label>Jenis Kelamin</label>

                                        <div class="d-flex">

                                            <div class="form-check">
                                                <input class="form-check-input @error('jenis_kelamin') is-invalid @enderror"
                                                       type="radio"
                                                       name="jenis_kelamin"
                                                       id="jenis_kelamin_l"
                                                       value="L"
                                                       {{ old('jenis_kelamin') == 'L' ? 'checked' : '' }}
                                                       required>

                                                <label class="form-check-label" for="jenis_kelamin_l">
                                                    Laki-laki
                                                </label>
                                            </div>

                                            <div class="form-check ms-3">
                                                <input class="form-check-input @error('jenis_kelamin') is-invalid @enderror"
                                                       type="radio"
                                                       name="jenis_kelamin"
                                                       id="jenis_kelamin_p"
                                                       value="P"
                                                       {{ old('jenis_kelamin') == 'P' ? 'checked' : '' }}
                                                       required>

                                                <label class="form-check-label" for="jenis_kelamin_p">
                                                    Perempuan
                                                </label>
                                            </div>

                                        </div>

                                        @error('jenis_kelamin')
                                            <small class="text-danger">
                                                {{ $message }}
                                            </small>
                                        @enderror
                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label for="no_ortu">No. WhatsApp Orang Tua</label>

                                        <input type="text"
                                               name="no_ortu"
                                               id="no_ortu"
                                               class="form-control @error('no_ortu') is-invalid @enderror"
                                               value="{{ old('no_ortu') }}"
                                               placeholder="Contoh: 081234567890"
                                               required>

                                        @error('no_ortu')
                                            <small class="text-danger">
                                                {{ $message }}
                                            </small>
                                        @enderror
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="card-action">
                            <button type="submit" class="btn btn-success">
                                <i class="fa fa-save"></i>
                                Simpan
                            </button>

                            <a href="{{ route('admin.siswa.index') }}" class="btn btn-danger">
                                <i class="fa fa-times"></i>
                                Batal
                            </a>
                        </div>

                    </form>

                </div>

            </div>
        </div>

    </div>
</div>

@endsection
