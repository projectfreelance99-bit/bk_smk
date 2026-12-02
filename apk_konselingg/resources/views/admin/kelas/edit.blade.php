@extends('layouts.app')

@section('content')

<div class="container">
    <div class="page-inner">

        <div class="page-header">
            <h3 class="fw-bold mb-3">Data Kelas</h3>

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
                    <a href="#">Data Kelas</a>
                </li>
            </ul>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close">
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}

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

                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Daftar Data Kelas</h4>

                            <button type="button"
                                    class="btn btn-primary btn-round ms-auto"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalTambahKelas">

                                <i class="fa fa-plus"></i>
                                Tambah Kelas

                            </button>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="row mb-3">

                            <div class="col-md-3">
                                <label for="filterBy" class="form-label fw-bold">
                                    Cari Berdasarkan
                                </label>

                                <select id="filterBy" class="form-select">
                                    <option value="">Semua Kolom</option>
                                    <option value="tingkat">Tingkat</option>
                                    <option value="kelas">Nama Kelas</option>
                                    <option value="jurusan">Jurusan</option>
                                    <option value="wali">Wali Kelas</option>
                                </select>
                            </div>

                            <div class="col-md-5">
                                <label for="filterKeyword" class="form-label fw-bold">
                                    Kata Kunci
                                </label>

                                <input type="text"
                                       id="filterKeyword"
                                       class="form-control"
                                       placeholder="Masukkan kata kunci pencarian">
                            </div>

                            <div class="col-md-2 d-flex align-items-end">
                                <button type="button"
                                        id="resetFilter"
                                        class="btn btn-secondary w-100">
                                    Reset
                                </button>
                            </div>

                        </div>

                        <div class="table-responsive">

                            <table id="basic-datatables"
                                   class="display table table-striped table-hover">

                                <thead>
                                    <tr>
                                        <th style="width: 50px;">No</th>
                                        <th>Tingkat</th>
                                        <th>Nama Kelas</th>
                                        <th>Jurusan</th>
                                        <th>Wali Kelas</th>
                                        <th style="width: 160px;">Aksi</th>
                                    </tr>
                                </thead>

                                <tfoot>
                                    <tr>
                                        <th>No</th>
                                        <th>Tingkat</th>
                                        <th>Nama Kelas</th>
                                        <th>Jurusan</th>
                                        <th>Wali Kelas</th>
                                        <th>Aksi</th>
                                    </tr>
                                </tfoot>

                                <tbody>

                                    @foreach($kelas as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>

                                            <td>
                                                <span class="badge badge-primary">
                                                    {{ $item->tingkat ?? '-' }}
                                                </span>
                                            </td>

                                            <td>{{ $item->nama_kelas ?? '-' }}</td>

                                            <td>{{ $item->jurusan ?? '-' }}</td>

                                            <td>
                                                @if($item->waliKelas)
                                                    {{ $item->waliKelas->nama ?? '-' }}
                                                @else
                                                    <span class="badge badge-secondary">
                                                        Belum ditentukan
                                                    </span>
                                                @endif
                                            </td>

                                            <td>
                                                <div class="form-button-action">

                                                    <button type="button"
                                                            class="btn btn-link btn-primary btn-lg btnEditKelas"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalEditKelas"
                                                            data-id="{{ $item->id_kelas }}"
                                                            data-tingkat="{{ $item->tingkat }}"
                                                            data-nama_kelas="{{ $item->nama_kelas }}"
                                                            data-jurusan="{{ $item->jurusan }}"
                                                            data-wali="{{ $item->id_wali_kelas }}"
                                                            title="Edit">

                                                        <i class="fa fa-edit"></i>

                                                    </button>

                                                    <form action="{{ route('admin.kelas.delete', $item->id_kelas) }}"
                                                          method="POST"
                                                          style="display: inline;"
                                                          data-confirm-message="Data kelas yang dihapus tidak dapat dikembalikan.">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="btn btn-link btn-danger"
                                                                title="Hapus">

                                                            <i class="fa fa-times"></i>

                                                        </button>

                                                    </form>

                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>
        </div>

    </div>
</div>


<div class="modal fade"
     id="modalTambahKelas"
     tabindex="-1"
     aria-labelledby="modalTambahKelasLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form action="{{ route('admin.kelas.store') }}" method="POST">
                @csrf

                <input type="hidden" name="_modal" value="tambah">

                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahKelasLabel">
                        <i class="fa fa-plus"></i>
                        Tambah Data Kelas
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                    </button>
                </div>

                <div class="modal-body">

                    @if($errors->any() && old('_modal') === 'tambah')
                        <div class="alert alert-danger">
                            <strong>Data belum valid.</strong>
                            Periksa kembali form tambah kelas.
                        </div>
                    @endif

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tingkat">
                                    Tingkat <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="tingkat"
                                       id="tingkat"
                                       class="form-control @error('tingkat') {{ old('_modal') === 'tambah' ? 'is-invalid' : '' }} @enderror"
                                       value="{{ old('_modal') === 'tambah' ? old('tingkat') : '' }}"
                                       placeholder="Contoh: X, XI, XII"
                                       required>

                                @if(old('_modal') === 'tambah')
                                    @error('tingkat')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                @endif
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nama_kelas">
                                    Nama Kelas <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="nama_kelas"
                                       id="nama_kelas"
                                       class="form-control @error('nama_kelas') {{ old('_modal') === 'tambah' ? 'is-invalid' : '' }} @enderror"
                                       value="{{ old('_modal') === 'tambah' ? old('nama_kelas') : '' }}"
                                       placeholder="Contoh: RPL 1"
                                       required>

                                @if(old('_modal') === 'tambah')
                                    @error('nama_kelas')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                @endif
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jurusan">Jurusan</label>

                                <input type="text"
                                       name="jurusan"
                                       id="jurusan"
                                       class="form-control @error('jurusan') {{ old('_modal') === 'tambah' ? 'is-invalid' : '' }} @enderror"
                                       value="{{ old('_modal') === 'tambah' ? old('jurusan') : '' }}"
                                       placeholder="Contoh: Rekayasa Perangkat Lunak">

                                @if(old('_modal') === 'tambah')
                                    @error('jurusan')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                @endif
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="id_wali_kelas">Wali Kelas</label>

                                <select name="id_wali_kelas"
                                        id="id_wali_kelas"
                                        class="form-select @error('id_wali_kelas') {{ old('_modal') === 'tambah' ? 'is-invalid' : '' }} @enderror">

                                    <option value="">-- Pilih Wali Kelas --</option>

                                    @foreach(($waliKelas ?? []) as $wali)
                                        <option value="{{ $wali->id }}"
                                            {{ old('_modal') === 'tambah' && old('id_wali_kelas') == $wali->id ? 'selected' : '' }}>

                                            {{ $wali->nama ?? '-' }}

                                        </option>
                                    @endforeach

                                </select>

                                @if(old('_modal') === 'tambah')
                                    @error('id_wali_kelas')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                @endif
                            </div>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-danger"
                            data-bs-dismiss="modal">

                        <i class="fa fa-times"></i>
                        Batal

                    </button>

                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-save"></i>
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


<div class="modal fade"
     id="modalEditKelas"
     tabindex="-1"
     aria-labelledby="modalEditKelasLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form id="formEditKelas" method="POST">
                @csrf
                @method('PUT')

                <input type="hidden" name="_modal" value="edit">
                <input type="hidden" name="id_kelas" id="edit_id_kelas_hidden" value="{{ old('id_kelas') }}">

                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditKelasLabel">
                        <i class="fa fa-edit"></i>
                        Edit Data Kelas
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                    </button>
                </div>

                <div class="modal-body">

                    @if($errors->any() && old('_modal') === 'edit')
                        <div class="alert alert-danger">
                            <strong>Data belum valid.</strong>
                            Periksa kembali form edit kelas.
                        </div>
                    @endif

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_tingkat">
                                    Tingkat <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="tingkat"
                                       id="edit_tingkat"
                                       class="form-control @error('tingkat') {{ old('_modal') === 'edit' ? 'is-invalid' : '' }} @enderror"
                                       placeholder="Contoh: X, XI, XII"
                                       required>

                                @if(old('_modal') === 'edit')
                                    @error('tingkat')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                @endif
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_nama_kelas">
                                    Nama Kelas <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="nama_kelas"
                                       id="edit_nama_kelas"
                                       class="form-control @error('nama_kelas') {{ old('_modal') === 'edit' ? 'is-invalid' : '' }} @enderror"
                                       placeholder="Contoh: RPL 1"
                                       required>

                                @if(old('_modal') === 'edit')
                                    @error('nama_kelas')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                @endif
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_jurusan">Jurusan</label>

                                <input type="text"
                                       name="jurusan"
                                       id="edit_jurusan"
                                       class="form-control @error('jurusan') {{ old('_modal') === 'edit' ? 'is-invalid' : '' }} @enderror"
                                       placeholder="Contoh: Rekayasa Perangkat Lunak">

                                @if(old('_modal') === 'edit')
                                    @error('jurusan')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                @endif
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_id_wali_kelas">Wali Kelas</label>

                                <select name="id_wali_kelas"
                                        id="edit_id_wali_kelas"
                                        class="form-select @error('id_wali_kelas') {{ old('_modal') === 'edit' ? 'is-invalid' : '' }} @enderror">

                                    <option value="">-- Pilih Wali Kelas --</option>

                                    @foreach(($waliKelas ?? []) as $wali)
                                        <option value="{{ $wali->id }}">
                                            {{ $wali->nama ?? '-' }}
                                        </option>
                                    @endforeach

                                </select>

                                @if(old('_modal') === 'edit')
                                    @error('id_wali_kelas')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                @endif
                            </div>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-danger"
                            data-bs-dismiss="modal">

                        <i class="fa fa-times"></i>
                        Batal

                    </button>

                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-save"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection

@push('scripts')

<script>
    $(document).ready(function () {

        var table = $('#basic-datatables').DataTable({});

        $('#filterBy, #filterKeyword').on('keyup change', function () {

            var filterBy = $('#filterBy').val();
            var keyword = $('#filterKeyword').val();

            table.search('');
            table.columns().search('');

            if (filterBy === 'tingkat') {

                table.column(1).search(keyword);

            } else if (filterBy === 'kelas') {

                table.column(2).search(keyword);

            } else if (filterBy === 'jurusan') {

                table.column(3).search(keyword);

            } else if (filterBy === 'wali') {

                table.column(4).search(keyword);

            } else {

                table.search(keyword);

            }

            table.draw();

        });

        $('#resetFilter').on('click', function () {

            $('#filterBy').val('');
            $('#filterKeyword').val('');

            table.search('');
            table.columns().search('');
            table.draw();

        });

        function fillEditKelas(data) {

            var actionUrl = "{{ url('/admin/kelas/update') }}/" + data.id;

            $('#formEditKelas').attr('action', actionUrl);

            $('#edit_id_kelas_hidden').val(data.id);
            $('#edit_tingkat').val(data.tingkat);
            $('#edit_nama_kelas').val(data.nama_kelas);
            $('#edit_jurusan').val(data.jurusan);
            $('#edit_id_wali_kelas').val(data.wali);

        }

        $('.btnEditKelas').on('click', function () {

            fillEditKelas({
                id: $(this).data('id'),
                tingkat: $(this).data('tingkat'),
                nama_kelas: $(this).data('nama_kelas'),
                jurusan: $(this).data('jurusan'),
                wali: $(this).data('wali')
            });

        });

        var oldModal = @json(old('_modal'));

        if (oldModal === 'tambah') {

            var modalTambah = document.getElementById('modalTambahKelas');

            if (modalTambah) {
                new bootstrap.Modal(modalTambah).show();
            }

        }

        if (oldModal === 'edit') {

            fillEditKelas({
                id: @json(old('id_kelas')),
                tingkat: @json(old('tingkat')),
                nama_kelas: @json(old('nama_kelas')),
                jurusan: @json(old('jurusan')),
                wali: @json(old('id_wali_kelas'))
            });

            var modalEdit = document.getElementById('modalEditKelas');

            if (modalEdit) {
                new bootstrap.Modal(modalEdit).show();
            }

        }

    });
</script>

@endpush
