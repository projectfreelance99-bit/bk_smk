<div class="sw-table-wrap sw-table-wrap-konseling">
    <table id="swTable" class="sw-table sw-table-konseling">
        <thead>
            <tr>
                <th style="width:60px;">No</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Jenis Pelanggaran</th>
                <th>Point</th>
                <th>Total Skor</th>
                <th>No. WhatsApp</th>
                <th>Status</th>
                <th style="width:280px; text-align:right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($konseling as $item)
                @php
                    $kelasLabel =
                        $item->siswa && $item->siswa->kelas
                            ? trim(
                                ($item->siswa->kelas->tingkat ?? '') .
                                    ' ' .
                                    ($item->siswa->kelas->nama_kelas ?? '') .
                                    ' ' .
                                    ($item->siswa->kelas->jurusan ?? ''),
                            )
                            : '';
                    $statusValue = strtolower($item->status_kasus ?? '');
                    $statusLabel = match ($statusValue) {
                        'proses' => 'Proses',
                        'selesai' => 'Selesai',
                        default => '-',
                    };
                    $statusClass = match ($statusValue) {
                        'proses' => 'sw-badge-proses',
                        'selesai' => 'sw-badge-selesai',
                        default => 'sw-badge-null',
                    };
                @endphp

                <tr>
                    <td><span class="sw-row-no">{{ ($dataTableStart ?? 0) + $loop->iteration }}.</span></td>
                    <td>
                        <div class="sw-name">{{ $item->siswa->nama_siswa ?? '-' }}</div>
                    </td>
                    <td>
                        @if ($kelasLabel)
                            <span class="sw-badge-soft"><i class="fa fa-school"></i> {{ $kelasLabel }}</span>
                        @else
                            <span class="sw-muted">—</span>
                        @endif
                    </td>
                    <td>
                        <div class="sw-name">{{ $item->kategori->nama_pelanggaran ?? '-' }}</div>
                    </td>
                    <td><span class="sw-badge-soft">{{ $item->kategori->poin ?? 0 }} Point</span></td>
                    <td>
                        <span class="sw-total-score" title="Total poin dari seluruh riwayat konseling siswa">
                            <i class="fa fa-chart-line"></i>
                            {{ number_format($item->siswa->total_skor ?? 0) }} Poin
                        </span>
                    </td>
                    <td>
                        @if ($item->siswa->no_ortu ?? false)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $item->siswa->no_ortu) }}"
                                target="_blank" rel="noopener noreferrer" class="sw-link-wa">
                                <i class="fab fa-whatsapp"></i> {{ $item->siswa->no_ortu }}
                            </a>
                        @else
                            <span class="sw-muted">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="sw-badge-status {{ $statusClass }}">
                            <i class="fa fa-circle"></i> {{ $statusLabel }}
                        </span>
                    </td>
                    <td>
                        <div class="sw-action-wrap">
                            <button type="button" class="sw-btn-detail btnDetailKonseling" title="Detail"
                                data-bs-toggle="modal" data-bs-target="#modalDetailKonseling"
                                data-nama="{{ $item->siswa->nama_siswa ?? '-' }}"
                                data-kelas="{{ $kelasLabel ?: '-' }}"
                                data-pelanggaran="{{ $item->kategori->nama_pelanggaran ?? '-' }}"
                                data-poin="{{ $item->kategori->poin ?? 0 }}"
                                data-wa="{{ $item->siswa->no_ortu ?? '-' }}" data-tanggal="{{ $item->tanggal }}"
                                data-status="{{ $statusLabel }}"
                                data-guru="{{ $item->guruBk->nama ?? ($item->guruBk->username ?? '-') }}"
                                data-hasil="{{ $item->hasil_konseling ?: 'Belum ada hasil konseling.' }}">
                                <i class="fa fa-eye"></i>
                            </button>
                            <button type="button" class="sw-btn-ubah btnEditKonseling" title="Ubah"
                                data-bs-toggle="modal" data-bs-target="#modalEditKonseling"
                                data-id="{{ $item->id_konseling }}" data-siswa="{{ $item->id_siswa }}"
                                data-kategori="{{ $item->id_kategori }}" data-tanggal="{{ $item->tanggal }}"
                                data-status="{{ $item->status_kasus }}" data-hasil="{{ $item->hasil_konseling }}">
                                <i class="fa fa-edit"></i>
                            </button>

                            @if ($item->siswa->no_ortu ?? false)
                                <button type="button" class="sw-btn-wa btnSendWhatsapp" title="Kirim WhatsApp"
                                    data-bs-toggle="modal" data-bs-target="#modalKirimWhatsapp"
                                    data-id="{{ $item->id_konseling }}"
                                    data-siswa="{{ $item->siswa->nama_siswa ?? '-' }}"
                                    data-nomor="{{ $item->siswa->no_ortu }}">
                                    <i class="fab fa-whatsapp"></i>
                                </button>
                            @endif

                            <form action="{{ route('guru_bk.konseling.delete', $item->id_konseling) }}" method="POST"
                                class="sw-delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="sw-btn-delete" title="Hapus">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>

                            <a href="{{ route('guru_bk.tindak_lanjut.index', ['open' => 'create', 'id_konseling' => $item->id_konseling]) }}"
                                class="sw-btn-detail" title="Tindak Lanjut"><i class="fa fa-tasks"></i></a>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
