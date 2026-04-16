<?php
$trans = static function ($key, $default = '') {
	$value = __('mahasiswa.' . $key);
	return $value === 'mahasiswa.' . $key ? $default : $value;
};
?>

<h5>DAFTAR DATA GENERATE NIM</h5>
<table border="1">
	<thead>
		<tr>
			<th style="width:3%;text-align:center">No.</th>
			<th style="width:10%;text-align:center">No Ujian</th>
			<th style="width:25%;text-align:center"><?= $trans('Nama', 'Nama') ?></th>
			<th style="width:25%;text-align:center">Asal Sekolah</th>
			<th style="width:25%;text-align:center">Kabupaten/Kota</th>
			<th style="width:15%;text-align:center">Gelombang</th>
			<th style="width:5%;text-align:center"><?= $trans('TahunMasuk', 'Tahun Masuk') ?></th>
			<th style="width:10%;text-align:center"><?= $trans('ProgramID', 'Program') ?></th>
			<th style="width:15%;text-align:center"><?= $trans('ProdiID', 'Prodi') ?></th>
			<th style="width:15%;text-align:center">Jenis Pendaftaran</th>
			<th style="width:10%;text-align:center">Nama Agent</th>
			<th style="width:10%;text-align:center">Tanggal Registrasi</th>
			<th style="width:10%;text-align:center">NPM</th>
		</tr>
	</thead>
	<tbody>
		<?php
		$no = 0;
		$a = 0;
		foreach ($query as $row) {
			++$a;
		?>
			<tr class="mahasiswa_<?= $row->ID ?>">
				<td style="width:3%;text-align:center"><?= ++$no ?>.</td>
				<td style="width:10%;text-align:center"><?= $row->noujian_pmb ?></td>
				<td style="width:25%"><?= $row->Nama ?></td>
				<td style="width:15%;text-align:center"><?= get_field($row->Sekolah, "sekolahdata") ?></td>
				<td style="width:15%;text-align:center"><?= get_wilayah($row->Kota)->Kota ?></td>
				<td style="width:15%;text-align:center"><?= $row->nama_gelombang ?></td>
				<td style="width:5%;text-align:center"><span class="label"><?= $row->tahun ?></span></td>
				<td style="width:10%;text-align:center"><?= $row->nama_program ?></td>
				<td style="width:15%;text-align:center"><?= ($row->nama_prodi_lulus) ? $row->nama_prodi_lulus : $row->nama_prodi ?></td>
				<td style="width:15%;text-align:center"><?= $row->statuspindahan ?></td>
				<td style="width:15%;text-align:center"><?= get_field($row->agent, "pmb_tbl_agent") ?></td>
				<td style="width:15%;text-align:center"> <?= tgl(date('Y-m-d', strtotime($row->TglBuat)), '01') ?>
				</td>
				<td style="width:10%;text-align:center">
					<?php if ($row->generate == '1') { ?>
						<?= $row->NPM ?><br>
					<?php } else { ?>
						Belum Generate
					<?php } ?>
				</td>
			</tr>
		<?php
			$a = 0;
		} ?>
	</tbody>
</table>
