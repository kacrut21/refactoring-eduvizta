<p>{!! $total_row ?? '' !!}</p>
<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
		<thead class="bg-primary text-white">
			<tr>
			@if(($Delete ?? 'Tidak') == 'YA' && false)
				<th width="2%">
					<div class="checkbox checkbox-info">
						<input type="checkbox" name="checkAll" id="checkAll" onclick="checkall(this,document.forms.namedItem('checkID[]')); show_btnDelete();">
						<label for="checkAll"></label>
					</div>
				</th>
			@endif
			  	<th class="text-center" width="2%">No.</th>
				<th class="text-center" width="30%">NPM</th>
				<th class="text-center" width="20%">Testimonial</th>
			</tr>
		</thead>
		<tbody>
        @if(($query ?? []))
            @php $no = $offset; $i = 0; @endphp
            @foreach($query as $row)
                <tr class="testimonial_{{ $row['id'] }}">
                @if(($Delete ?? 'Tidak') == 'YA' && false)
                    <td>
                        <div class="checkbox checkbox-info">
                            <input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row['id'] }}" >
                            <label for="checkID{{ $i }}"></label>
                        </div>
                    </td>	
                @endif
                    <td class="text-center">{{ ++$no }}.</td>
                    <td class="left">{{ $row['npm'] ?? '' }}</td>
                    <td class="text-center">{{ $row['testimonial'] ?? '' }}</td>
                </tr>
                @php $i++; @endphp
            @endforeach
        @endif
		</tbody>
	</table>
	<div id="hapus" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="hapus" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="hapus">{{ __('header.confirm_header') }}</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
				<div class="modal-body">
					<p>{{ __('header.confirm_message') }}</p>
					<p class="data_name"></p>
				</div>
				<div class="modal-footer">
					<button type="button" onclick="hapustestimonial()" class="btn btn-danger waves-effect" >{{ __('header.delete') }}</button>
					<button type="button" class="btn btn-primary waves-effect waves-light" data-dismiss="modal">{{ __('header.close') }}</button>
				</div>
			</div>
		</div>
	</div>     
</div>

<div class="row mt-2">
	<div class="col-md-12">
		{!! $link ?? '' !!}
	</div>
</div>

<script type="text/javascript">
function show_btnDelete(){
	var i=0; var hasil = false;
    var checkboxes = document.getElementsByName('checkID[]');
	while(checkboxes.length > i)
	{
		if($('#checkID'+i).is(':checked'))
		{
			hasil = true;
		}
		i++;
	}
	if(hasil == true) {
		$('#btnDelete').removeAttr('disabled');
		$('#btnDelete').removeAttr('title');
		$('#btnDelete').attr('href','#hapus');
	}
	else
	{
		$('#btnDelete').attr('disabled','disabled');
		$('#btnDelete').removeAttr('href');
		$('#btnDelete').attr('title', 'Pilih dahulu data yang akan di hapus');
	}
}
show_btnDelete();
$("input:checkbox[name='checkID[]']").off('click').on('click', function(){
	if(this.checked == true){
		$(this).parents('tr').addClass('table-danger');
	}
	else
	{
		$(this).parents('tr').removeClass('table-danger');
	}
});
$('#btnDelete').off('click').on('click', function(){
    if($(this).attr('disabled')) return;
	$.ajax({
		url : "{{ url('alumni_testimonial/getJudul') }}",
		type: "POST",
		data: {
            _token: "{{ csrf_token() }}",
            checkID: $("input:checkbox[name='checkID[]']:checked").map(function(){ return $(this).val(); }).get()
        },
		success: function(data){
			$('.data_name').html(data);
		}
	});
});
function hapustestimonial(){
	$.ajax({
		type: "POST",
		url : "{{ url('alumni_testimonial/delete') }}",
		data: {
            _token: "{{ csrf_token() }}",
            checkID: $("input:checkbox[name='checkID[]']:checked").map(function(){ return $(this).val(); }).get()
        },
		success: function(data){
			$('#hapus').modal('hide');
            $('body').removeClass('modal-open');
            $('.modal-backdrop').remove();
			filter();
		}
	});
}
</script>
