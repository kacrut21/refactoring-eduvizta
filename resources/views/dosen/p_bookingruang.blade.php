@php
    $identitas = DB::table('identitas')->where('ID', 1)->first();
@endphp
<style>
    body {
        font-family: Arial, sans-serif;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    .text-center {
        text-align: center;
    }
    .text-left {
        text-align: left;
    }
    .border-none {
        border: none;
    }
    .header-table {
        margin-bottom: 20px;
    }
    .content-table td {
        padding: 5px;
    }
    .signature-table {
        margin-top: 50px;
    }
</style>

<div class="header">
    {!! cetak_header() !!}
</div>

<table class="header-table" style="font-size:15pt; font-family:Times">
    <tr>
        <td class="text-center border-none"><b>FORM PENGISIAN UNTUK PEMAKAIAN</b></td>
    </tr>
    <tr>
        <td class="text-center border-none"><b>RUANGAN : <u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u></b></td>
    </tr>
    <tr>
        <td class="text-center border-none"><b>{{ $identitas->NamaPT ?? '' }}</b></td>
    </tr>
</table>

<table class="content-table" style="font-size:14pt; margin-top:30px;">
    <tr>
        <td style="width: 30%;" class="border-none">Program Studi</td>
        <td class="border-none">:</td>
        <td class="border-none"></td>
    </tr>
    <tr>
        <td colspan="3" class="border-none">&nbsp;</td>
    </tr>
    <tr>
        <td class="border-none">Hari / Tanggal Pemakaian</td>
        <td class="border-none">:</td>
        <td class="border-none"></td>
    </tr>
    <tr>
        <td colspan="3" class="border-none">&nbsp;</td>
    </tr>
    <tr>
        <td class="border-none">Untuk Acara</td>
        <td class="border-none">:</td>
        <td class="border-none"></td>
    </tr>
    <tr>
        <td colspan="3" class="border-none">&nbsp;</td>
    </tr>
    <tr>
        <td class="border-none">Jam Mulai</td>
        <td class="border-none">:</td>
        <td class="border-none"></td>
    </tr>
    <tr>
        <td colspan="3" class="border-none">&nbsp;</td>
    </tr>
    <tr>
        <td class="border-none">Jam Selesai</td>
        <td class="border-none">:</td>
        <td class="border-none"></td>
    </tr>
</table>

@php
    $get_karyawan = DB::table('karyawan')->where('jabatan1', 1)->first();
    $Title = $get_karyawan && $get_karyawan->Title ? $get_karyawan->Title . '.' : '';
    $kotaPT = $identitas ? get_wilayah($identitas->KotaPT)->Kota : '';
@endphp

<table class="signature-table" style="font-size:14pt;">
    <tr>
        <td style="width:50%;" class="text-center border-none">
            Mengetahui<br>
            Puket II<br><br><br><br><br><br>
            <b>(.......................................................)</b><br>
            NIR/NIDN/NUPN .
        </td>
        <td style="width:50%;" class="text-center border-none">
            {{ $kotaPT }}, {{ date('d F Y') }}<br><br>
            Yang Mengamprah<br><br><br><br><br><br>
            <b>(.......................................................)</b><br>
            NIR/NIDN/NUPN .{{ get_field($query['dosenid'] ?? '', 'dosen', 'NIDN') }}
        </td>
    </tr>
    <tr>
        <td class="text-center border-none" style="padding-top: 50px;">
            Menyetujui<br>
            Ketua YP3LPK STEMBI<br><br><br><br><br><br>
            <b>(.......................................................)</b><br>
            NIR/NIDN/NUPN .
        </td>
        <td class="text-center border-none" style="padding-top: 50px;">
            <br>
            Pertimbangan I<br>
            Ketua STEMBI<br><br><br><br><br><br>
            <b><u>( {{ $Title ?? '' }}{{ $get_karyawan->Nama ?? '' }} , {{ $get_karyawan->Gelar ?? '' }} )</u></b><br>
            NIR/NIDN/NUPN . {{ $get_karyawan->NIP ?? '' }}
        </td>
    </tr>
</table>
