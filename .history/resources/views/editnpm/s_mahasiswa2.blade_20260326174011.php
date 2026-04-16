<div class="row">
	<div class="col-md-3">
		<div class="well-img">
			{!! get_photo($row->NPM ?? '', $row->Foto ?? '', $row->Kelamin ?? '', 'mahasiswa', 'photo_profile col-md-12') !!}
			<p>&nbsp;</p>
		</div>
	</div>
	<div class="col-md-9">
		<div class="table-responsive">
			<table width="100%" id="data_mhsw" class="table table-bordered table-condensed table-vertical-center checkboxs js-table-sortable ui-sortable h6 small">
				<thead>
					<tr>
						<th>{{ __('mahasiswa.NPM') }}</th>
						<td class="bg-white text-black">{{ $row->NPM ?? '' }}</td>
					</tr>
					<tr>
						<th>{{ __('mahasiswa.Nama') }}</th>
						<td class="bg-white text-black">{{ $row->Nama ?? '' }}</td>
					</tr>
					<tr>
						<th>Status Akademik</th>
						<td class="bg-white text-black">{{ get_field($row->StatusMhswID ?? '', 'statusmahasiswa') }}</td>
					</tr>

				</thead>
			</table>
			<a href="javascript:void(0);" id="btn_show_editnpm" class="btn btn-danger" onclick="show_editnpm();"><i class="fa fa-edit"></i> Edit NPM</a>
			<table width="100%" id="table_npm_baru" class="table table-bordered table-condensed mt-3 table-vertical-center checkboxs js-table-sortable ui-sortable h6 small">
				<thead>
					<tr class="bg-primary text-white">
						<th>NPM Baru</th>
					</tr>
					<tr>
						<th>
							<input type="hidden" id="MhswID_edit" value="{{ $row->ID ?? '' }}">
							<input type="text" class="form-control" id="NPMBaru" value="">
						</th>
					</tr>
					<tr>
						<th>
							<button type="button" id="btnSave" href="javascript:void(0);" class="btn btn-success" onclick="save_editnpm();"><i class="fa fa-save"></i> Simpan</button>
						</th>
					</tr>

				</thead>
			</table>
		</div>
	</div>
</div>

<script>
	function hide_editnpm(){
		$('#table_npm_baru').hide();
		$('#btn_show_editnpm').html('<i class="fa fa-edit"></i> Edit NPM');
		$('#btn_show_editnpm').attr('onclick', 'show_editnpm()');
	}
	hide_editnpm();

	function show_editnpm()
	{
		$('#btn_show_editnpm').html('<i class="fa fa-times"></i> Batal');
		$('#btn_show_editnpm').attr('onclick', 'hide_editnpm()');

		$('#table_npm_baru').show();
	}

	function save_editnpm()
	{
		let text = "Untuk Mengubah NPM Mahasiswa? <br><small>Aksi ini akan tercatat dalam log</small>"
		swal({
			title: "Apakah Anda Yakin ?",
			html: text,
			type: "warning",
			showCloseButton: true,
			showCancelButton: true,
			focusConfirm: false
			}).then(function(isConfirm) {
			if (isConfirm) {
				$.ajax({
					type: "POST",
					dataType: 'JSON',
					url: "{{ url('c_editnpm/save') }}",
					beforeSend: function() {
						$('#btnSave').html('<i class="fa fa-spin fa-spinner"></i> Silahkan Tunggu...');
						$('#btnSave').prop('disabled',true);
					},
					data: {
						MhswID : $('#MhswID').val(),
						NPMBaru	 : $('#NPMBaru').val(),
					},
					success: function(data) {
						if (data.status == 1) {
							alertsuccess(data.message);
							$('#btnSave').html('<i class="fa fa-save"></i> Simpan');
							setTimeout(function(){
								window.location.reload();
							}, 2000);
						} else {
							swal('Pemberitahuan', data.message, 'error');
							
							$('#btnSave').prop('disabled',false);
							$('#btnSave').html('<i class="fa fa-save"></i> Simpan');
						}
						
					},
					error: function (data) {
						swal('Pemberitahuan', 'Maaf, data gagal diproses !.', 'error');
						$('#btnSave').html('<i class="fa fa-save"></i> Simpan');
						$('#btnSave').prop('disabled',false);
					}
				});
			} else {
				
			}
		});

		return false;
	}
</script>