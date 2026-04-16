<p>{!! $total_row !!}</p>
@php
$Qlvl = DB::table('leveluser')->where('UserID', Session::get('UserID'))->first();
@endphp
<div class="table-responsive">
	<table class="table table-hover table-bordered tablesorter">
		<thead class="bg-primary text-white">
			<tr>
				@if ($Delete == 'YA' && false)
					<th width="2%">
						<div class="checkbox checkbox-info">
							<input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.forms.namedItem('f_delete_mahasiswa')); show_btnDelete();">
							<label for="checkAll"></label>
						</div>
					</th>
				@endif
				<th class="text-center" width="2%">No.</th>
				<th class="text-center">{{ __('mahasiswa.Nama') }}</th>
				<th class="text-center">{{ __('mahasiswa.NPM') }}</th>
				<th class="text-center">{{ __('mahasiswa.TahunMasuk') }}</th>
				<th class="text-center">{{ __('mahasiswa.ProgramID') }}</th>
				<th class="text-center">{{ __('mahasiswa.ProdiID') }}</th>
				<th class="text-center">{{ __('mahasiswa.JenjangID') }}</th>
				<th class="text-center">Konsentrasi</th>
				<th class="text-center">{{ __('mahasiswa.StatusMhswID') }}</th>
				<th class="text-center">Tracer Studi</th>
			</tr>
		</thead>
		<tbody>
			@php $no = $offset; @endphp
			@foreach ($query as $row)
                @php $row = (object) $row; @endphp
				<tr class="mahasiswa_{{ $row->ID ?? '' }}">
					@if ($Delete == 'YA' && false)
						<td>
							<div class="checkbox checkbox-info">
								<input type="checkbox" name="checkID[]" id="checkID{{ $loop->index }}" onclick="show_btnDelete()" value="{{ $row->ID ?? '' }}">
								<label for="checkID{{ $loop->index }}"></label>
							</div>
						</td>
					@endif

					<td class="text-center">{{ ++$no }}.</td>

					<td>
						<div class="media thumbnail">
							{!! get_photo($row->NPM ?? '', $row->Foto ?? '', $row->Kelamin ?? '', 'mahasiswa') !!}
							<div class="media-body">
								@if ($Update == 'YA')
									<a href="{{ url('mahasiswa/view/' . ($row->ID ?? '')) }}">{{ $row->Nama ?? '' }}</a>
								@else
									{{ $row->Nama ?? '' }}
								@endif
								@if (($row->SecondGeneration ?? '') == '1')
									<br><small><label class='label label-primary' style='background-color:#000165;'>Second Generation</label></small>
								@endif
							</div>
						</div>
					</td>
					<td class="text-center">
						@if ($Update == 'YA')
							<a href="{{ url('mahasiswa/view/' . ($row->ID ?? '')) }}">{{ $row->NPM ?? '' }}</a>
						@else
							{{ $row->NPM ?? '' }}
						@endif
					</td>
					<td class="text-center"><span class="label">{{ $row->TahunMasuk ?? '' }}</span></td>
					<td>{{ get_field($row->ProgramID ?? '', 'program') }}</td>
					<td>{{ get_field($row->ProdiID ?? '', 'programstudi') }}</td>
					<td class="text-center">{{ get_field($row->JenjangID ?? '', 'jenjang') }}</td>
					<td>{{ !empty($row->KonsentrasiID ?? '') ? get_field($row->KonsentrasiID, 'konsentrasi') : 'Tidak Ada' }}</td>
					<td class="text-center">{{ get_field($row->StatusMhswID ?? '', 'statusmahasiswa') }}</td>
					<td class="text-center">
						@php
						if (!empty($row->id_tracer)) $act = "swal('Pemberitahuan!','Alumni ini sudah mengisi Tracer Study','success')";
						else $act = "swal('Pemberitahuan!','Alumni ini belum mengisi Tracer Study','info')";
						@endphp
						<button class='btn btn-info' type='button' onclick="{!! $act !!}">Lihat</button>
					</td>
				</tr>
			@endforeach
		</tbody>
	</table>
</div>
<div class="row">
	<div class="col-md-12">
		{!! $link !!}
	</div>
</div>

