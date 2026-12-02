<div class="lap-table-card">
    <div class="lap-table-heading">
        <div>
            <h2>Data Laporan</h2><span>{{ $rows->count() }} data ditemukan</span>
        </div>
    </div>
    <div class="lap-table-container">
        <table id="laporanTable" class="lap-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Jenis</th>
                    <th>Tanggal</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Jenis Pelanggaran</th>
                    <th>Poin</th>
                    <th>Status</th>
                    <th>Guru BK</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><span
                                class="lap-type {{ $row['jenis'] === 'Konseling' ? 'is-counseling' : 'is-violation' }}">{{ $row['jenis'] }}</span>
                        </td>
                        <td><span class="lap-date">{{ $row['tanggal'] }}</span></td>
                        <td><strong class="lap-student">{{ $row['siswa'] }}</strong></td>
                        <td><span class="lap-class"><i class="fa fa-school"></i> {{ $row['kelas'] }}</span></td>
                        <td><strong class="lap-category">{{ $row['kategori'] }}</strong><span
                                class="lap-description">{{ $row['keterangan'] }}</span></td>
                        <td><span class="lap-point"><i class="fa fa-chart-line"></i> {{ $row['poin'] }} Poin</span></td>
                        <td><span
                                class="lap-status {{ $row['status_value'] === 'selesai' || $row['status_value'] === 'sudah_dikirim' ? 'is-finished' : 'is-process' }}"><i class="fa fa-circle"></i> {{ $row['status'] }}</span>
                        </td>
                        <td>{{ $row['guru'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
