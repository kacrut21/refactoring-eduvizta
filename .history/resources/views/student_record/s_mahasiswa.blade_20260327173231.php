@php
	$prefix = $currentPrefix ?? 'c_student_record';
	$modalBaseUrl = rtrim(url('/'), '/');
@endphp

<p>{!! $total_row !!}</p>
<div class="table-responsive">

	<table class="table table-hover table-bordered">
		<thead class="bg-primary text-white">
			<tr>

				@if($Delete == 'YA')
				<th class="text-center">Select</th>
				<th class="text-center" width="2%" style="background:none; padding-right:5px;"><input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.forms.item('checkID[]')); show_btnDelete();" />
				</th>
				@endif

				<th class="text-center" width="2%">No.</th>
				<th class="text-center" width="33%">{{ __('mahasiswa.Nama') }}</th>
				<th class="text-center" width="8%">{{ __('mahasiswa.NPM') }}</th>
				<th class="text-center" width="10%">{{ __('mahasiswa.StatusMhswID') }}</th>
				<th class="text-center" width="5%">FHS</th>
				<th class="text-center" width="5%">Transkrip</th>
				<th class="text-center" width="5%">%HDR</th>
				<th class="text-center" width="5%">Rekap<br>HDR</th>
				<th class="text-center" width="5%">Assesment</th>
				<th class="text-center" width="5%">IPK</th>
				<th class="text-center" width="5%">Tagihan<br>Mhsw</th>
				<th class="text-center" width="5%">FRS</th>
			</tr>
		</thead>
		<tbody>
		@php $no=$offset; $i=0; @endphp
		@foreach($query as $row)
			@php
				$hasRencanaStudi = isset($row->rencanastudiID) && $row->rencanastudiID;
				if($hasRencanaStudi) {
					$bg = "rgb(233, 255, 228) none repeat scroll 0% 0%";
					$disabled = 'disabled';
				} else {
					$bg = "";
					$disabled = '';
				}
			@endphp
			<tr class="mahasiswa_{{ $row->ID }}" style="background:{{ $bg }};">
				@if($Delete == 'YA')
				<td class="text-center">
				&nbsp;
				</td>
				<td class="text-center"><span style="width:30px">
				@if(empty($disabled))
					<input type="checkbox" onClick="show_btnDelete()" value="{{ $row->ID }}" id="checkID{{ $i++ }}" name="checkID[]" />
				@endif
				</span></td>
				@endif

				<td class="text-center">{{ ++$no }}.</td>

				<td>
					<div class="media thumbnail">
						{!! get_photo($row->NPM, $row->Foto, $row->Kelamin, 'mahasiswa') !!}
						<div class="media-body">
							@if($Update == 'YA')
								<a href="#c_mahasiswa/view/{{ $row->ID }}" >{{ $row->Nama }}</a>
							@else
								{{ $row->Nama }}
							@endif
						</div>
					</div>
				</td>

				<td class="text-center">
				@if($Update == 'YA')
					<a href="#c_mahasiswa/view/{{ $row->ID }}" >{{ $row->NPM }}</a>
				@else
				{{ $row->NPM }}
				@endif
				</td>

				<!-- <td class="text-center"><span class="label">{{ $row->TahunMasuk ?? '' }}</span></td> -->
				<td class="text-center">{{ get_field($row->StatusMhswID,'statusmahasiswa') }}</td>
				<td class="text-center"><button type="button" class="btn btn-warning" data-modal-title="Nama : {{ e($row->Nama) }} (FHS)" data-modal-url="{{ url($prefix . '/hasilstudi/' . $row->ID) }}" onclick="openStudentRecordModalFromElement(this)"><i class="fa fa-fw fa-list"></i></button></td>
				<td class="text-center"><button type="button" class="btn btn-warning" data-modal-title="Nama : {{ e($row->Nama) }} (Transkrip)" data-modal-url="{{ url($prefix . '/transkrip/' . $row->ID) }}" onclick="openStudentRecordModalFromElement(this)"><i class="fa fa-fw fa-list"></i></button></td>
				<td class="text-center"><button type="button" class="btn btn-warning" data-modal-title="Nama : {{ e($row->Nama) }} (Kehadiran)" data-modal-url="{{ url($prefix . '/kehadiran/' . $row->ID) }}" onclick="openStudentRecordModalFromElement(this)">%</button></td>
				<td class="text-center"><button type="button" onclick="window.open('{{ url($prefix . '/rekap_kehadiran/' . $row->ID) }}','_blank')" class="btn btn-warning"><i class="fa fa-fw fa-book"></i></button></td>
				<td class="text-center"><button type="button" class="btn btn-warning" data-modal-title="Nama : {{ e($row->Nama) }} (Assesment)" data-modal-url="{{ url($prefix . '/assesment/' . $row->ID) }}" onclick="openStudentRecordModalFromElement(this)"><i class="fa fa-fw fa-check"></i></button></td>
				<td class="text-center"><a href="javascript:void(0)" data-modal-title="Nama : {{ e($row->Nama) }} (IPK)" data-modal-url="{{ url($prefix . '/ipk/' . $row->ID) }}" onclick="openStudentRecordModalFromElement(this)">{{ $row->current_ipk ?: '-' }}</a></td>
				<td class="text-center"><button type="button" class="btn btn-warning" data-modal-title="Nama : {{ e($row->Nama) }} (Tagihan)" data-modal-url="{{ url($prefix . '/tagihan/' . $row->ID) }}" onclick="openStudentRecordModalFromElement(this)"><i class="fa fa-fw fa-money-bill-alt"></i></button></td>
				<td>
				@php
					$rowApproval = $approval[$row->ID] ?? [];
				@endphp
				@if(count($rowApproval) > 0)
					@if(!empty($rowApproval[1]))
						<a href="javascript:void(0)" data-modal-title="Nama : {{ e($row->Nama) }} (Enrollment)" data-modal-url="{{ url($prefix . '/disetujui/' . $row->ID . '/1') }}" onclick="openStudentRecordModalFromElement(this)"><label class="badge badge-secondary" style="cursor:pointer;">Belum disetujui : {{ $rowApproval[1] }} Matkul</label></a>
						<br>
					@endif
					@if(!empty($rowApproval[2]))
						<a href="javascript:void(0)" data-modal-title="Nama : {{ e($row->Nama) }} (Enrollment)" data-modal-url="{{ url($prefix . '/disetujui/' . $row->ID . '/2') }}" onclick="openStudentRecordModalFromElement(this)"><label class="badge badge-success" style="cursor:pointer;">Disetujui : {{ $rowApproval[2] }} Matkul</label></a>
						<br>
					@endif
					@if(!empty($rowApproval[3]))
						<a href="javascript:void(0)" data-modal-title="Nama : {{ e($row->Nama) }} (Enrollment)" data-modal-url="{{ url($prefix . '/disetujui/' . $row->ID . '/3') }}" onclick="openStudentRecordModalFromElement(this)"><label class="badge badge-danger" style="cursor:pointer;">Tidak disetujui : {{ $rowApproval[3] }} Matkul</label></a>
						<br>
					@endif
				@else
					<label class="badge badge-secondary">Belum melakukan KRS</label><br>
				@endif
				{!! $row->frs_summary !!}
				</td>

			</tr>
		@endforeach

		</tbody>
	</table>
