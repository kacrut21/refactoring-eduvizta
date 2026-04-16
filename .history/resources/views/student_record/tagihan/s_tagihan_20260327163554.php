<?php
$baseUrl = rtrim(url('/'), '/') . '/';
$prefix = $currentPrefix ?? 'c_student_record';
?>

<span class="badge badge-success">Tahun Semester : <?=$tahun->Nama?></span>&nbsp;&nbsp;
<span class="badge badge-warning">Program : <?=get_field($mahasiswa->ProgramID,'program')?></span>&nbsp;&nbsp;
<span class="badge badge-info">Program Studi : <?=get_field($mahasiswa->ProdiID,'programstudi')?></span>&nbsp;&nbsp;

<ul class="nav nav-tabs mt-3">
   <li class="nav-item">
      <a href="#homeA" data-toggle="tab" aria-expanded="false" class="nav-link active">
         <span class="d-none d-sm-block">Tagihan</span>            
      </a>
   </li>
   <li class="nav-item">
      <a href="#home" data-toggle="tab" aria-expanded="true" class="nav-link">
         <span class="d-none d-sm-block">Riwayat Pembayaran</span> 
      </a>
   </li>
</ul>
<div class="tab-content border-none">
   <div role="tabpanel" class="tab-pane fade show active" id="homeA">
      <div class="table-responsive">
         <table class="table table-hover table-bordered tablesorter">
            <thead class="bg-primary text-white">
               <tr>
                  <th sclass="text-center">No</th>
                  <th sclass="text-center">Tagihan</th>
                  <th sclass="text-center">Jumlah</th>
                  <th sclass="text-center">Beasiswa</th>
                  <th sclass="text-center">Bayar</th>
                  <th sclass="text-center">Sisa</th>
                  <th sclass="text-center">Status</th>
               </tr>
            </thead>
            <tbody>
               <?php
                  $nomor			= 0;
               $jumlahLunas		= 0;
               $totalTagihan	= 0;
               $totalCicilan	= 0;
               $totalSisa		= 0;


            if($tunggakanSmtLalu->Sisa > 0){
            $totalSisa += $tunggakanSmtLalu->Sisa;
            $totalTagihan += $tunggakanSmtLalu->Sisa;
               ?>

               <tr bgcolor="#ff9999">
               <td style="text-align:center;font-weight: bold;" colspan='4'><b>Tunggakan Semester Lalu</b></td>         
               <td style="text-align:right;"><?=number_format($tunggakanSmtLalu->Sisa,0,',','.')?></td>
               <td></td>
               </tr>
               <?php } 

               foreach($listTagihan as $row){ ?>
               
               <tr>
                  <td sclass="text-center"><?=++$nomor?></td>
                  <td><?=$row->namaBiaya?>
                  <?php if($row->JenisBiayaID == 42){ ?>
                  &nbsp;&nbsp;&nbsp;&nbsp;
                  <button class="btn btn-xs btn-primary" onclick="load_modal('Matakuliah yang diambil pada Tahun Akademik <?=$tahunAktif->Nama?>','c_tagihan_verifikasi/list_mk','','80%')"><i class="fa fa-eye"></i> Detail</button>
                  <?php }?>
                  </td>
                  <td style="text-align:right;"><?=number_format($row->Jumlah,0,',','.')?></td>
                  <td style="text-align:right;"><?=number_format($row->Diskon,0,',','.')?></td>
                  <td style="text-align:right;"><?=number_format($row->TotalCicilan,0,',','.')?></td>
                  <td style="text-align:right;"><?=number_format($row->Sisa-$row->Diskon,0,',','.')?></td>
                  <td sclass="text-center"><?=(($row->Sisa-$row->Diskon) == 0)?"<label class='label label-success'>Lunas</label>":"<label class='label label-danger'>Belum Lunas</label>"?></td>
               </tr>
               <?php
                  $jumlahLunas	+= ($row->Sisa == 0) ? 1 : 0;
                  $totalTagihan	+= $row->Jumlah;
                  $totalCicilan	+= $row->TotalCicilan;
                  $totalSisa		+= $row->Sisa;
                  }
                  ?>
               <tr bgcolor="whitesmoke">
                  <td sclass="text-center" colspan="2"><b>TOTAL</b></td>
                  <td style="text-align:right;"><b><?=number_format($totalTagihan,0,',','.')?></b></td>
                  <td style="text-align:right;"><b><?=number_format($totalCicilan,0,',','.')?></b></td>
                  <td style="text-align:right;"><b><?=number_format($totalSisa,0,',','.')?></b></td>
               <?php $pers = number_format(($totalCicilan / $totalTagihan) * 100, 0)?>
                  <td sclass="text-center"><b><?=($pers != 'nan') ? $pers:0 ?>%</b></td>
               </tr>
            </tbody>
         </table>
      </div>
   </div>
   <div role="tabpanel" class="tab-pane fade" id="home">
      <div class="table-responsive">
         <table  class="table table-hover table-bordered tablesorter">
            <thead class="bg-primary text-white">
               <tr>
                  <th class="text-center" width="">No.</th>
                  <th class="text-center" width="">Tanggal Pembayaran</th>
                  <th class="text-center" width="">Jenis Pembayaran</th>
                  <th class="text-center" width="">Item Tagihan</th>
                  <th class="text-center" width="">Item Tagihan</th>
                  <th class="text-center" width="">&nbsp;</th>
               </tr>
            </thead>
            <tbody>
               <?php 
                  $no 	= $offset; 
                  $i		= 0;
                  $jumlah	= count($dataCicilan);
                  $tahun	= '';
                  
                  if ($jumlah > 0) {
                     foreach($dataCicilan as $row) { 
                     if ($tahun != $row->TahunBayar) { ?>
               <tr bgcolor="whitesmoke">
                  <td colspan="7" style="padding: 10px 10px 10px 10px; height: 50px; font-size: 11pt;" align="center"><strong> PEMBAYARAN TAHUN <?=strtoupper($row->TahunBayar)?></strong></td>
               </tr>
               <?php } ?>
               <tr class="tahun_<?=$row->ID?>">
                  <td align='center'><?=++$no?>.</td>
               <!--  <td align='center'><strong><?=str_pad($row->NoKwitansi, 5, '0', STR_PAD_LEFT)?></strong></td> -->
                  <td align="center"><?=convertTGL($row->TanggalBayarBank)?></td>
                  <td><?=$row->JenisBayar?><br><b><?=$row->NamaBank?></b></td>
                  <td align="left"><?=$row->ItemTagihan?></td>
                  <td><span style="float: left;">Rp. </span> <span style="float: right;"><?=number_format($row->Jumlah,0,',','.')?></span></td>
                  <td align="center">
               <?php if($row->NoKwitansi){?>
                  <button onclick="kwitansi('<?=$row->NoKwitansi?>')" class="btn btn-sm btn-danger" ><i class="fa fa-files-o"></i> Kwitansi</button>
               <?php }?>
                  </td>
               </tr>
               <?php 
                  $tahun			= $row->TahunBayar;
                  $totalBayar		+= $row->Jumlah;
                  } ?>
               <tr bgcolor="whitesmoke">
                  <td colspan="5" align="right"><strong>T O T A L</strong></td>
                  <td><span style="float: left;">Rp. </span><span style="float: right;"><?=number_format($totalBayar,0,',','.')?></span></td>
               </tr>
               <?php } else { ?>
               <tr>
                  <td colspan="7" align="center"><strong>Maaf Data Tidak Ditemukan</strong></td>
               </tr>
               <?php }?>
            </tbody>
         </table>
      </div>
   </div>
</div>
<script>
function kwitansi(NoKwitansi){
    var npm = '<?=$mahasiswa->NPM?>';
    var link = 'checkID='+NoKwitansi+'&npm='+npm;
    
   window.open('<?=$baseUrl?><?=$prefix?>/kwitansi/?'+link,"_Blank");
  }
</script>