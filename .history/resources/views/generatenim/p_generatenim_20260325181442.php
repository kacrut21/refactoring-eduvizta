<?php
$trans = static function ($key, $default = '') {
	$value = __('mahasiswa.' . $key);
	return $value === 'mahasiswa.' . $key ? $default : $value;
};
?>

<link rel="stylesheet" type="text/css" href="assets/theme/css/pdf.css" />

<page backtop="33mm" backbottom="0mm" backleft="-3mm" backright="0mm">
	<page_header>
		<?= cetak_header() ?>
	</page_header>

	<h4 style="text-align:center;">DAFTAR DATA GENERATE NIM</h4>
	<table align="center">
		<tr>
			<th style="width:1px;text-align:center">N<br>o</th>
			<th style="width:95px;text-align:center">No Ujian</th>
			<th style="width:100px;text-align:center"><?= $trans('Nama', 'Nama') ?></th>
			<th style="width:70px;text-align:center">Asal <br> Sekolah</th>
			<th style="width:70px;text-align:center">Kabupaten<br>Kota</th>
			<th style="width:90px;text-align:center">Gelombang</th>
			<th style="width:25px;text-align:center"><?= $trans('TahunMasuk', 'Tahun Masuk') ?></th>
			<th style="width:60px;text-align:center"><?= $trans('ProgramID', 'Program') ?></th>
			<th style="width:60px;text-align:center"><?= $trans('ProdiID', 'Prodi') ?></th>
			<th style="width:60px;text-align:center">Jenis Pendaftaran</th>
			<th style="width:60px;text-align:center">Nama <br> Agent</th>
			<th style="width:40px;text-align:center">Tanggal Daftar</th>
			<th style="width:70px;text-align:center">NPM</th>
		</tr>
		<tbody>
			<?php
			$no = 0;
			$a = 0;
			foreach ($query as $row) {
				++$a;
			?>
				<tr class="mahasiswa_<?= $row->ID ?>">
					<td style="width:1px;text-align:center"><?= ++$no ?>.</td>
					<td style="width:95px;text-align:center"><?= $row->noujian_pmb ?></td>
					<td style="width:100px"><?= $row->Nama ?></td>
					<td style="width:70px;text-align:center"><?= get_field($row->Sekolah, "sekolahdata") ?></td>
					<td style="width:70px;text-align:center"><?= get_wilayah($row->Kota)->Kota ?></td>
					<td style="width:90px;text-align:center"><?= $row->nama_gelombang ?></td>
					<td style="width:25px;text-align:center"><span class="label"><?= $row->tahun ?></span></td>
					<td style="width:60px;text-align:center"><?= $row->nama_program ?></td>
					<td style="width:60px;text-align:center"><?= ($row->nama_prodi_lulus) ? $row->nama_prodi_lulus : $row->nama_prodi ?></td>
					<td style="width:60px;text-align:center"><?= $row->statuspindahan ?></td>
					<td style="width:60px;text-align:center"><?= get_field($row->agent, "pmb_tbl_agent") ?></td>
					<td style="width:40px;text-align:center"> <?= tgl(date('Y-m-d', strtotime($row->TglBuat)), '02') ?>
					</td>
					<td style="width:70px;text-align:center">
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
			<?php if (count($query) == 0) { ?>
				<tr>
					<th colspan="8" style="text-align:center">Belum ada data</th>
				</tr>
			<?php } ?>
		</tbody>
	</table>
</page>