</div>
<div class="hide modal fade in" id="spmodal">
	<div class="modal-header">
		<p>
		Surat Peringatan
		<button type="button" class="close " data-dismiss="modal" aria-hidden="true">&times;</button>
		</p>
	</div>
	<div class="modal-body">
		<div class="form-horizontal">
			<div class="control-group">
				<label class="control-label" for="SP">SP Ke -</label>
				<div class="controls">
					<select name="SP" id="SP" class="span6">
					</select>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="Nomor">Nomor</label>
				<div class="controls">
					<input type="hidden" name="mhswID" id="mhswID" value="">
					<input type="text" name="Nomor" id="Nomor" class="span6">
				</div>
			</div>
			<!-- <div class="control-group">
				<label class="control-label" for="NoSK">Bahasa</label>
				<div class="controls">
					<select name="bahasa_skaktif" id="bahasa_skaktif" class="span6">
						<option value="ID">Indonesia</option>
						<option value="EN">Inggris</option>
					</select>
				</div>
			</div> -->
			<div class="control-group">
				<label class="control-label" for="Tanggal">Tanggal</label>
				<div class="controls">
					<input type="date" class="datepicker" name="Tanggal" id="Tanggal" value="{{ date('Y-m-d') }}">
				</div>
			</div>
		</div>
	</div>
	<div class="modal-footer">
		<button type="button" id="skbutton" onclick="kirimSP()" class="btn btn-primary"><icon class="icon-file"></icon> Kirim</button>
		<a class="btn btn-danger" data-dismiss="modal"><icon class="icon-remove"></icon> {{ __('mahasiswa.close') }}</a>
	</div>
