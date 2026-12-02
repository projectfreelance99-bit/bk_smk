<div class="sw-table-wrap">
    <table id="swTable" class="sw-table">
        <thead>
            <tr>
                <th style="width:60px">No</th>
                <th style="width:50px"></th>
                <th>Siswa</th>
                <th>Tanggal</th>
                <th>Tindakan</th>
                <th>Hasil Monitoring</th>
                <th>Status</th>
                <th style="width:260px;text-align:right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tindakLanjut as $item)
                @php
                    $kelasLabel =
                        $item->konseling && $item->konseling->siswa && $item->konseling->siswa->kelas
                            ? trim(
                                ($item->konseling->siswa->kelas->tingkat ?? '') .
                                    ' ' .
                                    ($item->konseling->siswa->kelas->nama_kelas ?? '') .
                                    ' ' .
                                    ($item->konseling->siswa->kelas->jurusan ?? ''),
                            )
                            : '';
                    $statusValue = strtolower($item->status ?? '');
                    $statusLabel = $statusValue === 'selesai' ? 'Selesai' : 'Proses';
                @endphp
                <tr>
                    <td><span class="sw-row-no">{{ ($dataTableStart ?? 0) + $loop->iteration }}.</span></td>
                    <td><span class="sw-check"><i class="fa fa-check"></i></span></td>
                    <td>
                        <div class="sw-name">{{ $item->konseling->siswa->nama_siswa ?? '-' }}</div>
                        <div class="sw-subtext">{{ $kelasLabel ?: '-' }}</div>
                    </td>
                    <td>{{ $item->tanggal_monitoring ? \Carbon\Carbon::parse($item->tanggal_monitoring)->format('d/m/Y') : '-' }}
                    </td>
                    <td>
                        <div class="sw-subtext">{{ \Illuminate\Support\Str::limit($item->tindakan ?? '-', 50) }}</div>
                    </td>
                    <td>
                        <div class="sw-subtext">{{ \Illuminate\Support\Str::limit($item->hasil_monitoring ?? '-', 50) }}
                        </div>
                    </td>
                    <td><span
                            class="sw-badge-status {{ $statusValue === 'selesai' ? 'sw-badge-selesai' : 'sw-badge-proses' }}"><i
                                class="fa fa-circle"></i> {{ $statusLabel }}</span></td>
                    <td>
                        <div class="sw-action-wrap">
                            <button type="button" class="sw-btn-detail btnDetailTindakLanjut" data-bs-toggle="modal"
                                data-bs-target="#modalDetailTindakLanjut"
                                data-siswa="{{ $item->konseling->siswa->nama_siswa ?? '-' }}"
                                data-kelas="{{ $kelasLabel ?: '-' }}" data-tanggal="{{ $item->tanggal_monitoring }}"
                                data-status="{{ $statusLabel }}" data-tindakan="{{ $item->tindakan }}"
                                data-hasil="{{ $item->hasil_monitoring ?: '-' }}"><i class="fa fa-eye"></i>
                                Detail</button>
                            <button type="button" class="sw-btn-ubah btnEditTindakLanjut" data-bs-toggle="modal"
                                data-bs-target="#modalEditTindakLanjut" data-id="{{ $item->id_tindak_lanjut }}"
                                data-konseling="{{ $item->id_konseling }}"
                                data-tanggal="{{ $item->tanggal_monitoring }}" data-status="{{ $item->status }}"
                                data-tindakan="{{ $item->tindakan }}" data-hasil="{{ $item->hasil_monitoring }}"><i
                                    class="fa fa-edit"></i> Ubah</button>
                            <form action="{{ route('guru_bk.tindak_lanjut.delete', $item->id_tindak_lanjut) }}"
                                method="POST" class="sw-delete-form">@csrf @method('DELETE')<button
                                    class="sw-btn-delete" type="submit"><i class="fa fa-trash"></i></button></form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
