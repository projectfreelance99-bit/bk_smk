<form action="{{ route('wali_kelas.laporan') }}" method="GET" class="lap-filter-card">
    <div class="lap-filter-title"><i class="fa fa-filter"></i><span>Filter Laporan</span></div>
    <div class="lap-filter-grid">
        <div class="lap-field">
            <label for="jenis">Jenis Data</label>
            <select name="jenis" id="jenis">
                <option value="semua" @selected(($filters['jenis'] ?? 'semua') === 'semua')>Semua Data</option>
                <option value="konseling" @selected(($filters['jenis'] ?? '') === 'konseling')>Konseling</option>
                <option value="pelanggaran" @selected(($filters['jenis'] ?? '') === 'pelanggaran')>Pelanggaran</option>
            </select>
        </div>
        <div class="lap-field">
            <label for="tanggal_mulai">Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ $filters['tanggal_mulai'] ?? '' }}">
        </div>
        <div class="lap-field">
            <label for="tanggal_selesai">Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ $filters['tanggal_selesai'] ?? '' }}">
        </div>
        <div class="lap-field">
            <label for="id_kelas">Kelas</label>
            <select name="id_kelas" id="id_kelas">
                <option value="">Semua Kelas Saya</option>
                @foreach ($kelasList as $kelas)
                    <option value="{{ $kelas->id_kelas }}" @selected((string) ($filters['id_kelas'] ?? '') === (string) $kelas->id_kelas)>
                        {{ trim(($kelas->tingkat ?? '').' '.($kelas->nama_kelas ?? '').' '.($kelas->jurusan ?? '')) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="lap-field">
            <label for="status">Status Konseling</label>
            <select name="status" id="status">
                <option value="">Semua Status</option>
                <option value="proses" @selected(($filters['status'] ?? '') === 'proses')>Proses</option>
                <option value="selesai" @selected(($filters['status'] ?? '') === 'selesai')>Selesai</option>
            </select>
        </div>
        <div class="lap-field lap-field-search">
            <label for="keyword">Pencarian</label>
            <div class="lap-search"><i class="fa fa-search"></i><input type="text" name="keyword" id="keyword" value="{{ $filters['keyword'] ?? '' }}" placeholder="Nama siswa, kelas, kategori..."></div>
        </div>
    </div>
    @if ($errors->any())
        <div class="lap-filter-error"><i class="fa fa-exclamation-circle"></i> {{ $errors->first() }}</div>
    @endif
    <div class="lap-filter-actions">
        <a href="{{ route('wali_kelas.laporan') }}" class="lap-btn lap-btn-reset"><i class="fa fa-redo"></i> Reset</a>
        <button type="submit" class="lap-btn lap-btn-filter"><i class="fa fa-search"></i> Tampilkan</button>
    </div>
</form>
