<form action="{{ route('guru_bk.laporan') }}" method="GET" class="lap-filter-card lap-filter-bar">
    <div class="lap-filter-grid">

        <div class="lap-field">
            <label for="id_kelas">Kelas</label>
            <select name="id_kelas" id="id_kelas">
                <option value="">Semua Kelas</option>
                @foreach ($kelasList as $kelas)
                    @php $kelasLabel = trim(($kelas->tingkat ?? '').' '.($kelas->nama_kelas ?? '').' '.($kelas->jurusan ?? '')); @endphp
                    <option value="{{ $kelas->id_kelas }}"
                        {{ (string) ($filters['id_kelas'] ?? '') === (string) $kelas->id_kelas ? 'selected' : '' }}>
                        {{ $kelasLabel }}</option>
                @endforeach
            </select>
        </div>

        <div class="lap-field lap-field-search">
            <label for="keyword">Pencarian</label>
            <div class="lap-search"><i class="fa fa-search"></i><input type="text" name="keyword" id="keyword"
                    value="{{ $filters['keyword'] ?? '' }}" placeholder="Nama siswa, kelas, kategori..."></div>
        </div>
    </div>
    @error('tanggal_selesai')
        <div class="lap-filter-error"><i class="fa fa-exclamation-circle"></i> {{ $message }}</div>
    @enderror
    <div class="lap-filter-actions">
        <a href="{{ route('guru_bk.laporan') }}" class="lap-btn lap-btn-reset"><i class="fa fa-redo"></i> Reset</a>
        <button type="submit" class="lap-btn lap-btn-filter"><i class="fa fa-search"></i> Tampilkan</button>
    </div>
    <div class="lap-period-filter">
        <span>Periode</span>
        <span class="lap-period"><i class="fa fa-calendar"></i> {{ $periodLabel }}</span>
    </div>
</form>
