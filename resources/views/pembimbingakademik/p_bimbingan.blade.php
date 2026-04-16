@php
    $identitas = \Illuminate\Support\Facades\DB::table('identitas')->first();
    $identitas = (object) ((array) ($identitas ?? []) + [
        'KotaPT' => '',
    ]);
    $head = $head ?? '';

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
<table style="width: 100%;border: solid 1px #5544DD;" align="left">
    <tr>
        <td style="border:none;width:30%"></td>
        <td style="border:none;width:70%;text-align:right;font-size:18px;font-weight:bold;padding-bottom:0px">DAFTAR HADIR PERWALIAN</td>
    </tr>
    <tr>
        <td style="border:none;"></td>
        <td style="border:none;text-align:right;font-size:15px;font-weight:bold;padding-top:0px">
        Nama Dosen Wali :
        {{ $namaDosen }}
        </td>
    </tr>
</table>
<table style="width: 100%;border: solid 1px #5544DD; border-collapse: collapse" align="center">
     <thead>
         <tr>
            <th class="no" style=" border:1px solid #000;">No.</th>
            <th style="width:12%; border:1px solid #000;">NIM</th>
            <th style="width:40%; border:1px solid #000;">NAMA</th>
            <th style="width:5%; border:1px solid #000;">IPK</th>
            <th style="width:18%; border:1px solid #000;text-align:center">TANDA TANGAN</th>
            <th style="width:18%; border:1px solid #000;text-align:center">KETERANGAN</th>
        </tr>
    </thead>
    @php $no = 0; @endphp
    @foreach(($query ?? []) as $row)
        @php
            $row = (object) ((array) $row + [
                'ID' => '',
                'NPM' => '',
                'Nama' => '',
                'MhswIDN' => '',
            ]);
            $ipkObj = $row->MhswIDN ? view_ipk($row->MhswIDN) : null;
            $ipk = $ipkObj->IPK ?? '';
        @endphp
        <tr class="pembimbing_{{ $row->ID }}">
            <td class="no" style=" border:1px solid #000;height:15px">{{ ++$no }}.</td>
            <td style="width:12%; border:1px solid #000;">{{ $row->NPM }}</td>
            <td style="width:40%; border:1px solid #000;">{{ $row->Nama }}</td>
            <td style="width:5%; border:1px solid #000;">{{ $ipk }}</td>
            <td style="width:18%; border:1px solid #000;">&nbsp;</td>
            <td style="width:18%; border:1px solid #000;">&nbsp;</td>
        </tr>
    @endforeach
</table>
<br>
<table>
<tr>
    <td style="width:64%; border:none;">&nbsp;</td>
    <td style='border:none;'>{{ $kotaPt }}, ___ - __________ - 20__
<br>Dosen Wali,
<br><br><br><br><br><br>
({{ $namaDosen }})</td>
</tr>
</table>
