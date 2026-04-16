<div class="text-right">
	<b>Keterangan Warna</b>
	<br>
	<span class="label label-success" style="background:rgb(233, 255, 228);border:1px solid #000;border-radius:3px;">&nbsp;&nbsp;&nbsp;</span> Sudah ada transaksi [Jadwal / Pembimbing Akademik] (Tidak Bisa Dihapus)<br>
	<span class="label" style="background:#fff;border:1px solid #000;border-radius:3px;">&nbsp;&nbsp;&nbsp;</span> Belum ada transaksi (Bisa Dihapus)
</div>
<p>{!! $total_row ?? '' !!}</p>
<form id="f_hapus_dosen" action="{{ url('dosen/hapus') }}">
	@csrf
	<div class="row-fluid">
		<!-- Categories Table -->
		<div class="table-responsive">
			<table class="table table-hover table-bordered table-responsive block tablesorter">
				<thead class="bg-primary text-white">
					<tr>
						@if($Delete == 'YA')
							{{-- checkbox hapus — disabled per CI3 original (komentar) --}}
						@endif
						<th class="text-center" width="1%">No.</th>
						<th width="47%">Nama</th>
						<th width="12%">NIP</th>
						<th width="12%">NIDN/NUPN</th>
						<th width="12%">NUPTK</th>
						<th width="16%">Prodi</th>
						<th width="13%">Jabatan</th>
						<th width="5%">Status Aktif</th>
						<th width="5%" class="text-center"> Cetak KTD</th>
					</tr>
				</thead>
				<tbody>
					@php $no = $offset ?? 0; $i = 0; @endphp
					@foreach($query as $row)
						@php
							if (isset($row->JadwalID)) {
								$bg       = "rgb(233, 255, 228) none repeat scroll 0% 0%";
								$disabled = 'disabled';
							} elseif (isset($row->PembimbingID)) {
								$bg       = "rgb(233, 255, 228) none repeat scroll 0% 0%";
								$disabled = 'disabled';
							} else {
								$bg       = "";
								$disabled = '';
							}
						@endphp
						<tr class="dosen_{{ $row->ID ?? '' }}" style="background:{{ $bg ?? '' }};">
							@if($Delete == 'YA')
								@if(empty($disabled))
									{{-- checkbox hapus — disabled per CI3 original (komentar) --}}
									@php $i++; @endphp
								@else
									{{-- td kosong disabled --}}
								@endif
							@endif
							<td class="text-center">{{ ++$no }}.</td>
							<td>
								<div class="media thumbnail">
									{!! get_photo($row->ID ?? '', $row->Foto ?? '', $row->Kelamin ?? '', 'dosen') !!}
									<div class="media-body">
										{{ ($row->Title ?? '') . ' ' . ($row->Nama ?? '') . ', ' . ($row->Gelar ?? '') }}
									</div>
								</div>
							</td>
							<td>{{ $row->NIP ?? '' }}</td>
							<td>{{ $row->NIDN ?? '' }}</td>
							<td>{{ $row->NUPTK ?? '' }}</td>
							<td>{{ get_field($row->ProdiID ?? '', 'programstudi') }}</td>
							{{-- Status Pegawai — disabled per CI3 original (komentar)
							<td>
								@if($row->StatusPegawai == 'Tetap')
									<span class="label label-info">{{ $row->StatusPegawai ?? '' }}</span>
								@else
									<span class="label label-warning">{{ $row->StatusPegawai ?? '' }}</span>
								@endif
							</td>
							--}}
							<td>{{ get_field($row->JabatanID ?? '', 'jabatan') }}</td>
							<td class="text-center">{{ $ref_status_aktif_pegawai[$row->StatusAktif ?? ''] ?? '' }}</td>
							<td>
								<button class='btn btn-danger' type='button' onclick='window.open("{{ url('dosen/kardos/' . ($row->ID ?? '')) }}");'>
									Cetak								
								</button>
							</td>
						</tr>
					@endforeach
				</tbody>
			</table>

			<div id="hapus" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="hapus" aria-hidden="true">
				<div class="modal-dialog">
					<div class="modal-content">
						<div class="modal-header">
							<h4 class="modal-title" id="hapus">Konfirmasi Hapus</h4>
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
						</div>
						<div class="modal-body">
							<p>Apakah anda yakin akan menghapus data ini?</p>
							<p class="data_name"></p>
						</div>
						<div class="modal-footer">
							<button type="submit" class="btn btn-danger waves-effect">Hapus</button>
							<button type="button" class="btn btn-primary waves-effect waves-light" data-dismiss="modal">Tutup</button>
						</div>
					</div>
				</div>
			</div>

		</div>
		<div class="row">
			<div class="col-md-12">
				{!! $link ?? '' !!}
			</div>
		</div>

		<!-------------------------------------------------------------------- Javascript Area -------------------------------------------------------------------->

		<script>
			tablesorter();
			$("#f_hapus_dosen").submit(function() {
				$.ajax({
					type: "POST",
					url: $("#f_hapus_dosen").attr('action'),
					data: $("#f_hapus_dosen").serialize(),
					success: function(data) {
						$("#isi_load").html(data);
						$("#hapus").modal("hide");
						$(".alert-success").show();
						$(".alert-success-content").html("Hapus data sudah berhasil dilakukan");
						window.setTimeout(function() {
							$(".alert-success").fadeOut("slow");
						}, 6000);
					},

					error: function(data) {
						$(".alert-error").show();
						$(".alert-error-content").html("Hapus data sudah berhasil dilakukan");
						window.setTimeout(function() {
							$(".alert-error").fadeOut("slow");
						}, 6000);
					}
				});
				return false;
			});


			function show_btnDelete() {
				i = 0;
				hasil = false;
				while (document.getElementsByName('checkID[]').length > i) {
					var checkname = document.getElementById('checkID' + i).checked;

					if (checkname == true) {
						hasil = true;
					}
					i++;
				}
				if (hasil == true) {
					$('#btnDelete').removeAttr('disabled');
					$('#btnDelete').removeAttr('href');
					$('#btnDelete').removeAttr('title');
					$('#btnDelete').attr('href', '#hapus');
				} else {
					$('#btnDelete').attr('disabled', 'disabled');
					$('#btnDelete').attr('href', '#');
					$('#btnDelete').attr('title', 'Pilih dahulu data yang akan di hapus');
				}
			}
			show_btnDelete();

			$("input:checkbox[name='checkID[]']").click(function() {
				if (this.checked == true) {
					$(this).parents('tr').addClass('table-danger');
				} else {
					$(this).parents('tr').removeClass('table-danger');
				}
			});
			$('#btnDelete').click(function() {
				$.ajax({
					url: "{{ url('dosen/filter') }}?table=dosen&field=Nama",
					type: "POST",
					data: $("input:checkbox[name='checkID[]']:checked").serialize(),
					success: function(data) {
						$('.data_name').html(data);
					}
				});
			});
		</script>

		<script src="{{ asset('assets/theme/scripts/responsive-table.js') }}"></script>
		<!------------------------------------------------------------------ End Javascript Area ------------------------------------------------------------------>
