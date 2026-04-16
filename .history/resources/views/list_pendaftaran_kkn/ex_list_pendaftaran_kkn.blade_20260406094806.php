<style>
td{
  mso-number-format:"\@";
}
</style>
<h5><center>List Pengajuan KKN<br /></center></h5>

<table border="1" cellspacing='0' cellpadding='0' style="width: 100%;">
    <thead class="bg-gray">
        <tr>
            <th class="center" width="2%">No.</th>
            <th class="center" width="13%">Nama <br>Tempat KKN</th>
            <th class="center" width="23%">Alamat <br>Tempat KKN</th>
            <th class="center" width="25%">Diajukan Oleh</th>
            <th style="width:15%">Status Approval</th>
            <th style="width:15%">Pembimbing</th>
        </tr>
    </thead>
    <tbody>
        @php $no = 0; $jumlah = count($query); @endphp
        @if ($jumlah > 0)
            @foreach($query as $row)
                <tr class="mahasiswa_{{ $row->ID }}">
                    <td class="center">{{ ++$no }}.</td>
                    <td class="center">{{ $row->NamaTempatKKN }}</td>
                    <td>{{ trim($row->AlamatTempatKKN) }}</td>
                    <td class="left">{!! $service->getUserDisplay($row->user_id) !!}</td>
                    <td>
                        @if ($row->Approve == 1)
                            Disetujui
                        @elseif ($row->Approve == 2)
                            Tidak Disetujui
                        @else
                            Belum
                        @endif
                    </td>
                    <td style="text-align:left">{{ $service->getPembimbingDisplay($row->PembimbingKKN) }}</td>
                </tr>
                <tr>
                    <th colspan="3" style="text-align:right;">Peserta &nbsp;&nbsp;&nbsp;</th>
                    <th>NPM</th>
                    <th>Nama</th>
                    <th>No. HP</th>
                </tr>
                @foreach(array_filter(explode(',', $row->MhswIDKelompok)) as $am)
                    @php $mhsw = get_id($am, 'mahasiswa'); @endphp
                    @if ($mhsw)
                        <tr>
                            <td colspan="3"></td>
                            <td>{{ $mhsw->NPM }}</td>
                            <td>{{ $mhsw->Nama }}</td>
                            <td>{{ $mhsw->HP }}</td>
                        </tr>
                    @endif
                @endforeach
                <tr>
                    <td style="background:grey;text-align:center;" colspan="6">&nbsp;</td>
                </tr>
            @endforeach
        @endif
    </tbody>
</table>