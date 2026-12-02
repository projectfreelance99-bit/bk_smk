@php
    $prefix = $prefix ?? '';
    $context = $context ?? null;
    $useOld = old('_modal') === $context;
    $invalid = fn($f) => $useOld && $errors->has($f);
@endphp
<div class="mb-3">
    <label for="{{ $prefix }}nama_template" class="form-label">Nama Template <span
            class="text-danger">*</span></label><input type="text" name="nama_template"
        id="{{ $prefix }}nama_template" class="form-control {{ $invalid('nama_template') ? 'is-invalid' : '' }}"
        value="{{ $useOld ? old('nama_template') : '' }}" maxlength="100" required>
    @if ($invalid('nama_template'))
        <div class="invalid-feedback">{{ $errors->first('nama_template') }}</div>
    @endif
</div>
<div class="mb-3">
    <div class="d-flex justify-content-between align-items-center gap-2 mb-2"><label for="{{ $prefix }}isi_pesan"
            class="form-label mb-0">Isi Pesan <span class="text-danger">*</span></label><button type="button"
            class="btn btn-sm btn-outline-success btnLoadDefault" data-target="#{{ $prefix }}isi_pesan">Muat
            contoh</button></div>
    <textarea name="isi_pesan" id="{{ $prefix }}isi_pesan"
        class="form-control {{ $invalid('isi_pesan') ? 'is-invalid' : '' }}" maxlength="5000" required>{{ $useOld ? old('isi_pesan') : '' }}</textarea>
    @if ($invalid('isi_pesan'))
        <div class="invalid-feedback">{{ $errors->first('isi_pesan') }}</div>
    @endif
    <div class="wa-help mt-2">Variabel akan diisi otomatis ketika pesan dikirim.</div>
</div>
<div class="form-check"><input type="hidden" name="is_default" value="0"><input type="checkbox" name="is_default"
        id="{{ $prefix }}is_default" class="form-check-input" value="1"
        {{ $useOld && old('is_default') ? 'checked' : '' }}><label for="{{ $prefix }}is_default"
        class="form-check-label">Jadikan template utama</label></div>