<script>
	function lihatdok(id) {
		var td = '';
		var no = 0;
		$.ajax({
			type: 'POST',
			url: '{{ url("mahasiswa/daftarFile") }}',
			data: {
				_token: "{{ csrf_token() }}",
				mahasiswaID: id
			},
			dataType: 'json',
			success: function(data) {
				if (data.length > 0) {
					$.each(data, function(index, value) {
						no++;
						td += '<tr>';
						td += '<td class="text-center"><small>' + no + '</small></td>';
						td += '<td><a style="font-size:12px" onclick="showDocument(' + id + ",'" + value.File + "'" + ');" style="cursor: pointer; text-decoration: none;">' + value.File + '</a></td>';
						td += '<td><small>' + value.TanggalInput + '</small></td>';
						td += '</tr>';
					});
				} else {
					td += '<tr>'
					td += '<td colspan=4 class="text-center">Maaf Data Dokumen Tidak Ditemukan !</td>'
					td += '</tr>'
				}
				$('#table_body').html(td);
			},
			error: function(jqXHR, textStatus, errorThrown) {
				alert('Maaf file tidak ditemukan ! ' + textStatus);
			}
		});
	}

	function showDocument(id, namaFile) {
		window.open('{{ url("mahasiswa/showDocument") }}/?mahasiswaID=' + id + '&namaFile=' + namaFile, "_Blank");
	}

	if (typeof tablesorter === "function") {
        tablesorter();
    }

	$("#f_delete_mahasiswa").submit(function() {
		$.ajax({
			type: "POST",
			url: $("#f_delete_mahasiswa").attr('action'),
			data: $("#f_delete_mahasiswa").serialize() + "&_token={{ csrf_token() }}",
			success: function(data) {
				$("#isi_load").html(data);
				$("#hapus").modal("hide");

				$(".alert-success").animate({
					backgroundColor: "#dff0d8"
				}, 1000);
				$(".alert-success").animate({
					backgroundColor: "#b6ef9e"
				}, 1000);
				$(".alert-success").animate({
					backgroundColor: "#dff0d8"
				}, 1000);
				$(".alert-success").animate({
					backgroundColor: "#b6ef9e"
				}, 1000);

				$(".alert-success").show();
				$(".alert-success-content").html("{{ __('alumni.alert-success-delete') ?? 'Data berhasil dihapus' }}");
				window.setTimeout(function() {
					$(".alert-success").slideUp();
				}, 10000);
			},
			error: function(data) {
				$(".alert-error").animate({
					backgroundColor: "#ec9b9b"
				}, 1000);
				$(".alert-error").animate({
					backgroundColor: "#df3d3d"
				}, 1000);
				$(".alert-error").animate({
					backgroundColor: "#ec9b9b"
				}, 1000);
				$(".alert-error").animate({
					backgroundColor: "#df3d3d"
				}, 1000);

				$(".alert-error").show();
				$(".alert-error-content").html("{{ __('alumni.alert-error-delete') ?? 'Gagal menghapus data' }}");
				window.setTimeout(function() {
					$(".alert-error").slideUp("slow");
				}, 6000);
			}
		});
		return false;
	});


	function show_btnDelete() {
		i = 0;
		hasil = false;
        var checkIDs = document.getElementsByName('checkID[]');
		while (checkIDs.length > i) {
			var checkname = checkIDs[i].checked;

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
			url: "{{ url('welcome/test') }}/?table=alumni&field=Nama",
			type: "POST",
			data: $("input:checkbox[name='checkID[]']:checked").serialize() + "&_token={{ csrf_token() }}",
			success: function(data) {
				$('.data_name').html(data);
			}
		});
	});

	function changeStatusKetua(id) {
		var status;
		if ($(id).bootstrapSwitch('state') == true) {
			status = 1;
		} else {
			status = 0;
		}

		$.ajax({
			url: "{{ url('mahasiswa/changeStatusKetua') }}",
			type: "POST",
			data: {
				_token: "{{ csrf_token() }}",
				mhswID: $(id).val(),
				status: status
			},
			success: function(data) {
				toastr.options = {
					"closeButton": false,
					"debug": false,
					"newestOnTop": false,
					"progressBar": false,
					"positionClass": "toast-top-right",
					"preventDuplicates": false,
					"onclick": null,
					"showDuration": "5000",
					"hideDuration": "5000",
					"timeOut": "2000",
					"extendedTimeOut": "5000",
					"showEasing": "swing",
					"hideEasing": "linear",
					"showMethod": "fadeIn",
					"hideMethod": "fadeOut"
				}
				toastr["success"]("", "Data berhasil di perbarui!");
			}
		});
	}

	function saveKons(id) {
		$.ajax({
			url: "{{ url('mahasiswa/saveKons') }}",
			data: {
				_token: "{{ csrf_token() }}",
				id: id,
				KonsentrasiID: $('#U_KonsentrasiID' + id).val(),
			},
			type: "POST",
			beforeSend: function(data) {
				$('.btnsimpankons' + id).prop('disabled', true);
				$('.btnsimpankons' + id).html('<i class="fa fa-spin fa-spinner"></i>');
			},
			success: function(data) {
				$('.btnsimpankons' + id).prop('disabled', false);
				$('.btnsimpankons' + id).html('<i class="fa fa-save"></i>');
				toastr.options = {
					"closeButton": false,
					"debug": false,
					"newestOnTop": false,
					"progressBar": false,
					"positionClass": "toast-top-left",
					"preventDuplicates": false,
					"onclick": null,
					"showDuration": "300",
					"hideDuration": "1000",
					"timeOut": "5000",
					"extendedTimeOut": "1000",
					"showEasing": "swing",
					"hideEasing": "linear",
					"showMethod": "fadeIn",
					"hideMethod": "fadeOut"
				}

				if (data == 'error') {
					toastr["error"]("", "Nomor Sudah Terdaftar");
				} else {
					toastr["success"]("", "Update Data Berhasil");
					//filter();
					$('.btn-ch' + id).toggle();
					$('#U_KonsentrasiID' + id).attr('disabled', true);
				}
			},
			error: function() {
				$('.btnsimpankons' + id).prop('disabled', false);
				$('.btnsimpankons' + id).html('<i class="fa fa-save"></i>');
				toastr.options = {
					"closeButton": false,
					"debug": false,
					"newestOnTop": false,
					"progressBar": false,
					"positionClass": "toast-top-left",
					"preventDuplicates": false,
					"onclick": null,
					"showDuration": "300",
					"hideDuration": "1000",
					"timeOut": "5000",
					"extendedTimeOut": "1000",
					"showEasing": "swing",
					"hideEasing": "linear",
					"showMethod": "fadeIn",
					"hideMethod": "fadeOut"
				}
				toastr["error"]("", "Update Data Gagal");
			}
		});
	}
</script>
