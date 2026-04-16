@php
    $moduleSegment = request()->segment(1) ?: 'monitoring_bimbingan_skripsi';
@endphp

<p>{!! $total_row !!}</p>
<div class="row">
    <!-- Categories Table -->
    <div class="table-responsive">
        <table width="100%" class="table table-hover table-bordered">
            <thead class="bg-primary text-white">
                <tr>
                    <th class="text-center" width="2%">No.</th>
                    <th class="text-center" width="10%">Tahun Akademik</th>
                    <th class="text-center" width="10%">NPM</th>
                    <th class="text-center" width="15%">Nama</th>
                    <th class="text-center" width="10%">Program</th>
                    <th class="text-center" width="10%">Prodi</th>
                    <th class="text-center" width="10%">Judul</th>
                    <th class="text-center" width="15%">Pembimbing Skripsi</th>
                    <th class="text-center" width="15%">Jumlah Bimbingan</th>
                    <th class="text-center" width="15%">Status Bimbingan</th>
                    <th class="text-center" width="15%">Detail</th>
                </tr>
            </thead>
            <tbody>
                @php 
                    $no = $offset; 
                    $dos = []; 
                @endphp
                
                @if(count($query) > 0)
                    @foreach ($query as $key => $row)
                        <tr class="monitoring_bimbingan_skripsi_{{ $row->ID }}">
                            
                            <td>{{ ++$no }}</td>
                            <td>{{ $row->NamaTahun }}</td>
                            <td>{{ $row->NPM }}</td>
                            <td>{{ $row->Nama }}</td>
                            <td>{{ $row->NamaProgram }}</td>
                            <td>{{ $row->NamaProdi }}</td>
                            <td>{{ $row->Judul }}</td>
                            
                            <td style="width: 15%;">
                                @php
                                    $pem_skripsi = explode(',', $row->PembimbingSkripsi);
                                @endphp
                                
                                @foreach($pem_skripsi as $p)
                                    @if($p)
                                        @php
                                            if(!isset($dos[$p])) {
                                                $dos[$p] = get_id($p, 'dosen');
                                            } 
                                            $dosen = $dos[$p];
                                        @endphp
                                        @if($dosen)
                                            {{ $dosen->Title }} {{ $dosen->Nama }} {{ $dosen->Gelar }}<br>
                                        @endif
                                    @endif
                                @endforeach
                            </td>

                            <td style="width: 15%;">
                                {{ $row->JumlahBimbingan ? $row->JumlahBimbingan : 0 }} Kali
                            </td>
                            <td style="width: 15%;">
                                @if($row->StatusBimbingan_skripsi == 1)
                                    <label class="badge badge-success">Sudah Berakhir</label>
                                @else
                                    <label class="badge badge-info">Masih Berlangsung</label>
                                @endif
                            </td>
                            <td style="width: 15%;">
                                <a class="btn btn-primary" href="javascript:void(0);" onclick="load_modalLarge('Data Bimbingan Mahasiswa {{ $row->NPM }}', '{{ $moduleSegment }}/detailBimbingan_skripsi/{{ $row->SkripsiID }}')">
                                    <i class="fa fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="12" style="text-align: center;"><h5>======== Data Kosong ==========</h5></td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    <!-- End Categories Table -->
</div>

<div class="row-fluid">
    <div class="span2">
    </div>
    <div class="span10">
        {!! $link !!}
    </div>
    <div class="clearfix"></div>
    <div class="separator bottom"></div>
</div>
