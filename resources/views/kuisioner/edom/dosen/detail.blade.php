@php
    $moduleSegment = request()->segment(1) ?: 'edom_dosen';
    $dosen = get_id($dosenID, 'dosen');
    $title = ($dosen->Title ?? '') != '' ? $dosen->Title . ' ' : '';
    $gelar = ($dosen->Gelar ?? '') != '' ? ' ' . $dosen->Gelar : '';
    $NamaDosen = $title . ($dosen->Nama ?? '') . $gelar;
    $mk = get_id($DetKurID, 'detailkurikulum');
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
                <label class="col-label-form font-size-14">Dosen</label>
                <div class="controls font-size-16">
                    {{ $dosen->NIDN ?? '' }} | {{ $NamaDosen }}
                </div>
            </div>
            <div class="form-group col-md-12 mb-1">
                <label class="col-label-form font-size-14">Mata Kuliah</label>
                <div class="controls font-size-16">
                    {{ ($mk->MKKode ?? '') . " - " . ($mk->Nama ?? '') }}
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
            <a class="btn btn-danger" href="{{ url($moduleSegment . '/mk/' . $dosenID . '/' . $tahunID) }}"><i class="fa fa-arrow-left"></i> Kembali</a>
            <a href="{{ url($moduleSegment . '/excel_perdosen_permk') }}?id={{ $dosenID }}&tahun={{ $tahunID }}&mk={{ $DetKurID }}" target="_blank" class="btn btn-sm btn-success">Cetak Excel</a>
        </div>
        <div class="table-responsive">
            <table width="100%" class="table table-hover table-bordered">
                <thead class="bg-primary text-white">
                    <tr>
                        <th class="text-center" width="2%">No.</th>
                        <th class="text-center" width="8%">NPM</th>
                        <th class="text-center" width="15%">Nama</th>
                        @foreach ($NamaKategori as $keyNama => $Nama)
                            <th class="text-center">{{ $Nama }}</th>
                        @endforeach
                        <th style="text-align:center;width: 8%;">Total</th>
                        <th style="text-align:center;width: 8%;">Nilai EDOM</th>
                        <th style="text-align:center;width: 8%;">Kriteria</th>
                    </tr>
                </thead>
                <tbody>
                    @if (count($data) > 0)
                        @php $no = 0; $i = 0; @endphp
                        @foreach ($data as $key => $row)
                            <tr>
                                <td style="text-align:center;">{{ ++$no }}.</td>
                                <td style="text-align:center;">{{ get_field($key, 'mahasiswa', 'NPM') }}</td>
                                <td>{{ get_field($key, 'mahasiswa') }}</td>
                                @foreach ($row as $key2 => $row2)
                                    @php $sumKat[$key2] = ($sumKat[$key2] ?? 0) + $row2; @endphp
                                    <td style="text-align:center;">{{ $row2 }}</td>
                                @endforeach
                                <td>{{ $sumEdom[$key] ?? 0 }}</td>
                                <td>
                                    @php
                                        $nilaiEdom = number_format((($sumEdom[$key] ?? 0) / ($sumTotal[$key] ?: 1)) * 100, 1, '.', '.');
                                        echo $nilaiEdom;
                                        $i += $nilaiEdom;
                                    @endphp
                                </td>
                                <td style="text-align:center;">{{ getKriteriaKuisioner($nilaiEdom) }}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <th colspan='3' style="text-align:right">Jumlah</th>
                            @foreach ($NamaKategori as $keyk => $rowk)
                                <th style="text-align:right">{{ $sumKat[$keyk] ?? 0 }}</th>
                            @endforeach
                            <th style="text-align:right">{{ array_sum($sumEdom) }}</th>
                            <th colspan="2" style="background-color:#ddd"></th>
                        </tr>
                        <tr>
                            <th style="text-align: center;" colspan="{{ intval($JmlNamaKategori + 4) }}"> RATA-RATA</th>
                            <th style="text-align: center;">
                                @php
                                    $nilaiTotalEdom = number_format(($i / ($no ?: 1)), 1, '.', '.');
                                    echo $nilaiTotalEdom;
                                @endphp
                            </th>
                            <th style="text-align: center;">{{ getKriteriaKuisioner($nilaiTotalEdom) }}</th>
                        </tr>
                    @else
                        <tr>
                            <td colspan="{{ intval($JmlNamaKategori + 6) }}" class="text-center"><b>Maaf Data Tidak Ditemukan !</b></td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
