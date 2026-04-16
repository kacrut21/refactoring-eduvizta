@php
    $identitas = DB::table('identitas')->first();
    $no = 0;
    
    $jumlahMhswSudahIsi = DB::table('r_kuisioner_mahasiswa')
        ->join('mahasiswa', 'mahasiswa.ID', '=', 'r_kuisioner_mahasiswa.MhswID')
        ->join('m_kuisioner', 'm_kuisioner.ID', '=', 'r_kuisioner_mahasiswa.Kuisioner_id')
        ->join('kategori_kuisioner', 'kategori_kuisioner.ID', '=', 'm_kuisioner.KategoriKuisionerID')
        ->where('mahasiswa.StatusMhswID', 3)
        ->where('mahasiswa.jenis_mhsw', 'mhsw')
        ->where('kategori_kuisioner.Tipe', 'institusi')
        ->distinct('r_kuisioner_mahasiswa.MhswID')
        ->count('r_kuisioner_mahasiswa.MhswID');

    $jumlahMhswAktif = DB::table('mahasiswa')
        ->where('StatusMhswID', 3)
        ->where('jenis_mhsw', 'mhsw')
        ->count();
@endphp
<link rel="stylesheet" type="text/css" href="{{ asset('assets/theme/css/pdf.css') }}" />
<page backtop="10mm" backright="5mm" backleft="5mm">
    <h4 align="center">
        EVALUASI INSTITUSI OLEH MAHASISWA {{ $identitas->SingkatanPT ?? '' }} <br>
        TAHUN AKADEMIK {{ get_field($TahunSemester, 'tahun') }}
        @if ($ProdiID)
            <br> PROGRAM STUDI {{ strtoupper(get_field($ProdiID, 'programstudi')) }}
        @endif
        @if ($TahunMasuk)
            <br> TAHUN MASUK {{ $TahunMasuk }} <br>
        @endif
    </h4>
    <br>
    <table class="table table-bordered">
        <thead class="bg-primary text-white">
            <tr>
                <th style="text-align:center;width:5px">No.</th>
                <th style="text-align:center;width:400px">Butir - Butir Yang Dinilai</th>
                <th style="text-align:center;width:100px">Nilai</th>
                <th style="text-align:center;width:120px">Kriteria</th>
            </tr>
        </thead>
        <tbody>
            @if (count($query) > 0)
                @foreach ($query as $index => $row)
                    @if ($index)
                        <tr style="background: #F0F0F0;">
                            <td colspan="4" style="padding: 15px 10px 15px 10px;"><b style="font-size: 10pt;">{{ get_field($index, 'kategori_kuisioner') }}</b></td>
                        </tr>
                    @endif
                    @foreach ($row as $data_evaluasi)
                        <tr class="kuisioner_{{ $data_evaluasi->ID }}">
                            <td style="text-align:center;width:5px">{{ ++$no }}.</td>
                            <td style="width:400px">{!! $data_evaluasi->Pernyataan !!}</td>
                            <td style="text-align:center;width:100px">{{ number_format($nilaiEdom[$data_evaluasi->ID] ?? 0, 1) }}</td>
                            <td style="text-align:center;width:120px">{{ getKriteriaKuisioner(number_format($nilaiEdom[$data_evaluasi->ID] ?? 0, 1)) }}</td>
                        </tr>
                    @endforeach
                @endforeach
            @else
                <tr>
                    <td colspan="4" class="text-center"><b>Maaf Data Tidak Ditemukan !</b></td>
                </tr>
            @endif
        </tbody>
    </table>
    <br>
    <br>
    <div style="position:absolute;margin-top:860px">
        <p>Jumlah Mahasiswa sudah mengisi : {{ $jumlahMhswSudahIsi }} dari {{ $jumlahMhswAktif }}</p>
    </div>
    <div style="margin-left: 500px;">
        <table class="table table-bordered" align="right" style="width: 100%;">
            <thead>
                <tr bgcolor="yellow" style="border: 1px solid black;">
                    <td style="">Ket.</td>
                </tr>
            </thead>
            <tbody>
                <tr><td style=""> 90 - 100 = SANGAT BAIK </td></tr>
                <tr><td style=""> 80 - 89,9 = BAIK </td></tr>
                <tr><td style=""> 70 - 79,9 = CUKUP </td></tr>
                <tr><td style=""> 60 - 69,9 = KURANG </td></tr>
                <tr><td> < 59,9 = SANGAT KURANG </td></tr>
            </tbody>
        </table>
    </div>
</page>
