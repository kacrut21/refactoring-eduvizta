<div class="card">
	<div class="card-body">
		<h3>Detail Lowongan</h3>
		<h5><b>{{ $row->posisi ?? '' }}</b>
			{{ $row->namaperusahaan ?? '' }}</h5>
		<h4>Informasi Lowongan</h4>
		<div class="row">
			<div class="col-md-6">
				<div class="table-responsive">
					<table class="table table-bordered">
						@if(($row->gaji_nego ?? '') != '1')
							<tr>
								<th>Gaji Min.</th>
								<td>Rp. {{ $row->minimal_gaji ?? '' }}</td>
							</tr>
							<tr>
								<th>Gaji Max.</th>
								<td>Rp. {{ $row->maksimal_gaji ?? '' }}</td>
							</tr>
						@else
							<tr>
								<th>Gaji</th>
								<td>Nego</td>
							</tr>
						@endif
						<tr>
							<th>Penghitungan Gaji</th>
							<td>
							@php
								$dihitung = $row->dihitung_per ?? 0;
								if($dihitung == 1) echo "Hari";
								elseif($dihitung == 2) echo "Minggu";
								elseif($dihitung == 3) echo "Bulan";
								elseif($dihitung == 4) echo "Kontrak";
							@endphp
							</td>
						</tr>
						<tr>
							<th>Pembayaran Gaji</th>
							<td>
								@php
									$dibayar = $row->dibayar_per ?? 0;
									if($dibayar == 1) echo "Minggu";
									elseif($dibayar == 2) echo "Bulan";
									elseif($dibayar == 3) echo "Kontrak";
								@endphp
							</td>
						</tr>
						<tr>
							<th>Posisi yang tersedia</th>
							<td>
								{{ $row->jumlah_posisi ?? 0 }} Orang
							</td>
						</tr>
						<tr>
							<th>Alamat</th>
							<td>
								({{ $row->kota ?? '' }}) - {{ $row->alamat ?? '' }}
							</td>
						</tr>
						<tr>
							<th>Tipe Pekerjaan</th>
							<td>
								@php
									$tipe = $row->tipe ?? 0;
									if($tipe == 1) echo "Tetap";
									elseif($tipe == 2) echo "Kontrak";
									elseif($tipe == 3) echo "Harian";
								@endphp
							</td>
						</tr>
						<tr>
							<th>Jenis Waktu Bekerja</th>
							<td>
								@php
									$waktu = $row->jenis_waktu ?? 0;
									if($waktu == 1) echo "Penuh waktu";
									elseif($waktu == 2) echo "Paruh waktu";
								@endphp
							</td>
						</tr>
						<tr>
							<th>Shift Kerja</th>
							<td>
								{{ $row->shift_kerja ?? '' }}
							</td>
						</tr>
						<tr>
							<th>Hari Kerja</th>
							<td>
								{{ $row->hari_kerja ?? '' }}
							</td>
						</tr>
						<tr>
							<th>Tanggal Mulai Iklan</th>
							<td>
								@if(($row->tanggal_mulai ?? '') == 'segera')
									Segera
								@else
									{{ $row->tanggal_mulai ?? '' }}
								@endif
							</td>
						</tr>
						<tr>
							<th>Tanggal Selesai Iklan</th>
							<td>{{ $row->tgl_expired ?? '' }}</td>
						</tr>
						<tr>
							<th>Status</th>
							<td>
								@if(($row->status ?? '') == '1')
									<span class="label label-success">Publish</span>
								@else
									<span class="label label-danger">Unpublish</span>
								@endif
							</td>
						</tr>
					</table>
				</div>
			</div>
			<div class="col-md-6">
				<div class="detailitem">
					<h3>Deskripsi Pekerjaan</h3>
					<div class="text">
						{!! $row->deskripsi ?? '' !!}
					</div>
				</div>
				<div class="detailitem">
					<h3>Tahapan Yang Akan Dilalui</h3>
					<div class="text">
						{!! $row->tahapan ?? '' !!}
					</div>
				</div>
				<div class="detailitem">
					<h3>Persyaratan</h3>
					<div class="text">
						{!! $row->syarat ?? '' !!}
					</div>
				</div>
				<div class="detailitem">
					<h3>Fasilitas</h3>
					<div class="text">
						{!! $row->fasilitas ?? '' !!}
					</div>
				</div>
			</div>
		</div>
		<button type="button" onClick="back()" class="btn btn-bordered-danger waves-effect waves-light">{{ __('header.back') }} <icon class="icon-share-alt icon-white-t"></icon></button>
  
	</div>
</div>
