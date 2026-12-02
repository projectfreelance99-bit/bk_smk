@php
    $editing = isset($konseling) && $konseling;
    $fieldPrefix = $fieldPrefix ?? '';
    $errorContext = $errorContext ?? null;
    $useOldInput = !$errorContext || old('_modal') === $errorContext;
    $hasError = fn(string $field) => $useOldInput && $errors->has($field);
    $fieldId = fn(string $field) => $fieldPrefix . $field;
    $selectedSiswa = $useOldInput ? old('id_siswa', $editing ? $konseling->id_siswa : '') : '';
    $selectedKategori = $useOldInput ? old('id_kategori', $editing ? $konseling->id_kategori : '') : '';
    $defaultTanggal =
        $editing && $konseling->tanggal
            ? \Illuminate\Support\Carbon::parse($konseling->tanggal)->format('Y-m-d')
            : date('Y-m-d');
    $selectedTanggal = $useOldInput ? old('tanggal', $defaultTanggal) : $defaultTanggal;
    $selectedStatus = $useOldInput ? old('status_kasus', $editing ? $konseling->status_kasus : 'proses') : 'proses';
    $selectedHasil = $useOldInput ? old('hasil_konseling', $editing ? $konseling->hasil_konseling : '') : '';
    $selectedWhatsappMode = $useOldInput ? old('whatsapp_mode', 'otomatis') : 'otomatis';
    $selectedWhatsappNumber = $useOldInput ? old('no_whatsapp', '') : '';
@endphp

