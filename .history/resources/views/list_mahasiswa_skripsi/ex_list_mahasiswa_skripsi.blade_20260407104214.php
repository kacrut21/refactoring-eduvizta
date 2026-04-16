<h5><center>List Mahasiswa Ambil KRS TA/Skripsi/Tesis<br /></center></h5>

<table border="1" cellspacing='0' cellpadding='0' style="width: 100%;">
<thead>
    <tr>
       <th class="center" width="2%">No.</th>
        <th class="center" width="10%">Tahun Akademik</th>
        <th class="center" width="10%">NPM</th>
        <th class="center" width="15%">Nama</th>
        <th class="center" width="10%">Prodi</th>
        <th class="center" width="10%">Konsentrasi</th>
        <th class="center" width="15%">Mata Kuliah</th>
        <th class="center" width="15%">Jumlah SKS</th>
        <th class="center" width="15%">IPK Terakhir</th>
        <th class="center" width="15%">Keterangan<br>Nilai</th>
        <th class="center" width="10%">Keterangan</th>
        <th class="center" width="10%">Approval</th>
        <th class="center" width="10%">Pembimbing<br> Akademik</th>
        <th class="center" width="10%">Dosen <br> Konsultasi</th>
    </tr>
</thead>
<tbody>
    @php $no = $offset ?? 0; @endphp
    @if(count($query) > 0)
        @foreach ($query as $row)
            @php
                $ipk = view_ipk($row->MhswID);
                $skrip = cek_krs_skripsi_v2($row->MhswID);
                $dosenKonsulTA = DB::table('dosen_konsul_ta')->where('rencanastudiID', $row->rencanastudiID)->first();
                $namaDosenKonsul = '-';
                if (!empty($dosenKonsulTA?->DosenID)) {
                    $dosen = DB::table('dosen')->select('ID','NIP','NIDN','Nama','Gelar','Title')->where('ID', $dosenKonsulTA->DosenID)->first();
                    if ($dosen) {
                        $namaDosenKonsul = trim(($dosen->Title ? $dosen->Title . ' ' : '') . $dosen->Nama . ($dosen->Gelar ? ' ' . $dosen->Gelar : ''));
                    }
                }
            @endphp
            <tr class="mahasiswa_ambil_krs_ta_{{ $row->ID }}">
                <td>{{ ++$no }}</td>
                <td>{{ $row->NamaTahun }}</td>
                <td>{{ $row->NPM }}</td>
                <td>{{ $row->Nama }}</td>
                <td>{{ $row->NamaProdi }}</td>
                <td>{{ $row->KonsentrasiID ? get_field($row->KonsentrasiID,'konsentrasi') : '-' }}</td>
                <td>{{ $row->NamaMK }}</td>
                <td align="center">{{ $ipk->JmlSKS }} SKS</td>
                <td align="center">{{ $ipk->IPK }}</td>
                <td align="center">{{ !empty($skrip['list_error']['MKD']) ? '- ' . $skrip['list_error']['MKD'] : '' }}<br>{{ !empty($skrip['list_error']['MKE']) ? '- ' . $skrip['list_error']['MKE'] : '' }}</td>
                <td style="text-align: center;">{{ !empty($row->TAID ?? null) ? ucwords($row->JenisPengajuan ?? '') : 'Belum Mengajukan' }}</td>
                <td>
                    @if($row->Approval == 1)
                        <label class="label">Belum Disetujui</label>
                    @elseif($row->Approval == 2)
                        <label class="label">Sudah Disetujui</label>
                    @elseif($row->Approval == 3)
                        <label class="label">Tidak Disetujui</label>
                    @endif
                </td>
                <td style="text-align: center;">{{ $row->Pembimbing ?: '-' }}</td>
                <td style="text-align: center;">{{ $namaDosenKonsul }}</td>
            </tr>
        @endforeach
    @else
        <tr>
            <td colspan="9" style="text-align: center;"><h3>======== Data Kosong ==========</h3></td>
        </tr>
    @endif
</tbody>
</table>
