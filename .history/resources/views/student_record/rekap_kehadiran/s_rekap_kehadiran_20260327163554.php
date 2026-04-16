<span class="badge badge-success">Tahun Semester : <?=$tahun->Nama?></span>&nbsp;&nbsp;
<span class="badge badge-warning">Program : <?=get_field($mahasiswa->ProgramID,'program')?></span>&nbsp;&nbsp;
<span class="badge badge-info">Program Studi : <?=get_field($mahasiswa->ProdiID,'programstudi')?></span>&nbsp;&nbsp;
<div class="row mt-2">
	<div class="col-md-6">
		<div class="table-responsive">
			<table class="table table-bordered">	
				<tr>
					<td>Nama</td>
					<td> <?=$mahasiswa->Nama?></td>
				</tr>
				<tr>
					<td>NPM </td>
					<td> <?=$mahasiswa->NPM?></td>
				</tr>				
				<tr>
					<td>Program Studi </td>
					<td><?=get_field($mahasiswa->JenjangID,'jenjang').' | '.get_field($mahasiswa->ProdiID,'programstudi')?></td>
				</tr>
				<tr>
					<td>Semester</td>
					<td><?=$semester?></td>
				</tr>
				<tr>
					<td>Program</td>
					<td><?=get_field($mahasiswa->ProgramID,'program')?></td>
				</tr>
			</table>
		</div>
	</div>
	<div class="col-md-6">
		<div class="table-responsive">
			<table class="table table-bordered">	
				<tr  id="tr_date">
					<td>Tanggal Enroll</td><td><?=$krs_date?></td>
				</tr>	
				<tr  id="tr_approve">
					<td>Status Persetujuan Enroll</td><td><?=$krs_approve?></td>
				</tr>	
				<tr  id="tr_opsi_krs">
					<td>Status Bayar</td><td><?=$opsi_krs?></td>
				</tr>	
				<tr id="tr_opsi_uas">
					<td>Status Ujian</td><td><?=$opsi_uas?></td>
				</tr>	
			</table>
		</div>
	</div>
</div>
<div class="table-responsive">
	<table class="table table-hover table-bordered" id="dataTable1">
		<thead id="head_presensi" class="bg-primary text-white">
			<tr>
				<th class="text-center" width="2%" rowspan="2">No.</th>
				<th class="text-center" width="10%" rowspan="2">MKKode</th>
				<th class="text-center" width="10%" rowspan="2">Mata Kuliah</th>
				<th class="text-center" width="5%" rowspan="2">SKS</th>
				<th class="text-center" width="5%" rowspan="2">Kelas</th>
				<?php for ($i = 1; $i <= $max; $i++) {
					echo '<th class="text-center" class="pres_all" colspan="'.$max_sesi.'">P'.$i.'</th>';
				} ?>
			<th  rowspan="2">Hdr%</th>
			</tr>
			<tr>
				<?php for ($i = 1; $i <= $max; $i++) {
					for ($j = 1; $j <= $max_sesi; $j++) {
						echo '<th class="text-center" class="pres_all" >S'.$j.'</th>';
					}
				} 
			?>
			</tr>
		</thead>
		<tbody id="list_presensi">
			<?php $no = 0; 
			$all_kehadiran = 0;

			foreach($query as $row){ 
				$tampil = '';
				$no++;
				$jadwalwaktu_row = $jadwalwaktu[$row->ID] ?? [];
				$kehadiran = $row->kehadiran ?? 0;


				$tampil .= '<tr class="baris_presensi">';
				$tampil .= '<td class="text-center">';
				$tampil .= $no;
				$tampil .= '</td>';
				$tampil .= '<td class="text-center">';
				$tampil .= $row->MKKode;
				$tampil .= '</td>';
				$tampil .= '<td>';
				$tampil .= $row->NamaMatakuliah;
				$tampil .= '</td>';
				$tampil .= '<td class="text-center">';
				$tampil .= $row->TotalSKS;
				$tampil .= '</td>';
				$tampil .= '<td class="text-center">';
				$tampil .= $row->KelasNama;
				$tampil .= '</td>';

				for ($i = 1; $i <= $max; $i++) {
					for ($j = 1; $j <= $max_sesi; $j++) {
						$tampil .= '<td class="text-center">';
						$jw_row = $jadwalwaktu_row[$i][$j] ?? null;
						if($jw_row != null){
							if(($presensi[$jw_row->ID] ?? null) != null && ($presensi[$jw_row->ID] ?? '') != ""){
								$show_pres = explode("_", $presensi[$jw_row->ID]);
								$tampil .= $show_pres[1];
							}else{
								$tampil .= "X";
							}
						}else{
							$tampil .= "";
						}
					$tampil .= '</td>';
					}
				}

				$tampil .= "<td>";
				$tampil .= $kehadiran.'%';
				$tampil .= "</td>";
				
				$tampil .= '</tr>';
				if($kehadiran > 0){
					$all_kehadiran += $kehadiran;
				}
				?>
			
			<?php echo $tampil;?>
			
			<?php }?>

			<tr>
				<td colspan="<?=($max*$max_sesi)+5?>" style="text-align: right;">
					Total
				</td>
				<td>
					<?=number_format($no > 0 ? ($all_kehadiran / $no) : 0, 2, '.', '').' %';?>
				</td>
			</tr>
		</tbody>
	</table>
</div>