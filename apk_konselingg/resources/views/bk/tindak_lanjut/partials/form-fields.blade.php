@php
    $prefix = $prefix ?? '';
    $context = $context ?? null;
    $useOld = old('_modal') === $context;
    $invalid = fn($field) => $useOld && $errors->has($field);
@endphp
<div class="row g-3">
    <div class="col-md-6"><label for="{{ $prefix }}id_konseling" class="form-label">Konseling <span
                class="text-danger">*</span></label><select name="id_konseling" id="{{ $prefix }}id_konseling"
            class="form-select {{ $invalid('id_konseling') ? 'is-invalid' : '' }}" required>
            <option value="">Pilih konseling</option>
            @foreach ($konseling as $item)
                <option value="{{ $item->id_konseling }}"
                    {{ $useOld && (string) old('id_konseling') === (string) $item->id_konseling ? 'selected' : '' }}>
                    {{ $item->siswa->nama_siswa ?? '-' }} -
                    {{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') : '-' }}</option>
            @endforeach
        </select>
        @if ($invalid('id_konseling'))
            <div class="invalid-feedback">{{ $errors->first('id_konseling') }}</div>
        @endif
    </div>
    <div class="col-md-6"><label for="{{ $prefix }}tanggal_monitoring" class="form-label">Tanggal Monitoring <span
                class="text-danger">*</span></label><input type="date" name="tanggal_monitoring"
            id="{{ $prefix }}tanggal_monitoring"
            class="form-control {{ $invalid('tanggal_monitoring') ? 'is-invalid' : '' }}"
            value="{{ $useOld ? old('tanggal_monitoring', date('Y-m-d')) : date('Y-m-d') }}" required>
        @if ($invalid('tanggal_monitoring'))
            <div class="invalid-feedback">{{ $errors->first('tanggal_monitoring') }}</div>
        @endif
    </div>
    <div class="col-md-6"><label for="{{ $prefix }}status" class="form-label">Status <span
                class="text-danger">*</span></label><select name="status" id="{{ $prefix }}status"
            class="form-select {{ $invalid('status') ? 'is-invalid' : '' }}" required>
            <option value="proses" {{ $useOld && old('status') === 'proses' ? 'selected' : '' }}>Proses</option>
            <option value="selesai" {{ $useOld && old('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
        </select>
        @if ($invalid('status'))
            <div class="invalid-feedback">{{ $errors->first('status') }}</div>
        @endif
    </div>
    <div class="col-12"><label for="{{ $prefix }}tindakan" class="form-label">Tindakan <span
                class="text-danger">*</span></label>
        <textarea name="tindakan" id="{{ $prefix }}tindakan"
            class="form-control {{ $invalid('tindakan') ? 'is-invalid' : '' }}" rows="4" required>{{ $useOld ? old('tindakan') : '' }}</textarea>
        @if ($invalid('tindakan'))
            <div class="invalid-feedback">{{ $errors->first('tindakan') }}</div>
        @endif
    </div>
    <div class="col-12"><label for="{{ $prefix }}hasil_monitoring" class="form-label">Hasil Monitoring</label>
        <textarea name="hasil_monitoring" id="{{ $prefix }}hasil_monitoring"
            class="form-control {{ $invalid('hasil_monitoring') ? 'is-invalid' : '' }}" rows="4">{{ $useOld ? old('hasil_monitoring') : '' }}</textarea>
        @if ($invalid('hasil_monitoring'))
            <div class="invalid-feedback">{{ $errors->first('hasil_monitoring') }}</div>
        @endif
    </div>
</div>
