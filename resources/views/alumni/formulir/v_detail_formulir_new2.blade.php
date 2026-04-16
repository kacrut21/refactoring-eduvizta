	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="col-md-4">

					<div class="form-group">
						<label for="" class="form-label">
							<h4 class="m-0">Program Studi</h4>
						</label>
						<select name="prodi" id="prodi" class="form-control" onchange="filter()">
							<option value="">== Lihat Semua ==</option>
							<?php foreach (get_all('programstudi') as $prodi) { ?>
								<option value="<?= $prodi->ID ?>"><?= $prodi->Nama ?></option>
							<?php } ?>
						</select>
					</div>
				</div>
				<div class="col-md-4">
					<div class="form-group">
						<label for="" class="form-label">
							<h4 class="m-0">Tahun Lulus</h4>
						</label>
						<select name="tahun" id="tahun" class="form-control" onchange="filter()">
							<option value="">== Lihat Semua ==</option>

							<?php
							$tahun = $this->db->select('tahunlulus')->group_by('tahunlulus')->get('alumni_tbl_tracer_default')->result();

							foreach ($tahun as $thn) { ?>
								<option value="<?= $thn->tahunlulus ?>"><?= $thn->tahunlulus ?></option>
							<?php } ?>
						</select>
					</div>
				</div>
				<div class="col-md-4">
					<div class="form-group">
						<label class="form-label ">
							<h4 class="m-0"><?= $this->lang->line('keyword_legend'); ?></h4>
						</label>
						<input type="text" class="form-control keyword" onkeyup="filter()" placeholder="<?= $this->lang->line('keyword'); ?> ..">
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
			<div class="row mb-3">
				<div class="col-md-12">
					<div class="button-list">
						<a onclick="excel()" class="btn btn-bordered-success waves-effect  width-md waves-light"><i class="mdi mdi-download"></i> Download Excel</a>
						<a onclick="excelDikti()" class="btn btn-bordered-warning waves-effect  width-md waves-light"><i class="mdi mdi-download"></i> Download Excel Dikti</a>
						<a href="#<?= $this->uri->segment(1) ?>" class="btn btn-bordered-primary waves-effect  width-md waves-light"><i class="mdi mdi-arrow-left"></i> Kembali</a>
					</div>
				</div>
			</div>
			<div id="konten">

			</div>
		</div>
	</div>
	<script type="text/javascript">
		function filter(url) {
			if (url == null)
				url = "<?= base_url() ?>index.php/alumni_formulir/search_detail_formulirnew2";

			$.ajax({
				type: "POST",
				url: url,
				data: {
					prodi: $("#prodi").val(),
					tahun: $("#tahun").val(),
					keyword: $(".keyword").val(),
					type : '<?= $type ?>'
				},
				success: function(data) {
					$("#konten").html(data);
				}
			});
			return false;
		}
		filter();

		function excel() {
			window.open('<?= base_url() ?>index.php/alumni_formulir/new_tracer_excel2?keyword=' + $(".keyword").val() + '&prodi=' + $("#prodi").val() + '&tahun=' + $("#tahun").val() + '&type=<?= $type ?>', "_blank");
		}

		function excelDikti() {
			window.open('<?= base_url() ?>index.php/alumni_formulir/new_tracer_excel_dikti2?keyword=' + $(".keyword").val() + '&prodi=' + $("#prodi").val() + '&tahun=' + $("#tahun").val() + '&type=<?= $type ?>', "_blank");
		}
	</script>
