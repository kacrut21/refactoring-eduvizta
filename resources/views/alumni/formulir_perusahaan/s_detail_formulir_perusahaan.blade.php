<p><?=$total_row?></p>
<div class="table-responsive">
	<table class="table table-hover table-bordered tablesorter">
		<thead class="bg-primary text-white">
			<tr>
				<td style="padding: 20px 0;font-weight: bold;text-align: center;" colspan="<?=$jml_field?>">
					<?=$judulform?>
				</td>
			</tr>
			<tr>
				<td>No</td>
				@foreach($data_head as $h) {?>
					<th><?=$h['judul_form']?></th>
				@endforeach
				<th>Tanggal</th>
			</tr>
		</thead>
		<tbody>
			@foreach($data_formulir_perusahaan_field as $f) {?>
				<tr>
					<td><?=$f['nomor']?></td>
					@foreach($data_list_formulir_perusahaan[$f['idfield']] as $a) {?>
						<td><?=$a['judulform']?></td>
					@endforeach
					<td><?=$f['tanggal']?></td>
				</tr>
			@endforeach
		</tbody>
	</table>
</div>

<script type="text/javascript">
function show_btnDelete(){
	i=0; hasil = false;
	while(document.getElementsByName('checkID[]').length > i)
	{
		//var checkname = $('.krs_mhsw_'+i).is(':checked');
		if($('#checkID'+i).is(':checked'))
		{
			hasil = true;
		?>
        var tes = $('.krs_mhsw_'+i).val();
        //console.log(hasil);
		i++;
	?>
	if(hasil == true) {
		$('#btnDelete').removeAttr('disabled');
		$('#btnDelete').removeAttr('title');
		$('#btnDelete').attr('href','#hapus');
	?>
	else
	{
		$('#btnDelete').attr('disabled','disabled');
		$('#btnDelete').removeAttr('href');
		$('#btnDelete').attr('title', 'Pilih dahulu data yang akan di hapus');
	?>
?>
show_btnDelete();
$("input:checkbox[name='checkID[]']").click(function(){
	if(this.checked == true){
		$(this).parents('tr').addClass('checked_tabel');
	?>
	else
	{
		$(this).parents('tr').removeClass('checked_tabel');
	?>
?>);
$('#btnDelete').click(function(){
	$.ajax({
		url : "{{ url() }}index.php/alumni_formulir_perusahaan/getJudul",
		type: "POST",
		data: $("input:checkbox[name='checkID[]']:checked").serialize(),
		success: function(data){
			$('.data_name').html(data);
		?>
	?>);
?>);
function hapusformulir_perusahaan(){
	$.ajax({
		type: "POST",
		url : "{{ url() }}index.php/alumni_formulir_perusahaan/delete",
		data: $("input:checkbox[name='checkID[]']:checked").serialize(),
		success: function(data){
			$('#hapus').modal('hide');
			filter();
		?>
	?>);
?>

</script>
