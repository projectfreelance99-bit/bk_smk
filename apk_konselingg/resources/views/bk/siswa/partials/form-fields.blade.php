@php
    $prefix = $prefix ?? '';
    $context = $context ?? null;
    $useOld = old('_modal') === $context;
    $invalid = fn($field) => $useOld && $errors->has($field);
@endphp
<div class="row g-3">
    <div class="col-md-6"><label for="{{ $prefix }}nama_siswa" class="form-label">Nama Siswa <span
                class="text-danger">*</span></label><input type="text" name="nama_siswa"
            id="{{ $prefix }}nama_siswa" class="form-control {{ $invalid('nama_siswa') ? 'is-invalid' : '' }}"
            value="{{ $useOld ? old('nama_siswa') : '' }}" required>
        @if ($invalid('nama_siswa'))
            <div class="invalid-feedback">{{ $errors->first('nama_siswa') }}</div>
        @endif
    </div>
    <div class="col-md-6"><label for="{{ $prefix }}id_kelas" class="form-label">Kelas <span
                class="text-danger">*</span></label><select name="id_kelas" id="{{ $prefix }}id_kelas"
            class="form-select {{ $invalid('id_kelas') ? 'is-invalid' : '' }}" required>
            <option value="">Pilih kelas</option>
            @foreach ($kelas as $item)
                <option value="{{ $item->id_kelas }}"
                    {{ $useOld && (string) old('id_kelas') === (string) $item->id_kelas ? 'selected' : '' }}>
                    {{ trim(($item->tingkat ?? '') . ' ' . ($item->nama_kelas ?? '') . ' ' . ($item->jurusan ?? '')) }}
                </option>
            @endforeach
        </select>
        @if ($invalid('id_kelas'))
            <div class="invalid-feedback">{{ $errors->first('id_kelas') }}</div>
        @endif
    </div>
    <div class="col-md-6"><label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
        <div class="d-flex gap-4 pt-2">
            <div class="form-check"><input class="form-check-input" type="radio" name="jenis_kelamin"
                    id="{{ $prefix }}jk_l" value="L"
                    {{ $useOld && old('jenis_kelamin') === 'L' ? 'checked' : '' }} required><label
                    class="form-check-label" for="{{ $prefix }}jk_l">Laki-laki</label></div>
            <div class="form-check"><input class="form-check-input" type="radio" name="jenis_kelamin"
                    id="{{ $prefix }}jk_p" value="P"
                    {{ $useOld && old('jenis_kelamin') === 'P' ? 'checked' : '' }} required><label
                    class="form-check-label" for="{{ $prefix }}jk_p">Perempuan</label></div>
        </div>
        @if ($invalid('jenis_kelamin'))
            <small class="text-danger">{{ $errors->first('jenis_kelamin') }}</small>
        @endif
    </div>
    <div class="col-md-6"><label for="{{ $prefix }}no_ortu" class="form-label">WhatsApp Orang Tua <span
                class="text-danger">*</span></label><input type="text" name="no_ortu"
            id="{{ $prefix }}no_ortu" class="form-control {{ $invalid('no_ortu') ? 'is-invalid' : '' }}"
            value="{{ $useOld ? old('no_ortu') : '' }}" placeholder="081234567890" required>
        @if ($invalid('no_ortu'))
            <div class="invalid-feedback">{{ $errors->first('no_ortu') }}</div>
        @endif
    </div>
</div>
