<p>{!! $total_row !!}</p>
<form id="f_set_rpr">
    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="bg-primary text-white">
                <tr>
                    <th rowspan="1" class="text-center" width="2%">No.</th>
                    <th rowspan="1" style="width: 2%;" class="text-center">NIM</th>
                    <th rowspan="1" style="width: 5%;" class="text-center">Nama</th>
                    <th rowspan="1" style="width: 5%;" class="text-center">Program Kuliah</th>
                    <th rowspan="1" style="width: 5%;" class="text-center">Program Studi</th>
                    <th rowspan="1" style="width: 3%;" class="text-center">File Proposal</th>
                    <th rowspan="1" style="width: 3%;" class="text-center">Approve Perpustakaan</th>
                    <th rowspan="1" style="width: 3%;" class="text-center">Approve Pembimbing</th>
                    <th rowspan="1" style="width: 3%;" class="text-center">Nilai Akhir</th>
                    <th rowspan="1" style="width: 3%;" class="text-center">Nilai Huruf</th>
                    <th rowspan="1" style="width: 3%;" class="text-center">Status Validasi</th>
                    <th rowspan="1" style="width: 3%;" class="text-center">Keterangan</th>
                </tr>
            </thead>
            <tbody>
            @php $nomor = $offset; @endphp

            @if (count($query) > 0)
                @foreach ($query as $value)
                    <tr>
                        <td class="text-center">{{ ++$nomor }}.</td>
                        <td class="text-center"><b>{{ $value->npm }}</b></td>
                        <td>{{ $value->namaMahasiswa }}</td>
                        <td class="text-center">{{ $value->namaProgram }}</td>
                        <td class="text-center">{{ $value->namaProdi }}</td>
                        <td class="text-center">
                            Cover : <a target="_blank" href="{{ CLIENT_HOST }}/mahasiswa/{{ $value->npm }}/document/proposal/{{ $value->FileCover }}">{{ $value->FileCover }}</a>
                            <br><br>
                            BAB I : <a target="_blank" href="{{ CLIENT_HOST }}/mahasiswa/{{ $value->npm }}/document/proposal/{{ $value->FileBAB1 }}">{{ $value->FileBAB1 }}</a>
                            <br><br>
                            BAB II : <a target="_blank" href="{{ CLIENT_HOST }}/mahasiswa/{{ $value->npm }}/document/proposal/{{ $value->FileBAB2 }}">{{ $value->FileBAB2 }}</a>
                            <br><br>
                            BAB III : <a target="_blank" href="{{ CLIENT_HOST }}/mahasiswa/{{ $value->npm }}/document/proposal/{{ $value->FileBAB3 }}">{{ $value->FileBAB3 }}</a>
                        </td>

                        <td>
                            @if($value->ApprovalPerpus == 1)
                                <span class="badge badge-success">Sudah Disetujui</span>
                            @elseif($value->ApprovalPerpus == 2)
                                <span class="badge badge-danger">Tidak Disetujui</span>
                            @else
                                <span class="badge badge-secondary">Belum Disetujui</span>
                            @endif
                        </td>
                        <td>
                            @if($value->ApprovalPembimbing == 1)
                                <span class="badge badge-success">Sudah Disetujui</span>
                            @elseif($value->ApprovalPembimbing == 2)
                                <span class="badge badge-danger">Tidak Disetujui</span>
                            @else
                                <span class="badge badge-secondary">Belum Disetujui</span>
                            @endif
                        </td>

                        <td>{{ $value->NilaiAkhir }}</td>
                        <td>
                            @if($value->NilaiHuruf)
                                {{ $value->NilaiHuruf }}
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if($value->NilaiAkhir == null)
                                -
                            @elseif($value->ValidasiNilai == 1)
                                <label class="badge badge-success" style="font-size:11px">Sudah Di Validasi</label>
                            @else
                                <label class="badge badge-danger" style="font-size:11px">Belum Di Validasi</label>
                            @endif
                        </td>
                        <td>
                            @if($value->NilaiAkhir == null)
                                -
                            @elseif($value->StatusLulus == 1)
                                <label class="badge badge-success" style="font-size:11px">Lulus</label>
                            @else
                                <label class="badge badge-danger" style="font-size:11px">Tidak Lulus</label>
                            @endif
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="12" class="text-center">Tidak ada data Sesuai Filter diatas</td>
                </tr>
            @endif
            </tbody>
        </table>
    </div>
</form>

<div class="row">
    <div class="col-md-12">
        {!! $link !!}
    </div>
</div>
