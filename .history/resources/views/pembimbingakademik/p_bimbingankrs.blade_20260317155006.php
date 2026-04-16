@php
    $identitas = \Illuminate\Support\Facades\DB::table('identitas')->first();
    $identitas = (object) ((array) ($identitas ?? []) + [
        'KotaPT' => '',
    ]);
    $head = $head ?? '';
    $tahun = \Illuminate\Support\Facades\DB::table('tahun')->where('ProsesBuka', '1')->first();
    $tahun = (object) ((array) ($tahun ?? []) + [
        'Nama' => '',
    ]);
    $baak = \Illuminate\Support\Facades\DB::table('karyawan')->where('Jabatan1', 10)->first();
    $baak = (object) ((array) ($baak ?? []) + [
        'Title' => '',
        'Nama' => '',
        'Gelar' => '',
    ]);

    $wilayah = $identitas->KotaPT ? get_wilayah($identitas->KotaPT) : null;
    $kotaPt = $wilayah->Kota ?? '';

    $namaDosen = '';
    foreach (($namadosen ?? []) as $rowz) {
        $namaDosen .= $rowz->Nama ?? '';
    }
@endphp
@if($head != 'no')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/theme/css/pdf.css') }}" />
@endif
<h5 class="center">STATUS BIMBINGAN KRS <br/></h5>
<table style="width: 100%;border: solid 1px #5544DD;" align="center">
    <tr>
        <td style="border:none;">Tahun Semester</td>
        <td style="border:none;"> : </td>
        <td style="border:none;">{{ $tahun->Nama }}</td>
    </tr>
    <tr>
        <td style="border:none;">Dosen pembimbing Akademik</td>
        <td style="border:none;"> : </td>
        <td style="border:none;">{{ $namaDosen }}</td>
    </tr>
</table>
<br/>
<table style="width: 100%;border: solid 1px #5544DD; border-collapse: collapse" align="center">
    <thead>
    <tr>
        <th style="width:10%; border:1px solid #000;" class="no" align="center">No.</th>
        <th style="width:20%; border:1px solid #000;" align="center">Nim</th>
        <th style="width:35%; border:1px solid #000;" align="center">Nama</th>
        <th style="width:35%; border:1px solid #000;" align="center">Status</th>
    </tr>
    </thead>
    @php $no = 0; @endphp
    @foreach(($query ?? []) as $row)
        @php
            $row = (object) ((array) $row + [
                'ID' => '',
                'MhswID' => '',
                'NPM' => '',
                'Nama' => '',
            ]);
            $tahunid = $TahunAktif ?? '';
            $app1 = \Illuminate\Support\Facades\DB::table('rencanastudi')
                ->where('TahunID', $tahunid)
                ->where('MhswID', $row->MhswID)
                ->count();
            if ($app1 > 0) {
                $app2 = \Illuminate\Support\Facades\DB::table('rencanastudi')
                    ->where('TahunID', $tahunid)
                    ->where('MhswID', $row->MhswID)
                    ->where('approval', '!=', '2')
                    ->count();
                if ($app1 == $app2) {
                    $ss = "<label class='label label-danger'>Belum disetujui.</label>";
                } else {
                    $app3 = \Illuminate\Support\Facades\DB::table('rencanastudi')
                        ->where('TahunID', $tahunid)
                        ->where('MhswID', $row->MhswID)
                        ->where(function ($query) {
                            $query->where('approval', '2')
                                ->orWhere('approval', '3');
                        })
                        ->count();
                    if ($app3 == $app1) {
                        $ss = "<label class='label label-success'>Lengkap.</label>";
                    } else {
                        $ss = "<label class='label label-warning'>Belum lengkap.</label>";
                    }
                }
            } else {
                $ss = "<label class='label label-default'>Belum isi.</label>";
            }
        @endphp
        <tr class="pembimbing_{{ $row->ID }}">
            <td class="no" style=" border:1px solid #000;">{{ ++$no }}.</td>
            <td style="width:20%; border:1px solid #000;">{{ $row->NPM }}</td>
            <td style="width:35%; border:1px solid #000;">{{ $row->Nama }}</td>
            <td style="width:10%; border:1px solid #000;" align="center">{!! $ss !!}</td>
        </tr>
    @endforeach
</table><br>
<table>
<tr>
    <td style="width:67%; border:none;">&nbsp;</td>
    <td style='border:none;'>{{ $kotaPt }}, {{ convertTGL(date('Y-m-d')) }}
<br>Ka. BAAK
<br><br><br><br><br><br>
({{ trim(($baak->Title ?? '') . ' ' . ($baak->Nama ?? '') . ' ' . ($baak->Gelar ?? '')) }})</td>
</tr>
</table>
