<div class="sw-table-wrap">
    <table id="swTable" class="sw-table">
        <thead>
            <tr>
                <th style="width:60px">No</th>
                <th style="width:50px"></th>
                <th>Nama Lengkap</th>
                <th>Kelas</th>
                <th>Jenis Kelamin</th>
                <th>WhatsApp Orang Tua</th>
                <th style="width:260px;text-align:right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($siswa as $item)
                @php
                    $kelasLabel = $item->kelas
                        ? trim(
                            ($item->kelas->tingkat ?? '') .
                                ' ' .
                                ($item->kelas->nama_kelas ?? '') .
                                ' ' .
                                ($item->kelas->jurusan ?? ''),
                        )
                        : '';
                    $jkLabel =
                        $item->jenis_kelamin === 'L' ? 'Laki-laki' : ($item->jenis_kelamin === 'P' ? 'Perempuan' : '-');
                @endphp
                <tr>
                    <td><span class="sw-row-no">{{ ($dataTableStart ?? 0) + $loop->iteration }}.</span></td>
                    <td><span class="sw-check"><i class="fa fa-check"></i></span></td>
                    <td>
                        <div class="sw-name">{{ $item->nama_siswa ?? '-' }}</div>
                    </td>
                    <td><span class="sw-badge-soft">{{ $kelasLabel ?: '—' }}</span></td>
                    <td><span
                            class="sw-badge-jk {{ $item->jenis_kelamin === 'L' ? 'sw-badge-l' : 'sw-badge-p' }}">{{ $jkLabel }}</span>
                    </td>
                    <td>
                        @if ($item->no_ortu)
                            <a class="sw-link-wa" target="_blank" rel="noopener noreferrer"
                                href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $item->no_ortu) }}"><i
                                    class="fab fa-whatsapp"></i> {{ $item->no_ortu }}</a>
                        @else<span class="sw-muted">—</span>
                        @endif
                    </td>
                    <td>
                        <div class="sw-action-wrap">
                            <button type="button" class="sw-btn-detail btnDetailSiswa" data-bs-toggle="modal"
                                data-bs-target="#modalDetailSiswa" data-nama="{{ $item->nama_siswa }}"
                                data-kelas="{{ $kelasLabel ?: '-' }}" data-jk="{{ $jkLabel }}"
                                data-no="{{ $item->no_ortu ?: '-' }}"><i class="fa fa-eye"></i> Detail</button>
                            <button type="button" class="sw-btn-ubah btnEditSiswa" data-bs-toggle="modal"
                                data-bs-target="#modalEditSiswa" data-id="{{ $item->id_siswa }}"
                                data-nama="{{ $item->nama_siswa }}" data-kelas="{{ $item->id_kelas }}"
                                data-jk="{{ $item->jenis_kelamin }}" data-no="{{ $item->no_ortu }}"><i
                                    class="fa fa-edit"></i> Ubah</button>
                            <form action="{{ route('guru_bk.siswa.delete', $item->id_siswa) }}" method="POST"
                                class="sw-delete-form">
                                @csrf @method('DELETE')
                                <button type="submit" class="sw-btn-delete"><i class="fa fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
