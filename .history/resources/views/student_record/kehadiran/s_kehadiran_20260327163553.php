<?php
$baseUrl = rtrim(url('/'), '/') . '/';
$prefix = $currentPrefix ?? 'c_student_record';
?>

<span class="badge badge-success">Tahun Semester : <?=get_field($TahunID,'tahun')?></span>&nbsp;&nbsp;
<span class="badge badge-warning">Program : <?=get_field(get_field($MhswID,'mahasiswa','ProgramID'),'program')?></span>&nbsp;&nbsp;
<span class="badge badge-info">Program Studi : <?=get_field(get_field($MhswID,'mahasiswa','ProdiID'),'programstudi')?></span>&nbsp;&nbsp;
<div class="table-responsive mt-2">
	<table class="table table-bordered table-hover" id="dataTable1">
		<thead class="bg-primary text-white">
		<tr>
			<td width="2%">No</td>
			<td>Kode MK</td>
			<td>Nama</td>
			<td>Kehadiran</td>
			<td>Action</td>
		</tr>
		</thead>
		<tbody>
		<?php foreach($jadwalAll as $row){ 
		?>
		<tr>
			<td><?=++$no?></td>
			<td><?=$row->MKKode?></td>
			<td><?=$row->Nama?></td>
			<td><?=($row->kehadiran ?? 0)?>%</td>
			<td>
				<a class="btn btn-primary btn-sm" target="_blank" href="<?=$baseUrl?>#<?=$prefix?>/detail_kehadiran/<?=$MhswID?>/<?=$row->JadwalID?>"><i class="fa fa-eye"></i> Lihat detail </a>
			</td>
		</tr>
		<?php }?>
		</tbody>
	</table>
</div>