</div>
<div class="row-fluid">
	<div class="span2"></div>
	<div class="span10">{!! $link !!}</div>
    <div class="clearfix"></div>
    <div class="separator bottom"></div>
</div>

<script>
function openStudentRecordModal(header, modalUrl, footer = ''){
	$('#load_modal_large .modal-title').html(header);
	$('#load_modal_large .modal-body').load(modalUrl);
	$('#load_modal_large .modal-footer').html(footer || '');
	$('#load_modal').modal('hide');
	$('#load_modal_large').modal('show');
}

function openStudentRecordModalFromElement(element){
	openStudentRecordModal(element.getAttribute('data-modal-title'), element.getAttribute('data-modal-url'));
}

function tahun_krs(ID){
	$.ajax({
		type: 'POST',
		url : '{{ url("c_mahasiswa/tahun_akademik") }}',
		data : {_token: '{{ csrf_token() }}', mhswID:ID},
		success: function(data){
			console.log(data);
			$("#tahun_akade").html(data);
		}
	});
}

function spmodal(id){
	var maxsp = parseInt($('#maxsp'+id).val());
	var opt = '';
	for(var i=maxsp+1;i<=3;i++){
		opt += "<option value='"+i+"'>"+i+"</option>";
	}
	$("#SP").html(opt);
	$('#mhswID').val(id);
	$('#spmodal').modal('show');
}

function cek_sp(id,tahun){
	$.ajax({
		type: 'POST',
		url : '{{ url($currentPrefix . "/cek_sp") }}',
		data : {_token: '{{ csrf_token() }}', mhswID:id,TahunID:tahun},
		success: function(data){
			$("#SP").html(data);
		}
	});
}

function kirimSP(){
	$.ajax({
		type: 'POST',
		url : '{{ url($currentPrefix . "/kirim_sp") }}',
		data : {
			_token: '{{ csrf_token() }}',
			MhswID:$('#mhswID').val(),
			SP:$('#SP').val(),
			Tanggal: $('#Tanggal').val(),
			Nomor: $('#Nomor').val(),
		},
		success: function(data){
			$('#spmodal').modal('hide');
			if(data == '1') {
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
				toastr["success"]("", "SP Berhasil Dikirim");
			} else {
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
				toastr["error"]("", "SP Gagal Dikirim");
			}
			filter();
		},
		error: function(){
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
				toastr["error"]("", "SP Gagal Dikirim");
		}
	});
}

function cetaksp()
{
	var id = $('#mhswID').val();
	window.open("{{ url($currentPrefix . '/cetakSP') }}/"+id+'/'+$('#SP').val()+'/?Nomor='+$('#Nomor').val()+'&Tanggal='+$('#Tanggal').val(),'_BLANK');
}


tablesorter();
</script>
