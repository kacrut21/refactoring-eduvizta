<h3>Daftar Mahasiswa Bimbingan Dosen KBK</h3>	
<div class="table-responsive">
	<table class="table table-bordered" id="dataTable1">
		<thead class="bg-primary text-white">
			<tr>
                <th width="1%" class="text-center">No.</th>
                <th width="10%" class="text-center">NIM</th>
                <th width="27%" class="text-center">Nama</th>
                <th width="10%" class="text-center">Prodi</th>
                <th width="10%" class="text-center">Tahun Masuk</th>
			</tr>
		</thead>
	<tbody>
	@php 
        $no = 0; 
        $prodi = array();
        $jenjang = array();
    @endphp
	@foreach($query as $row) 
        @php
            if(!isset($prodi[$row->ProdiID ?? ''])){
                $prodi[$row->ProdiID ?? ''] = get_field($row->ProdiID ?? '', 'programstudi');
            }
            if(!isset($jenjang[$row->JenjangID ?? ''])){
                $jenjang[$row->JenjangID ?? ''] = get_field($row->JenjangID ?? '', 'jenjang');
            }  
        @endphp
		<tr>
			<td class="text-center">{{ ++$no }}</td>
			<td class="text-center">{{ $row->NPM ?? '' }}</td>
			<td>{{ $row->Nama ?? '' }}</td>
			<td>{{ $jenjang[$row->JenjangID ?? ''] ?? '' }} {{ $prodi[$row->ProdiID ?? ''] ?? '' }}</td>
			<td>{{ $row->TahunMasuk ?? '' }}</td>
		</tr>
    @endforeach
    
    @if(count($query) == 0)
		<tr>
			<td colspan="5" class="text-center">Maaf anda tidak memiliki mahasiswa yang di bimbing</td>
		</tr>
    @endif
	</tbody>
	</table>
</div>
