<style>
.foto{
width:60px;
height:60px;
}
</style>
<link rel="stylesheet" type="text/css" href="assets/theme/css/pdf.css" />
{!! cetak_header('83%;text-align:center;') !!}
<h5>List Mahasiswa Ambil KRS TA/Skripsi/Tesis</h5>

<table align="center" cellspacing='0' cellpadding='0' style="width: 100%;">
<thead>
    <tr>
        <th style="text-align:center;width:4%">No.</th>
        <th style="text-align:center;width:8%">Tahun Akademik</th>
        <th style="text-align:center;width:7%">NPM</th>
        <th style="text-align:center;width:12%">Nama</th>
        <th style="text-align:center;width:10%">Prodi</th>
        <th style="text-align:center;width:8%">Konsentrasi</th>
        <th style="text-align:center;width:12%">Mata Kuliah</th>
        <th style="text-align:center;width:5%">Jumlah<br>SKS</th>
        <th style="text-align:center;width:5%">IPK<br>Terakhir</th>
        <th style="text-align:center;width:7%">Approval</th>
        <th style="text-align:center;width:10%">Pembimbing<br>Akademik</th>
        <th style="text-align:center;width:10%">Dosen<br> Konsultasi</th>
    </tr>
</thead>
<tbody>
    @php $no = $offset ?? 0; @endphp
    @if(count($query) > 0)
        @foreach ($query as $row)
            @php
                $ipk = view_ipk($row->MhswID);
                $dosenKonsulTA = DB::table('dosen_konsul_ta')->where('rencanastudiID', $row->rencanastudiID)->first();
                $namaDosenKonsul = '-';
                if (!empty($dosenKonsulTA?->DosenID)) {
                    $dosen = DB::table('dosen')->select('ID','NIP','NIDN','Nama','Gelar','Title')->where('ID', $dosenKonsulTA->DosenID)->first();
                    if ($dosen) {
                        $namaDosenKonsul = trim(($dosen->Title ? $dosen->Title . ' ' : '') . $dosen->Nama . ($dosen->Gelar ? ' ' . $dosen->Gelar : ''));
                    }
                }
            @endphp
            <tr class="list_mahasiswa_skripsi_{{ $row->ID }}">
                <td>{{ ++$no }}</td>
                <td style="width:8%">{{ $row->NamaTahun }}</td>
                <td>{{ $row->NPM }}</td>
                <td style="width:12%">{{ $row->Nama }}</td>
                <td style="width:10%">{{ $row->NamaProdi }}</td>
                <td style="width:8%">{{ $row->KonsentrasiID ? get_field($row->KonsentrasiID,'konsentrasi') : '-' }}</td>
                <td style="width:12%">{{ $row->NamaMK }}</td>
                <td style="width:5%;text-align: center;">{{ $ipk->JmlSKS }} SKS</td>
                <td style="width:5%;text-align: center;">{{ $ipk->IPK }}</td>
                <td style="width:7%">
                    @if($row->Approval == 1)
                        <label class="label">Belum Disetujui</label>
                    @elseif($row->Approval == 2)
                        <label class="label">Sudah Disetujui</label>
                    @elseif($row->Approval == 3)
                        <label class="label">Tidak Disetujui</label>
                    @endif
                </td>
                <td style="width:10%">{{ $row->Pembimbing }}</td>
                <td style="text-align: center;width:10%">{{ $namaDosenKonsul }}</td>
            </tr>
        @endforeach
    @else
        <tr>
            <td colspan="9" style="text-align: center;"><h3>======== Data Kosong ==========</h3></td>
        </tr>
    @endif
</tbody>
</table>