<div class="row g-3">
    <div class="col-md-6 col-12">
        <label for="{{ $fieldId('id_siswa') }}" class="form-label">Nama Siswa <span class="text-danger">*</span></label>
        <select name="id_siswa" id="{{ $fieldId('id_siswa') }}"
            class="form-select {{ $hasError('id_siswa') ? 'is-invalid' : '' }}" required>
            <option value="">Pilih Siswa</option>
            @foreach ($siswa as $item)
                <option value="{{ $item->id_siswa }}"
                    data-kelas="{{ trim(($item->kelas->tingkat ?? '') . ' ' . ($item->kelas->nama_kelas ?? '') . ' ' . ($item->kelas->jurusan ?? '')) }}"
                    data-wa="{{ $item->no_ortu }}"
                    {{ (string) $selectedSiswa === (string) $item->id_siswa ? 'selected' : '' }}>
                    {{ $item->nama_siswa }}
                </option>
            @endforeach
        </select>
        @if ($hasError('id_siswa'))
            <div class="invalid-feedback">{{ $errors->first('id_siswa') }}</div>
        @endif
    </div>

    <div class="col-md-6 col-12">
        <label for="{{ $fieldId('kelas') }}" class="form-label">Kelas</label>
        <input type="text" id="{{ $fieldId('kelas') }}" class="form-control" readonly
            placeholder="Otomatis dari siswa">
    </div>

    @if ($showWhatsappTemplate)
        <div class="col-md-6 col-12">
            <label for="{{ $fieldId('whatsapp_mode') }}" class="form-label">
                Sumber No. WhatsApp <span class="text-danger">*</span>
            </label>
            <select name="whatsapp_mode" id="{{ $fieldId('whatsapp_mode') }}"
                class="form-select {{ $hasError('whatsapp_mode') ? 'is-invalid' : '' }}" required>
                <option value="otomatis" {{ $selectedWhatsappMode === 'otomatis' ? 'selected' : '' }}>
                    Otomatis dari data siswa
                </option>
                <option value="manual" {{ $selectedWhatsappMode === 'manual' ? 'selected' : '' }}>
                    Ketik nomor manual
                </option>
            </select>
            @if ($hasError('whatsapp_mode'))
                <div class="invalid-feedback">{{ $errors->first('whatsapp_mode') }}</div>
            @endif

            <label for="{{ $fieldId('no_ortu') }}" class="form-label mt-3">
                No. WhatsApp Orang Tua <span class="text-danger">*</span>
            </label>
            <input type="text" name="no_whatsapp" id="{{ $fieldId('no_ortu') }}"
                class="form-control {{ $hasError('no_whatsapp') ? 'is-invalid' : '' }}"
                value="{{ $selectedWhatsappNumber }}" inputmode="tel" maxlength="20" placeholder="Contoh: 081234567890"
                {{ $selectedWhatsappMode === 'otomatis' ? 'readonly' : '' }} required>
            @if ($hasError('no_whatsapp'))
                <div class="invalid-feedback">{{ $errors->first('no_whatsapp') }}</div>
            @endif
            <small id="{{ $fieldId('whatsapp_help') }}" class="text-muted d-block mt-1">
                {{ $selectedWhatsappMode === 'manual'
                    ? 'Nomor manual hanya digunakan untuk pengiriman ini.'
                    : 'Nomor diambil otomatis dari data siswa yang dipilih.' }}
            </small>
        </div>
    @else
        <div class="col-md-6 col-12">
            <label for="{{ $fieldId('no_ortu') }}" class="form-label">No. WhatsApp Orang Tua</label>
            <input type="text" id="{{ $fieldId('no_ortu') }}" class="form-control" readonly
                placeholder="Otomatis dari siswa">
        </div>
    @endif

    <div class="col-md-6 col-12">
        <label for="{{ $fieldId('id_kategori') }}" class="form-label">Jenis Pelanggaran <span
                class="text-danger">*</span></label>
        <select name="id_kategori" id="{{ $fieldId('id_kategori') }}"
            class="form-select js-pelanggaran-search {{ $hasError('id_kategori') ? 'is-invalid' : '' }}"
            data-placeholder="Cari atau pilih pelanggaran" required>
            <option value="">Pilih Pelanggaran</option>
            @foreach ($jenisPelanggaran as $jenis)
                <option value="{{ $jenis->id }}" data-poin="{{ $jenis->poin }}"
                    {{ (string) $selectedKategori === (string) $jenis->id ? 'selected' : '' }}>
                    {{ $jenis->nama_pelanggaran }}
                </option>
            @endforeach
        </select>
        @if ($hasError('id_kategori'))
            <div class="invalid-feedback">{{ $errors->first('id_kategori') }}</div>
        @endif
    </div>

    <div class="col-md-6 col-12">
        <label for="{{ $fieldId('poin') }}" class="form-label">Point Pelanggaran</label>
        <input type="text" id="{{ $fieldId('poin') }}" class="form-control" readonly
            placeholder="Otomatis dari pelanggaran">
    </div>

    <div class="col-md-6 col-12">
        <label for="{{ $fieldId('tanggal') }}" class="form-label">Tanggal Konseling <span
                class="text-danger">*</span></label>
        <input type="date" name="tanggal" id="{{ $fieldId('tanggal') }}"
            class="form-control {{ $hasError('tanggal') ? 'is-invalid' : '' }}" value="{{ $selectedTanggal }}"
            required>
        @if ($hasError('tanggal'))
            <div class="invalid-feedback">{{ $errors->first('tanggal') }}</div>
        @endif
    </div>

    <div class="col-md-6 col-12">
        <label for="{{ $fieldId('status_kasus') }}" class="form-label">Status Konseling <span
                class="text-danger">*</span></label>
        <select name="status_kasus" id="{{ $fieldId('status_kasus') }}"
            class="form-select {{ $hasError('status_kasus') ? 'is-invalid' : '' }}" required>
            <option value="proses" {{ $selectedStatus === 'proses' ? 'selected' : '' }}>Proses</option>
            <option value="selesai" {{ $selectedStatus === 'selesai' ? 'selected' : '' }}>Selesai</option>
        </select>
        @if ($hasError('status_kasus'))
            <div class="invalid-feedback">{{ $errors->first('status_kasus') }}</div>
        @endif
    </div>

    @if ($showWhatsappTemplate)
        <div class="col-md-6 col-12">
            <label for="{{ $fieldId('template_whatsapp_id') }}" class="form-label">Format Pesan WhatsApp</label>
            <select name="template_whatsapp_id" id="{{ $fieldId('template_whatsapp_id') }}"
                class="form-select {{ $hasError('template_whatsapp_id') ? 'is-invalid' : '' }}">
                <option value="">Format bawaan sistem</option>
                @foreach ($whatsappTemplates as $template)
                    <option value="{{ $template->id_template }}"
                        {{ (string) ($useOldInput ? old('template_whatsapp_id', optional($whatsappTemplates->firstWhere('is_default', true))->id_template) : '') === (string) $template->id_template ? 'selected' : '' }}>
                        {{ $template->nama_template }}{{ $template->is_default ? ' (Utama)' : '' }}
                    </option>
                @endforeach
            </select>
            @if ($hasError('template_whatsapp_id'))
                <div class="invalid-feedback">{{ $errors->first('template_whatsapp_id') }}</div>
            @endif
            <small class="text-muted d-block mt-1">
                <a href="{{ route('guru_bk.template_whatsapp.index') }}">Kelola template pesan</a>
            </small>
        </div>
    @endif

    <div class="col-12">
        <label for="{{ $fieldId('hasil_konseling') }}" class="form-label">Hasil Konseling</label>
        <textarea name="hasil_konseling" id="{{ $fieldId('hasil_konseling') }}"
            class="form-control {{ $hasError('hasil_konseling') ? 'is-invalid' : '' }}" rows="5"
            placeholder="Masukkan hasil konseling">{{ $selectedHasil }}</textarea>
        @if ($hasError('hasil_konseling'))
            <div class="invalid-feedback">{{ $errors->first('hasil_konseling') }}</div>
        @endif
    </div>
</div>
