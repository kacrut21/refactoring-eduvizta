<table border="1">
	<thead>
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
