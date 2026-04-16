@php
    $moduleSegment = request()->segment(1) ?: 'edom_dosen';
    $dosen = get_id($dosenID, 'dosen');
    $title = ($dosen->Title ?? '') != '' ? $dosen->Title . ' ' : '';
    $gelar = ($dosen->Gelar ?? '') != '' ? ' ' . $dosen->Gelar : '';
    $NamaDosen = $title . ($dosen->Nama ?? '') . $gelar;
    $sumKat = [];
@endphp

@extends('layouts.template1')
@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="card-title m-0">Detail EDOM</h5>
    </div>
    <div class="card-body">
        <div class="form-row">
            <div class="form-group col-md-12 mb-1">
                <label class="col-label-form font-size-14">NIDN/NUPN</label>
                <div class="controls font-size-16">
                    {{ $dosen->NIDN ?? '' }} | {{ $NamaDosen }}
                </div>
            </div>
            <div class="form-group col-md-12 mb-1">
                <label class="col-label-form font-size-14">Tahun Akademik</label>
                <div class="controls font-size-16">
                    {{ get_field($tahunID, 'tahun') }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="mb-2">
            <a class="btn btn-danger" href="{{ url($moduleSegment) }}"><i class="fa fa-arrow-left"></i> Kembali</a>
        </div>
        <div class="table-responsive">
            <table width="100%" class="table table-hover table-bordered">
                <thead class="bg-primary text-white">
                    <tr>
                        <th class="text-center" width="2%">No.</th>
                        <th class="text-center" width="8%">Kode</th>
                        <th class="text-center" width="15%">Nama</th>
                        @foreach ($NamaKategori as $keyNama => $Nama)
                            <th class="text-center">{{ $Nama }}</th>
                        @endforeach
                        <th style="text-align:center;width: 8%;">Total</th>
                        <th style="text-align:center;width: 8%;">Nilai EDOM</th>
                        <th style="text-align:center;width: 8%;">Kriteria</th>
                        <th style="text-align:center;width: 15%;" colspan="2">Cetak</th>
                    </tr>
                </thead>
                <tbody>
                    @if (count($data) > 0)
                        @php $no = 0; @endphp
                        @foreach ($data as $key => $row)
                            <tr>
                                <td style="text-align:center;">{{ ++$no }}.</td>
                                <td>{{ get_field($key, 'detailkurikulum', 'MKKode') }}</td>
                                <td style="text-align:left;">
                                    <a href="{{ url($moduleSegment . '/detail/' . $dosenID . '/' . $tahunID . '/' . $key) }}">
                                        {{ get_field($key, 'detailkurikulum') }}
                                    </a>
                                </td>
                                @foreach ($row as $key2 => $row2)
                                    @php $sumKat[$key2] = ($sumKat[$key2] ?? 0) + $row2; @endphp
                                    <td style="text-align:center;">{{ $row2 }}</td>
                                @endforeach
                                <td>{{ $sumEdom[$key] ?? 0 }}</td>
                                <td>
                                    @php
                                        $nilaiEdom = number_format((($sumEdom[$key] ?? 0) / ($sumTotal[$key] ?: 1)) * 100, 1);
                                        echo $nilaiEdom;
                                    @endphp
                                </td>
                                <td style="text-align:center;">{{ getKriteriaKuisioner($nilaiEdom) }}</td>
                                <td style="text-align: center;">
                                    <a href="{{ url($moduleSegment . '/pdf_perdosen2') }}?id={{ $dosenID }}&tahun={{ $tahunID }}&mk={{ $key }}" target="_blank" class="btn btn-sm btn-danger">PDF</a>
                                    <a href="{{ url($moduleSegment . '/excel_perdosen2') }}?id={{ $dosenID }}&tahun={{ $tahunID }}&mk={{ $key }}" target="_blank" class="btn btn-sm btn-success mt-2">Excel</a>
                                </td>
                            </tr>
                        @endforeach
                        <tr>
                            <th colspan='3' style="text-align:right">Jumlah</th>
                            @foreach ($NamaKategori as $keyk => $rowk)
                                <th style="text-align:right">{{ $sumKat[$keyk] ?? 0 }}</th>
                            @endforeach
                            <th style="text-align:right">{{ array_sum($sumEdom) }}</th>
                            <th colspan="3" style="background-color:#ddd"></th>
                        </tr>
                        <tr>
                            <th style="text-align: center;" colspan="{{ intval($JmlNamaKategori + 3) }}"> RATA-RATA</th>
                            <th style="text-align: center;">
                                @php
                                    $nilaiTotalEdom = number_format((array_sum($sumEdom) / (array_sum($sumTotal) ?: 1)) * 100, 1, '.', '.');
                                    echo $nilaiTotalEdom;
                                @endphp
                            </th>
                            <th colspan="2" style="text-align: center;">{{ getKriteriaKuisioner($nilaiTotalEdom) }}</th>
                        </tr>
                    @else
                        <tr>
                            <td colspan="{{ intval($JmlNamaKategori + 7) }}" class="text-center"><b>Maaf Data Tidak Ditemukan !</b></td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
