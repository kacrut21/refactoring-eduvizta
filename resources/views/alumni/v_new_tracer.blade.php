<div class="card">
	<div class="card-body">
		<a href="{{ url(\"/\") ?? ' }}#c_alumni" class="btn btn-danger mb-3"><i class="mdi mdi-arrow-left mr-1"></i>Kembali</a>
		<h3 class="mb-3 text-center">KUISIONER TRACER STUDY INSTITUT INFORMATIKA DAN BISNIS DARMAJAYA</h3>
		<hr>
		<div class="widget-inner">
			<h4>Data Alumni / identitas Lulusan</h4>
			<div class="row">
				<div class="col-md-12 mb-1">
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="npm">1. Nomor Pokok Mahasiswa (NPM) :</label>
								<input type="text" class="form-control" id="f1_npm" name="f1_npm" value="{{ $isian->f1_npm ?? ' }}">
							</p>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="kodept">2. Kode PT :</label>
								<input type="hidden" name="f1_kodept" value="022001">
								<input type="text" class="form-control" value="022001" disabled>
							</p>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="tahunlulus">3. Tahun Lulus :</label>
								<input type="text" class="form-control" id="f1_tahunlulus" name="f1_tahunlulus" value="{{ $isian->f1_tahunlulus ?? ' }}">
							</p>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="kodeprodi">4. Kode Prodi :</label>
								<select class="form-control" name="f1_kodeprodi">
									<option value="">-- Pilih Program Studi --</option>
									@foreach($programstudi as $keyprodi => $valprodi){?>
										<option value="{{ $valprodi->ID ?? ' }}" {{ ($valprodi->ID == $isian->f1_kodeprodi) ? 'selected':'' ?? ' }}>{{ get_field($valprodi->JenjangID,"jenjang") ?? ' }} | {{ $valprodi->Nama ?? ' }}</option>
									@endforeach
								</select>
							</p>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="name-id">5. Nama :</label>
								<input type="text" class="form-control" id="f1_nama" name="f1_nama" value="{{ $isian->f1_tahunlulus ?? ' }}">
							</p>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">6. Nomor Telepon/HP :</label>
								<input type="text" class="form-control" id="f1_no_hp" name="f1_no_hp" value="{{ $isian->f1_no_hp ?? ' }}">
							</p>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">7. Alamat Email :</label>
								<input type="text" class="form-control" id="f1_email" name="f1_email" value="{{ $isian->f1_email ?? ' }}">
							</p>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">8. NIK :</label>
								<input type="text" class="form-control" id="f1_nik" name="f1_nik" value="{{ $isian->f1_nik ?? ' }}">
							</p>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">9. NPWP :</label>
								<input type="text" class="form-control" id="f1_npwp" name="f1_npwp" value="{{ $isian->f1_npwp ?? ' }}">
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-1">
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">10. Jelaskan status Anda saat ini? (Pilihan bisa lebih dari 1) *</label>
								<div style="margin-left:20px;">
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>
													<input id="checkbekerja" type="checkbox" name="f2_statusanda[]" value="Bekerja (full time/part time)" {{ (in_array('Bekerja (full time/part time)',explode('~',$isian->f2_statusanda))) ? 'checked':'' ?? ' }} style="width:15px;">
												</td>
												<td>Bekerja (full time/part time)</td>
											</tr>
											<tr>
												<td>
													<input id="checkwiraswasta" type="checkbox" name="f2_statusanda[]" value="Wiraswasta" {{ (in_array('Wiraswasta',explode('~',$isian->f2_statusanda))) ? 'checked':'' ?? ' }} style="width:15px;">
												</td>
												<td>Wiraswasta</td>
											</tr>
											<tr>
												<td>
													<input id="checkstudylanjut" type="checkbox" name="f2_statusanda[]" value="Melanjutkan Pendidikan" {{ (in_array('Melanjutkan Pendidikan',explode('~',$isian->f2_statusanda))) ? 'checked':'' ?? ' }} style="width:15px;">
												</td>
												<td>Melanjutkan Pendidikan</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f2_statusanda[]" value="Tidak Kerja tetapi sedang mencari kerja" {{ (in_array('Tidak Kerja tetapi sedang mencari kerja',explode('~',$isian->f2_statusanda))) ? 'checked':'' ?? ' }} style="width:15px;">
												</td>
												<td>Tidak Kerja tetapi sedang mencari kerja</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f2_statusanda[]" value="Belum memungkinkan bekerja" {{ (in_array('',explode('~',$isian->f2_statusanda))) ? 'checked':'' ?? ' }} style="width:15px;">
												</td>
												<td>Belum memungkinkan bekerja</td>
											</tr>
										</tbody>
									</table>
								</div>
							</p>
						</div>
						<div class="col-md-12" id="formwiraswasta" style="display: {{ (in_array("Wiraswasta",explode("~",$isian->f2_statusanda))) ? 'block':'none' ?? ' }}; margin-left: 25px;">
							<div class="row">
								<div class="col-md-12 mb-1">
									<p>
										<label for="comment">Bila berwiraswasta, apa posisi/jabatan Anda saat ini ? :</label>
										<div style="margin-left:20px;">
											<table cellpadding="5">
												<tbody>
													<tr>
														<td>
															<input type="radio" name="f9_usaha_jabatan" value="{{ $isian->f9_usaha_jabatan ?? ' }}" value="Founder" style="width:15px;">
														</td>
														<td>Founder</td>
													</tr>
													<!-- <tr>
                                                                           <td><input type="radio" name="f9_usaha_jabatan" value="Co-Founder" style="width:15px;"></td>
                                                                           <td>Co-Founder</td>
                                                                       </tr> -->
													<tr>
														<td>
															<input type="radio" name="f9_usaha_jabatan"  value="Owner" {{ ($isian->f9_usaha_jabatan == 'Owner') ? 'checked':'' ?? ' }} style="width:15px;">
														</td>
														<td>Owner</td>
													</tr>
													<tr>
														<td>
															<input type="radio" name="f9_usaha_jabatan"  value="Staff" {{ ($isian->f9_usaha_jabatan == 'Staff') ? 'checked':'' ?? ' }} style="width:15px;">
														</td>
														<td>Staff</td>
													</tr>
													<tr>
														<td>
															<input type="radio" name="f9_usaha_jabatan"  value="Freelance" {{ ($isian->f9_usaha_jabatan == 'Freelance') ? 'checked':'' ?? ' }} style="width:15px;">
														</td>
														<td>Freelance</td>
													</tr>
													<tr>
														<td>
															<input type="radio" name="f9_usaha_jabatan"  value="Pekerja Lepas (Menghasilkan Karya seni)" {{ ($isian->f9_usaha_jabatan == 'Pekerja Lepas (Menghasilkan Karya seni)') ? 'checked':'' ?? ' }} style="width:15px;">
														</td>
														<td>Pekerja Lepas (Menghasilkan Karya seni)</td>
													</tr>
													<tr>
														<td>
															<input type="radio" name="f9_usaha_jabatan"  value="Pekerja Lepas (Konsultan atau Tenaga Ahli Independen)" {{ ($isian->f9_usaha_jabatan == 'Pekerja Lepas (Konsultan atau Tenaga Ahli Independen)') ? 'checked':'' ?? ' }} style="width:15px;">
														</td>
														<td>Pekerja Lepas (Konsultan atau Tenaga Ahli Independen)</td>
													</tr>
													<tr>
														<td>
															<input type="radio" name="f9_usaha_jabatan"  value="Lainnya, tuliskan" {{ ($isian->f9_usaha_jabatan == 'Lainnya, tuliskan') ? 'checked':'' ?? ' }} style="width:15px;">
														</td>
														<td>Lainnya, tuliskan</td>
													</tr>
												</tbody>
											</table>
											<input type="text" class="form-control" name="f9_usaha_jabatan_lainnya" id="f9_usaha_jabatan_lainnya" value="{{ $isian->f9_usaha_jabatan_lainnya ?? ' }}">
										</div>
									</p>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12 mb-1">
									<div class="row">
										<div class="col-md-12 mb-1">
											<p>
												<label for="comment">Apa nama usaha Anda? *</label>
												<input type="text" class="form-control" id="f5_usaha_namausaha" name="f5_usaha_namausaha" {{ $isian->f5_usaha_namausaha ?? ' }}>
											</p>
										</div>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12 mb-1">
									<div class="row">
										<div class="col-md-12 mb-1">
											<p>
												<label for="kodeprodi">Dimana lokasi usaha Anda?</label>
												<div class="row">
													<div class="col-md-6">
														<select class="form-control" name="f6_usaha_propinsi" data-required="true" data-alert="Provinsi">
															<option value="">-- Pilih Propinsi --</option>
															@foreach($propinsi as $keyprop => $valprop){?>
																<option value="{{ $valprop->Kode_Propinsi ?? ' }}" {{ ($isian->f6_usaha_propinsi == $valprop->Kode_Propinsi) ? 'selected':'' ?? ' }}>{{ $valprop->Propinsi ?? ' }}</option>
															@endforeach
														</select>
													</div>
													<div class="col-md-6">
														<select class="form-control" name="f6_usaha_kota" id="kota_usaha" data-required="true" data-alert="Kota" style="width:100%">
															<option value="">-- Pilih --</option>
															@if(!empty($isian->f6_usaha_propinsi)){?>
															@foreach(get_wilayah($isian->f6_usaha_propinsi,"02") as $valkota){?>
															<option value="{{ $valkota->Kode_Kota ?? ' }}" {{ $valkota->Kode_Kota == $isian->f6_usaha_kota ? 'selected':'' ?? ' }}>{{ $valkota->Kota ?? ' }}</option>
															@endforeach
															@endforeach
														</select>
													</div>
												</div>
											</p>
										</div>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12 mb-1">
									<div class="row">
										<div class="col-md-12 mb-1">
											<p>
												<label for="comment">Alamat lengkap tempat Anda berwirausaha?</label>
												<input type="text" class="form-control" id="f7_usaha_alamatlengkap" value="{{ $isian->f7_usaha_alamatlengkap ?? ' }}" name="f7_usaha_alamatlengkap"> <small>(Mohon tulis nomor telepon usaha ) </small>
											</p>
										</div>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12 mb-1">
									<div class="row">
										<div class="col-md-12 mb-1">
											<p>
												<label for="comment">Apa tingkat tempat usaha Anda?</label>
												<select class="form-control" name="f10_usaha_tingkat">
													<option value="">-- Pilih --</option>
													<option {{ $isian->f10_usaha_tingkat == 'Berwirausaha Lokal Berizin' ? 'selected':'' ?? ' }} value="Berwirausaha Lokal Berizin">Berwirausaha Lokal Berizin</option>
													<option {{ $isian->f10_usaha_tingkat == 'Berwirausaha Lokal Tidak Berizin' ? 'selected':'' ?? ' }} value="Berwirausaha Lokal Tidak Berizin">Berwirausaha Lokal Tidak Berizin</option>
													<option {{ $isian->f10_usaha_tingkat == 'Berwirausaha Wilayah Berizin' ? 'selected':'' ?? ' }} value="Berwirausaha Wilayah Berizin">Berwirausaha Wilayah Berizin</option>
													<option {{ $isian->f10_usaha_tingkat == 'Berwirausaha Nasional berizin' ? 'selected':'' ?? ' }} value="Berwirausaha Nasional berizin">Berwirausaha Nasional berizin</option>
												</select>
											</p>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-12" id="formbekerja" style="display: {{ (in_array("Bekerja (full time/part time)",explode("~",$isian->f2_statusanda))) ? 'block':'none' ?? ' }}; margin-left: 25px;">
							<div class="row">
								<div class="col-md-12 mb-1">
									<p>
										<label for="comment">Bila bekerja, apa posisi/jabatan Anda saat ini ? :</label>
										<div style="margin-left:20px;">
											<table cellpadding="5">
												<tbody>
													<tr>
														<td>
															<input type="radio" name="f9_bekerja_jabatan" value="Founder" {{ ($isian->f9_bekerja_jabatan == 'Founder') ? 'checked':'' ?? ' }} style="width:15px;">
														</td>
														<td>Founder</td>
													</tr>
													<!-- <tr>
                                                                           <td><input type="radio" name="f9_bekerja_jabatan" value="Co-Founder" style="width:15px;"></td>
                                                                           <td>Co-Founder</td>
                                                                       </tr> -->
													<tr>
														<td>
															<input type="radio" name="f9_bekerja_jabatan" value="Owner" {{ ($isian->f9_bekerja_jabatan == 'Owner') ? 'checked':'' ?? ' }} style="width:15px;">
														</td>
														<td>Owner</td>
													</tr>
													<tr>
														<td>
															<input type="radio" name="f9_bekerja_jabatan" value="Staff" {{ ($isian->f9_bekerja_jabatan == 'Staff') ? 'checked':'' ?? ' }} style="width:15px;">
														</td>
														<td>Staff</td>
													</tr>
													<tr>
														<td>
															<input type="radio" name="f9_bekerja_jabatan" value="Freelance" {{ ($isian->f9_bekerja_jabatan == 'Freelance') ? 'checked':'' ?? ' }} style="width:15px;">
														</td>
														<td>Freelance</td>
													</tr>
													<tr>
														<td>
															<input type="radio" name="f9_bekerja_jabatan" value="Pekerja Lepas (Menghasilkan Karya seni)" {{ ($isian->f9_bekerja_jabatan == 'Pekerja Lepas (Menghasilkan Karya seni)') ? 'checked':'' ?? ' }} style="width:15px;">
														</td>
														<td>Pekerja Lepas (Menghasilkan Karya seni)</td>
													</tr>
													<tr>
														<td>
															<input type="radio" name="f9_bekerja_jabatan" value="Pekerja Lepas (Konsultan atau Tenaga Ahli Independen)" {{ ($isian->f9_bekerja_jabatan == 'Pekerja Lepas (Konsultan atau Tenaga Ahli Independen)') ? 'checked':'' ?? ' }} style="width:15px;">
														</td>
														<td>Pekerja Lepas (Konsultan atau Tenaga Ahli Independen)</td>
													</tr>
													<tr>
														<td>
															<input type="radio" name="f9_bekerja_jabatan" value="Lainnya, tuliskan" {{ ($isian->f9_bekerja_jabatan == 'Lainnya, tuliskan') ? 'checked':'' ?? ' }} style="width:15px;">
														</td>
														<td>Lainnya, tuliskan</td>
													</tr>
												</tbody>
											</table>
											<input type="text" class="form-control" name="f9_bekerja_jabatan_lainnya" id="f9_bekerja_jabatan_lainnya">
										</div>
									</p>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12 mb-1">
									<div class="row">
										<div class="col-md-12 mb-1">
											<p>
												<label for="comment">Apa nama perusahaan/kantor tempat Anda bekerja? *</label>
												<input type="text" class="form-control" id="f5_bekerja_namaperusahaan" value="{{ $isian->f5_bekerja_namaperusahaan ?? ' }}" name="f5_bekerja_namaperusahaan">
											</p>
										</div>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12 mb-1">
									<div class="row">
										<div class="col-md-12 mb-1">
											<p>
												<label for="kodeprodi">Dimana lokasi tempat Anda Bekerja?</label>
												<div class="row">
													<div class="col-md-6">
														<select class="form-control" name="f6_bekerja_propinsi" data-required="true" data-alert="Provinsi">
															@foreach($propinsi as $keyprop => $valprop){?>
																<option value="{{ $valprop->Kode_Propinsi ?? ' }}" {{ ($isian->f6_bekerja_propinsi == $valprop->Kode_Propinsi) ? 'selected':'' ?? ' }}>{{ $valprop->Propinsi ?? ' }}</option>
															@endforeach
														</select>
													</div>
													<div class="col-md-6">
														<select class="form-control" name="f6_bekerja_kota" id="kota" data-required="true" data-alert="Kota" style="width:100%">
															@if(!empty($isian->f6_bekerja_propinsi)){?>
															@foreach(get_wilayah($isian->f6_bekerja_propinsi,"02") as $valkota){?>
															<option value="{{ $valkota->Kode_Kota ?? ' }}" {{ $valkota->Kode_Kota == $isian->f6_bekerja_kota ? 'selected':'' ?? ' }}>{{ $valkota->Kota ?? ' }}</option>
															@endforeach
															@endforeach
														</select>
													</div>
												</div>
											</p>
										</div>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12 mb-1">
									<div class="row">
										<div class="col-md-12 mb-1">
											<p>
												<label for="comment">Alamat lengkap perusahaan tempat Anda bekerja?</label>
												<input type="text" class="form-control" id="f7_bekerja_alamatlengkap" value="{{ $isian->f7_bekerja_alamatlengkap ?? ' }}" name="f7_bekerja_alamatlengkap"> <small>(Mohon tulis nomor telepon kantor )</small>
											</p>
										</div>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12 mb-1">
									<div class="row">
										<div class="col-md-12 mb-1">
											<p>
												<label for="comment">Apa tingkat tempat kerja Anda?</label>
												<select class="form-control" name="f10_bekerja_tingkat">
													<option value="">-- Pilih --</option>
													<option {{ $isian->f10_bekerja_tingkat == 'Perusahaan lokal' ? 'selected':''; ?? ' }} value="Perusahaan lokal">Perusahaan lokal</option>
													<option {{ $isian->f10_bekerja_tingkat == 'Perusahaan Wilayah' ? 'selected':''; ?? ' }} value="Perusahaan Wilayah">Perusahaan Wilayah</option>
													<option {{ $isian->f10_bekerja_tingkat == 'Perusahaan Nasional' ? 'selected':''; ?? ' }} value="Perusahaan Nasional">Perusahaan Nasional</option>
													<option {{ $isian->f10_bekerja_tingkat == 'Perusahaan Multinasional / Internasional' ? 'selected':''; ?? ' }} value="Perusahaan Multinasional / Internasional">Perusahaan Multinasional / Internasional</option>
												</select>
											</p>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-12" id="formstudylanjut" style="display: {{ (in_array("Melanjutkan Pendidikan",explode("~",$isian->f2_statusanda))) ? 'block':'none' ?? ' }}; margin-left: 25px;">
							<p>
								<label for="comment">Pertanyaan studi lanjut :</label>
								<div class="row">
									<div class="col-md-3">
										<p>
											<label for="comment">Sumber Biaya :</label>
											<div style="margin-left:20px;">
												<table cellpadding="5">
													<tbody>
														<tr>
															<td>
																<input type="radio" name="f25_sumberbiaya" {{ $isian->f25_sumberbiaya == 'Biaya Sendiri' ? 'checked':'' ?? ' }} value="Biaya Sendiri" style="width:15px;">
															</td>
															<td>Biaya Sendiri</td>
														</tr>
														<tr>
															<td>
																<input type="radio" name="f25_sumberbiaya" {{ $isian->f25_sumberbiaya == 'Beasiswa' ? 'checked':'' ?? ' }} value="Beasiswa" style="width:15px;">
															</td>
															<td>Beasiswa</td>
														</tr>
													</tbody>
												</table>
											</div>
										</p>
									</div>
									<div class="col-md-3">
										<label for="comment">Perguruan Tinggi :</label>
										<input type="text" class="form-control" id="f25_perguruantinggi" value="{{ $isian->f25_perguruantinggi ?? ' }}" name="f25_perguruantinggi">
									</div>
									<div class="col-md-3">
										<label for="comment">Program Studi :</label>
										<input type="text" class="form-control" name="f25_programstudi" value="{{ $isian->f25_programstudi ?? ' }}">
									</div>
									<div class="col-md-3">
										<label for="comment">Tanggal Masuk :</label>
										<input type="date" id="f25_tanggalmasuk" name="f25_tanggalmasuk" value="{{ $isian->f25_tanggalmasuk ?? ' }}">
									</div>
								</div>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-1">
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">11. Apakah anda telah mendapatkan pekerjaan
									<=6 bulan / termasuk bekerja sebelum lulus ? *</label>
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>
													<input type="radio" name="f3_mendapatkanpekerjaan" {{ ($isian->f3_mendapatkanpekerjaan == 'Ya') ? 'checked':'' ?? ' }} value="Ya" style="width:15px;" required>
												</td>
												<td>Ya</td>
											</tr>
										</tbody>
									</table>
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>Dalam berapa bulan anda mendapatkan pekerjaan ?</td>
												<td>
													<input type="text" class="form-control" id="f3_mendapatkan_bulan" value="{{ $isian->f3_mendapatkan_bulan ?? ' }}" name="f3_mendapatkan_bulan">
												</td>
											</tr>
										</tbody>
									</table>
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>
													<input type="radio" name="f3_mendapatkanpekerjaan" value="Tidak" {{ ($isian->f3_mendapatkanpekerjaan == 'Tidak') ? 'checked':'' ?? ' }} style="width:15px;" required>
												</td>
												<td>Tidak</td>
											</tr>
										</tbody>
									</table>
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>Dalam berapa bulan anda mendapatkan pekerjaan ?</td>
												<td>
													<input type="text" class="form-control" id="f3_tidakmendapatkan_bulan" value="{{ $isian->f3_tidakmendapatkan_bulan ?? ' }}" name="f3_tidakmendapatkan_bulan">
												</td>
											</tr>
										</tbody>
									</table>
								</label>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-1">
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">12. Berapa rata-rata pendapatan anda per bulan ? (take home pay) *</label>
								<input type="text" class="form-control" id="f4_mendapatkan_pendapatan" name="f4_mendapatkan_pendapatan" value="{{ $isian->f4_mendapatkan_pendapatan ?? ' }}" required>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-1">
					<div class="row" id="skippertanyaanf17">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">13. Apa jenis perusahaan/instansi/institusi tempat anda bekerja sekarang?</label>
								<div style="margin-left:20px;">
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>
													<input type="radio" name="f8_jenisperusahaan" {{ ($isian->f8_jenisperusahaan == 'Instansi pemerintah') ? 'checked':'' ?? ' }} value="Instansi pemerintah" style="width:15px;">
												</td>
												<td>Instansi pemerintah</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f8_jenisperusahaan" {{ ($isian->f8_jenisperusahaan == 'BUMN') ? 'checked':'' ?? ' }} value="BUMN" style="width:15px;">
												</td>
												<td>BUMN</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f8_jenisperusahaan" {{ ($isian->f8_jenisperusahaan == 'BUMD') ? 'checked':'' ?? ' }} value="BUMD" style="width:15px;">
												</td>
												<td>BUMD</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f8_jenisperusahaan" {{ ($isian->f8_jenisperusahaan == 'Institusi/Organisasi Multilateral') ? 'checked':'' ?? ' }} value="Institusi/Organisasi Multilateral" style="width:15px;">
												</td>
												<td>Institusi/Organisasi Multilateral</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f8_jenisperusahaan" {{ ($isian->f8_jenisperusahaan == 'Organisasi non-profit/Lembaga Swadaya Masyarakat') ? 'checked':'' ?? ' }} value="Organisasi non-profit/Lembaga Swadaya Masyarakat" style="width:15px;">
												</td>
												<td>Organisasi non-profit/Lembaga Swadaya Masyarakat</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f8_jenisperusahaan" {{ ($isian->f8_jenisperusahaan == 'Perusahaan swasta') ? 'checked':'' ?? ' }} value="Perusahaan swasta" style="width:15px;">
												</td>
												<td>Perusahaan swasta</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f8_jenisperusahaan" {{ ($isian->f8_jenisperusahaan == 'Wiraswasta/perusahaan sendiri') ? 'checked':'' ?? ' }} value="Wiraswasta/perusahaan sendiri" style="width:15px;">
												</td>
												<td>Wiraswasta/perusahaan sendiri</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f8_jenisperusahaan" {{ ($isian->f8_jenisperusahaan == 'Lainnya') ? 'checked':'' ?? ' }} value="Lainnya" style="width:15px;">
												</td>
												<td>Lainnya, tuliskan:</td>
											</tr>
										</tbody>
									</table>
									<input type="text" class="form-control" name="f8_jenisperusahaanlainnya" value="{{ $isian->f8_jenisperusahaanlainnya ?? ' }}" id="f8_jenisperusahaanlainnya">
								</div>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-1">
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">14. Bergerak dibidang apa pekerjaan Anda saat ini?</label>
								<div style="margin-left:20px;">
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>
													<input type="radio" name="f11_bidangkerja" {{ ($isian->f11_bidangkerja == 'Perbankan') ? 'checked':'' ?? ' }} value="Perbankan" style="width:15px;">
												</td>
												<td>Perbankan</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f11_bidangkerja" {{ ($isian->f11_bidangkerja == 'Pendidikan') ? 'checked':'' ?? ' }} value="Pendidikan" style="width:15px;">
												</td>
												<td>Pendidikan</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f11_bidangkerja" {{ ($isian->f11_bidangkerja == 'Media Massa') ? 'checked':'' ?? ' }} value="Media Massa" style="width:15px;">
												</td>
												<td>Media Massa</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f11_bidangkerja" {{ ($isian->f11_bidangkerja == 'Telekomunikasi') ? 'checked':'' ?? ' }} value="Telekomunikasi" style="width:15px;">
												</td>
												<td>Telekomunikasi</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f11_bidangkerja" {{ ($isian->f11_bidangkerja == 'Energi dan Pertambangan') ? 'checked':'' ?? ' }} value="Energi dan Pertambangan" style="width:15px;">
												</td>
												<td>Energi dan Pertambangan</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f11_bidangkerja" {{ ($isian->f11_bidangkerja == 'Seni Kreatif dan Desain<') ? 'checked':'' ?? ' }} value="Seni Kreatif dan Desain<" style="width:15px;">
												</td>
												<td>Seni Kreatif dan Desain</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f11_bidangkerja" {{ ($isian->f11_bidangkerja == 'Hukum dan HAM') ? 'checked':'' ?? ' }} value="Hukum dan HAM" style="width:15px;">
												</td>
												<td>Hukum dan HAM</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f11_bidangkerja" {{ ($isian->f11_bidangkerja == 'Pariwisata') ? 'checked':'' ?? ' }} value="Pariwisata" style="width:15px;">
												</td>
												<td>Pariwisata</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f11_bidangkerja" {{ ($isian->f11_bidangkerja == 'Kesehatan') ? 'checked':'' ?? ' }} value="Kesehatan" style="width:15px;">
												</td>
												<td>Kesehatan</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f11_bidangkerja" {{ ($isian->f11_bidangkerja == 'Transportasi') ? 'checked':'' ?? ' }} value="Transportasi" style="width:15px;">
												</td>
												<td>Transportasi</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f11_bidangkerja" {{ ($isian->f11_bidangkerja == 'Otomotif') ? 'checked':'' ?? ' }} value="Otomotif" style="width:15px;">
												</td>
												<td>Otomotif</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f11_bidangkerja" {{ ($isian->f11_bidangkerja == 'Manufaktur') ? 'checked':'' ?? ' }} value="Manufaktur" style="width:15px;">
												</td>
												<td>Manufaktur</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f11_bidangkerja" {{ ($isian->f11_bidangkerja == 'Pertanian/perkebunan/kehutanan') ? 'checked':'' ?? ' }} value="Pertanian/perkebunan/kehutanan" style="width:15px;">
												</td>
												<td>Pertanian/perkebunan/kehutanan</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f11_bidangkerja" {{ ($isian->f11_bidangkerja == 'Konstruksi') ? 'checked':'' ?? ' }} value="Konstruksi" style="width:15px;">
												</td>
												<td>Konstruksi</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f11_bidangkerja" {{ ($isian->f11_bidangkerja == 'Lainnya') ? 'checked':'' ?? ' }} value="Lainnya" style="width:15px;">
												</td>
												<td>Lainnya</td>
											</tr>
										</tbody>
									</table>
									<input type="text" class="form-control" name="f11_bidangkerjalainnya" value="{{ $isian->f11_bidangkerjalainnya ?? ' }}" id="f11_bidangkerjalainnya">
								</div>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-1">
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">15. Apa tanggapan positif Anda terhadap pekerjaan saat ini?</label>
								<div style="margin-left:20px;">
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>
													<input type="radio" name="f12_tanggapanpositifkerja" {{ ($isian->f12_tanggapanpositifkerja == 'Pengembangan diri') ? 'checked':'' ?? ' }} value="Pengembangan diri" style="width:15px;">
												</td>
												<td>Pengembangan diri</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f12_tanggapanpositifkerja" {{ ($isian->f12_tanggapanpositifkerja == 'Sesuai minat') ? 'checked':'' ?? ' }} value="Sesuai minat" style="width:15px;">
												</td>
												<td>Sesuai minat</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f12_tanggapanpositifkerja" {{ ($isian->f12_tanggapanpositifkerja == 'Menyenangkan') ? 'checked':'' ?? ' }} value="Menyenangkan" style="width:15px;">
												</td>
												<td>Menyenangkan</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f12_tanggapanpositifkerja" {{ ($isian->f12_tanggapanpositifkerja == 'Lingkungan kerja kondusif') ? 'checked':'' ?? ' }} value="Lingkungan kerja kondusif" style="width:15px;">
												</td>
												<td>Lingkungan kerja kondusif</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f12_tanggapanpositifkerja" {{ ($isian->f12_tanggapanpositifkerja == 'Gaji/Income memuaskan') ? 'checked':'' ?? ' }} value="Gaji/Income memuaskan" style="width:15px;">
												</td>
												<td>Gaji/Income memuaskan</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f12_tanggapanpositifkerja" {{ ($isian->f12_tanggapanpositifkerja == 'Sesuai dengan yang diharapkan') ? 'checked':'' ?? ' }} value="Sesuai dengan yang diharapkan" style="width:15px;">
												</td>
												<td>Sesuai dengan yang diharapkan</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f12_tanggapanpositifkerja" {{ ($isian->f12_tanggapanpositifkerja == 'Lokasi dekat dengan rumah') ? 'checked':'' ?? ' }} value="Lokasi dekat dengan rumah" style="width:15px;">
												</td>
												<td>Lokasi dekat dengan rumah</td>
											</tr>
										</tbody>
									</table>
								</div>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-1">
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">16. Apa tanggapan negatif Anda terhadap pekerjaan saat ini?</label>
								<div style="margin-left:20px;">
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>
													<input type="radio" name="f13_tanggapannegatifkerja" {{ ($isian->f13_tanggapannegatifkerja == 'Gaji/income kurang memuaskan') ? 'checked':'' ?? ' }} value="Gaji/income kurang memuaskan" style="width:15px;">
												</td>
												<td>Gaji/income kurang memuaskan</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f13_tanggapannegatifkerja" {{ ($isian->f13_tanggapannegatifkerja == 'Lingkungan Kerja tidak kondusif (pekerjaan terlalu padat, dll)') ? 'checked':'' ?? ' }} value="Lingkungan Kerja tidak kondusif (pekerjaan terlalu padat, dll)" style="width:15px;">
												</td>
												<td>Lingkungan Kerja tidak kondusif (pekerjaan terlalu padat, dll)</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f13_tanggapannegatifkerja" {{ ($isian->f13_tanggapannegatifkerja == 'Tidak sesuai dengan yang diharapkan') ? 'checked':'' ?? ' }} value="Tidak sesuai dengan yang diharapkan" style="width:15px;">
												</td>
												<td>Tidak sesuai dengan yang diharapkan</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f13_tanggapannegatifkerja" {{ ($isian->f13_tanggapannegatifkerja == 'Tidak sesuai dengan minat') ? 'checked':'' ?? ' }} value="Tidak sesuai dengan minat" style="width:15px;">
												</td>
												<td>Tidak sesuai dengan minat</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f13_tanggapannegatifkerja" {{ ($isian->f13_tanggapannegatifkerja == 'Kesempatan belajar sangat kecil') ? 'checked':'' ?? ' }} value="Kesempatan belajar sangat kecil" style="width:15px;">
												</td>
												<td>Kesempatan belajar sangat kecil</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f13_tanggapannegatifkerja" {{ ($isian->f13_tanggapannegatifkerja == 'Alasan lokasi') ? 'checked':'' ?? ' }} value="Alasan lokasi" style="width:15px;">
												</td>
												<td>Alasan lokasi</td>
											</tr>
										</tbody>
									</table>
								</div>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-1">
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">17. Kapan anda mulai mencari pekerjaan? Mohon pekerjaan sambilan tidak dimasukkan</label>
								<table cellpadding="5">
									<tbody>
										<tr>
											<td>
												<input type="radio" name="f14_kirakiramulaipek" {{ ($isian->f14_kirakiramulaipek == 'Sebelum Lulus') ? 'checked':'' ?? ' }} value="Sebelum Lulus" style="width:15px;" class="kirakiramulaipek">
											</td>
											<td>Kira-kira</td>
											<td>
												<input type="text" class="form-control" id="f14_waktusebelumlulus" value="{{ $isian->f14_waktusebelumlulus ?? ' }}" name="f14_waktusebelumlulus">
											</td>
											<td>bulan sebelum lulus</td>
										</tr>
										<tr>
											<td>
												<input type="radio" name="f14_kirakiramulaipek" {{ ($isian->f14_kirakiramulaipek == 'Sesudah Lulus') ? 'checked':'' ?? ' }} value="Sesudah Lulus" style="width:15px;" class="kirakiramulaipek">
											</td>
											<td>Kira-kira</td>
											<td>
												<input type="text" class="form-control" id="f14_waktusesudahlulus" value="{{ $isian->f14_waktusesudahlulus ?? ' }}" name="f14_waktusesudahlulus">
											</td>
											<td>bulan setelah lulus</td>
										</tr>
									</tbody>
								</table>
								<table cellpadding="5">
									<tbody>
										<tr>
											<td>
												<input type="radio" name="f14_kirakiramulaipek" value="Saya tidak mencari kerja" {{ ($isian->f14_kirakiramulaipek == 'Saya tidak mencari kerja') ? 'checked':'' ?? ' }} style="width:15px;" class="kirakiramulaipek">
											</td>
											<td>Saya tidak mencari kerja <i>(Langsung ke pertanyaan f20)</i>
											</td>
										</tr>
									</tbody>
								</table>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-1">
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">18. Bagaimana anda mencari pekerjaan tersebut? <i>Jawaban bisa lebih dari satu</i>
								</label>
								<div style="margin-left:20px;">
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>
													<input type="checkbox" name="f15_mencaripekerjaan[]" {{ (in_array('Melalui iklan di koran/majalah, brosur',explode('~',$isian->f15_mencaripekerjaan))) ? 'checked':'' ?? ' }} value="Melalui iklan di koran/majalah, brosur" style="width:15px;">
												</td>
												<td>Melalui iklan di koran/majalah, brosur</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f15_mencaripekerjaan[]" {{ (in_array('Melamar ke perusahaan tanpa mengetahui lowongan yang ada',explode('~',$isian->f15_mencaripekerjaan))) ? 'checked':'' ?? ' }} value="Melamar ke perusahaan tanpa mengetahui lowongan yang ada" style="width:15px;">
												</td>
												<td>Melamar ke perusahaan tanpa mengetahui lowongan yang ada</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f15_mencaripekerjaan[]" {{ (in_array('Pergi ke bursa/pameran kerja',explode('~',$isian->f15_mencaripekerjaan))) ? 'checked':'' ?? ' }} value="Pergi ke bursa/pameran kerja" style="width:15px;">
												</td>
												<td>Pergi ke bursa/pameran kerja</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f15_mencaripekerjaan[]" {{ (in_array('Mencari lewat internet/iklan online/milis',explode('~',$isian->f15_mencaripekerjaan))) ? 'checked':'' ?? ' }} value="Mencari lewat internet/iklan online/milis" style="width:15px;">
												</td>
												<td>Mencari lewat internet/iklan online/milis</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f15_mencaripekerjaan[]" {{ (in_array('Dihubungi oleh perusahaan',explode('~',$isian->f15_mencaripekerjaan))) ? 'checked':'' ?? ' }} value="Dihubungi oleh perusahaan" style="width:15px;">
												</td>
												<td>Dihubungi oleh perusahaan</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f15_mencaripekerjaan[]" {{ (in_array('Menghubungi Kemenakertrans',explode('~',$isian->f15_mencaripekerjaan))) ? 'checked':'' ?? ' }} value="Menghubungi Kemenakertrans" style="width:15px;">
												</td>
												<td>Menghubungi Kemenakertrans</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f15_mencaripekerjaan[]" {{ (in_array('Menghubungi agen tenaga kerja komersial/swasta',explode('~',$isian->f15_mencaripekerjaan))) ? 'checked':'' ?? ' }} value="Menghubungi agen tenaga kerja komersial/swasta" style="width:15px;">
												</td>
												<td>Menghubungi agen tenaga kerja komersial/swasta</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f15_mencaripekerjaan[]" {{ (in_array('Memperoleh informasi dari pusat/kantor pengembangan karir fakultas/universitas',explode('~',$isian->f15_mencaripekerjaan))) ? 'checked':'' ?? ' }} value="Memperoleh informasi dari pusat/kantor pengembangan karir fakultas/universitas" style="width:15px;">
												</td>
												<td>Memperoleh informasi dari pusat/kantor pengembangan karir fakultas/universitas</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f15_mencaripekerjaan[]" {{ (in_array('Menghubungi kantor kemahasiswaan/hubungan alumni',explode('~',$isian->f15_mencaripekerjaan))) ? 'checked':'' ?? ' }} value="Menghubungi kantor kemahasiswaan/hubungan alumni" style="width:15px;">
												</td>
												<td>Menghubungi kantor kemahasiswaan/hubungan alumni</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f15_mencaripekerjaan[]" {{ (in_array('Membangun jejaring (network) sejak masih kuliah',explode('~',$isian->f15_mencaripekerjaan))) ? 'checked':'' ?? ' }} value="Membangun jejaring (network) sejak masih kuliah" style="width:15px;">
												</td>
												<td>Membangun jejaring (network) sejak masih kuliah</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f15_mencaripekerjaan[]" {{ (in_array('Melalui relasi (misalnya dosen, orang tua, saudara, teman, dll',explode('~',$isian->f15_mencaripekerjaan))) ? 'checked':'' ?? ' }} value="Melalui relasi (misalnya dosen, orang tua, saudara, teman, dll" style="width:15px;">
												</td>
												<td>Melalui relasi (misalnya dosen, orang tua, saudara, teman, dll</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f15_mencaripekerjaan[]" {{ (in_array('Membangun bisnis sendiri',explode('~',$isian->f15_mencaripekerjaan))) ? 'checked':'' ?? ' }} value="Membangun bisnis sendiri" style="width:15px;">
												</td>
												<td>Membangun bisnis sendiri</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f15_mencaripekerjaan[]" {{ (in_array('Melalui penempatan kerja atau magang',explode('~',$isian->f15_mencaripekerjaan))) ? 'checked':'' ?? ' }} value="Melalui penempatan kerja atau magang" style="width:15px;">
												</td>
												<td>Melalui penempatan kerja atau magang</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f15_mencaripekerjaan[]" {{ (in_array('Bekerja di tempat yang sama dengan tempat kerja semasa kuliah',explode('~',$isian->f15_mencaripekerjaan))) ? 'checked':'' ?? ' }} value="Bekerja di tempat yang sama dengan tempat kerja semasa kuliah" style="width:15px;">
												</td>
												<td>Bekerja di tempat yang sama dengan tempat kerja semasa kuliah</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f15_mencaripekerjaan[]" {{ (in_array('Lainnya',explode('~',$isian->f15_mencaripekerjaan))) ? 'checked':'' ?? ' }} value="Lainnya" style="width:15px;">
												</td>
												<td>Lainnya</td>
											</tr>
										</tbody>
									</table>
									<input type="text" class="form-control" name="f15_mencaripekerjaanlainnya" value="{{ $isian->f15_mencaripekerjaanlainnya ?? ' }}" id="f15_mencaripekerjaanlainnya">
								</div>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-1">
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">19. Berapa perusahaan/instansi/institusi yang sudah anda lamar (lewat surat atau e-mail) sebelum anda memeroleh pekerjaan pertama?</label>
								<table cellpadding="5">
									<tbody>
										<tr>
											<td>
												<input type="text" class="form-control" id="f16_sudahmelamarperusahaan" value="{{ $isian->f16_sudahmelamarperusahaan ?? ' }}" name="f16_sudahmelamarperusahaan">
											</td>
											<td>perusahaan/instansi/institusi</td>
										</tr>
									</tbody>
								</table>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-1">
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">20. Berapa banyak perusahaan/instansi/institusi yang merespons lamaran anda?</label>
								<table cellpadding="5">
									<tbody>
										<tr>
											<td>
												<input type="text" class="form-control" id="f17_meresponsperusahaan" value="{{ $isian->f17_meresponsperusahaan ?? ' }}" name="f17_meresponsperusahaan">
											</td>
											<td>perusahaan/instansi/institusi</td>
										</tr>
									</tbody>
								</table>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-1">
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">21. Berapa banyak perusahaan/instansi/institusi yang mengundang anda untuk wawancara?</label>
								<table cellpadding="5">
									<tbody>
										<tr>
											<td>
												<input type="text" class="form-control" id="f18_wawancaraperusahaan" value="{{ $isian->f18_wawancaraperusahaan ?? ' }}" name="f18_wawancaraperusahaan">
											</td>
											<td>perusahaan/instansi/institusi</td>
										</tr>
									</tbody>
								</table>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-1">
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">22. Apakah anda aktif mencari pekerjaan dalam 4 minggu terakhir? Pilihlah Satu Jawaban.</label>
								<div style="margin-left:20px;">
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>
													<input type="radio" name="f19_aktifcarikerja" {{ ($isian->f19_aktifcarikerja == 'Tidak') ? 'checked':'' ?? ' }} value="Tidak" style="width:15px;">
												</td>
												<td>Tidak</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f19_aktifcarikerja" {{ ($isian->f19_aktifcarikerja == 'Tidak, tapi saya sedang menunggu hasil lamaran kerja') ? 'checked':'' ?? ' }} value="Tidak, tapi saya sedang menunggu hasil lamaran kerja" style="width:15px;">
												</td>
												<td>Tidak, tapi saya sedang menunggu hasil lamaran kerja</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f19_aktifcarikerja" {{ ($isian->f19_aktifcarikerja == 'Ya, saya akan mulai bekerja dalam 2 minggu ke depan') ? 'checked':'' ?? ' }} value="Ya, saya akan mulai bekerja dalam 2 minggu ke depan" style="width:15px;">
												</td>
												<td>Ya, saya akan mulai bekerja dalam 2 minggu ke depan</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f19_aktifcarikerja" {{ ($isian->f19_aktifcarikerja == 'Ya, tapi saya belum pasti akan bekerja dalam 2 minggu ke depan') ? 'checked':'' ?? ' }} value="Ya, tapi saya belum pasti akan bekerja dalam 2 minggu ke depan" style="width:15px;">
												</td>
												<td>Ya, tapi saya belum pasti akan bekerja dalam 2 minggu ke depan</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f19_aktifcarikerja" {{ ($isian->f19_aktifcarikerja == 'Lainnya') ? 'checked':'' ?? ' }} value="Lainnya" style="width:15px;">
												</td>
												<td>Lainnya</td>
											</tr>
										</tbody>
									</table>
									<input type="text" class="form-control" name="f19_aktifcarikerjalainnya" value="{{ $isian->f19_aktifcarikerjalainnya ?? ' }}" id="f19_aktifcarikerjalainnya">
								</div>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-1">
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">23. Jika menurut anda pekerjaan anda saat ini tidak sesuai dengan pendidikan anda, mengapa anda mengambilnya? <i>Jawaban bisa lebih dari satu</i>
								</label>
								<div style="margin-left:20px;">
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>
													<input type="checkbox" name="f20_pekerjaantidaksesuai[]" {{ ($isian->f20_pekerjaantidaksesuai == 'Pertanyaan tidak sesuai; pekerjaan saya sekarang sudah sesuai dengan pendidikan saya.') ? 'checked':'' ?? ' }} value="Pertanyaan tidak sesuai; pekerjaan saya sekarang sudah sesuai dengan pendidikan saya." style="width:15px;">
												</td>
												<td>Pertanyaan tidak sesuai; pekerjaan saya sekarang sudah sesuai dengan pendidikan saya.</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f20_pekerjaantidaksesuai[]" {{ ($isian->f20_pekerjaantidaksesuai == 'Saya belum mendapatkan pekerjaan yang lebih sesuai.') ? 'checked':'' ?? ' }} value="Saya belum mendapatkan pekerjaan yang lebih sesuai." style="width:15px;">
												</td>
												<td>Saya belum mendapatkan pekerjaan yang lebih sesuai.</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f20_pekerjaantidaksesuai[]" {{ ($isian->f20_pekerjaantidaksesuai == 'Di pekerjaan ini saya memeroleh prospek karir yang baik.') ? 'checked':'' ?? ' }} value="Di pekerjaan ini saya memeroleh prospek karir yang baik." style="width:15px;">
												</td>
												<td>Di pekerjaan ini saya memeroleh prospek karir yang baik.</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f20_pekerjaantidaksesuai[]" {{ ($isian->f20_pekerjaantidaksesuai == 'Saya lebih suka bekerja di area pekerjaan yang tidak ada hubungannya dengan pendidikan saya.') ? 'checked':'' ?? ' }} value="Saya lebih suka bekerja di area pekerjaan yang tidak ada hubungannya dengan pendidikan saya." style="width:15px;">
												</td>
												<td>Saya lebih suka bekerja di area pekerjaan yang tidak ada hubungannya dengan pendidikan saya.</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f20_pekerjaantidaksesuai[]" {{ ($isian->f20_pekerjaantidaksesuai == 'Saya dipromosikan ke posisi yang kurang berhubungan dengan pendidikan saya dibanding posisi sebelumnya.') ? 'checked':'' ?? ' }} value="Saya dipromosikan ke posisi yang kurang berhubungan dengan pendidikan saya dibanding posisi sebelumnya." style="width:15px;">
												</td>
												<td>Saya dipromosikan ke posisi yang kurang berhubungan dengan pendidikan saya dibanding posisi sebelumnya.</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f20_pekerjaantidaksesuai[]" {{ ($isian->f20_pekerjaantidaksesuai == 'Saya dapat memeroleh pendapatan yang lebih tinggi di pekerjaan ini.') ? 'checked':'' ?? ' }} value="Saya dapat memeroleh pendapatan yang lebih tinggi di pekerjaan ini." style="width:15px;">
												</td>
												<td>Saya dapat memeroleh pendapatan yang lebih tinggi di pekerjaan ini.</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f20_pekerjaantidaksesuai[]" {{ ($isian->f20_pekerjaantidaksesuai == 'Pekerjaan saya saat ini lebih aman/terjamin/secure') ? 'checked':'' ?? ' }} value="Pekerjaan saya saat ini lebih aman/terjamin/secure" style="width:15px;">
												</td>
												<td>Pekerjaan saya saat ini lebih aman/terjamin/secure</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f20_pekerjaantidaksesuai[]" {{ ($isian->f20_pekerjaantidaksesuai == '8') ? 'checked':'' ?? ' }} value="8" style="width:15px;">
												</td>
												<td>Pekerjaan saya saat ini lebih menarik</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f20_pekerjaantidaksesuai[]" {{ ($isian->f20_pekerjaantidaksesuai == 'Pekerjaan saya saat ini lebih memungkinkan saya mengambil pekerjaan tambahan/jadwal yang fleksibel, dll.') ? 'checked':'' ?? ' }} value="Pekerjaan saya saat ini lebih memungkinkan saya mengambil pekerjaan tambahan/jadwal yang fleksibel, dll." style="width:15px;">
												</td>
												<td>Pekerjaan saya saat ini lebih memungkinkan saya mengambil pekerjaan tambahan/jadwal yang fleksibel, dll.</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f20_pekerjaantidaksesuai[]" {{ ($isian->f20_pekerjaantidaksesuai == 'Pekerjaan saya saat ini lokasinya lebih dekat dari rumah saya.') ? 'checked':'' ?? ' }} value="Pekerjaan saya saat ini lokasinya lebih dekat dari rumah saya." style="width:15px;">
												</td>
												<td>Pekerjaan saya saat ini lokasinya lebih dekat dari rumah saya.</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f20_pekerjaantidaksesuai[]" {{ ($isian->f20_pekerjaantidaksesuai == 'Pekerjaan saya saat ini dapat lebih menjamin kebutuhan keluarga saya.') ? 'checked':'' ?? ' }} value="Pekerjaan saya saat ini dapat lebih menjamin kebutuhan keluarga saya." style="width:15px;">
												</td>
												<td>Pekerjaan saya saat ini dapat lebih menjamin kebutuhan keluarga saya.</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f20_pekerjaantidaksesuai[]" {{ ($isian->f20_pekerjaantidaksesuai == 'Pada awal meniti karir ini, saya harus menerima pekerjaan yang tidak berhubungan dengan pendidikan saya.') ? 'checked':'' ?? ' }} value="Pada awal meniti karir ini, saya harus menerima pekerjaan yang tidak berhubungan dengan pendidikan saya." style="width:15px;">
												</td>
												<td>Pada awal meniti karir ini, saya harus menerima pekerjaan yang tidak berhubungan dengan pendidikan saya.</td>
											</tr>
											<tr>
												<td>
													<input type="checkbox" name="f20_pekerjaantidaksesuai[]" {{ ($isian->f20_pekerjaantidaksesuai == 'Lainnya') ? 'checked':'' ?? ' }} value="Lainnya" style="width:15px;">
												</td>
												<td>Lainnya:</td>
											</tr>
										</tbody>
									</table>
									<input type="text" class="form-control" name="f20_pekerjaantidaksesuailainnya" value="{{ $isian->f20_pekerjaantidaksesuailainnya ?? ' }}" id="f20_pekerjaantidaksesuailainnya">
								</div>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-1">
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">24. Seberapa erat hubungan antara bidang studi dengan pekerjaan anda?</label>
								<div style="margin-left:20px;">
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>
													<input type="radio" name="f21_hubunganbidangstudi" {{ ($isian->f21_hubunganbidangstudi == 'Sangat Erat') ? 'checked':'' ?? ' }} value="Sangat Erat" style="width:15px;">
												</td>
												<td>Sangat Erat</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f21_hubunganbidangstudi" {{ ($isian->f21_hubunganbidangstudi == 'Erat') ? 'checked':'' ?? ' }} value="Erat" style="width:15px;">
												</td>
												<td>Erat</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f21_hubunganbidangstudi" {{ ($isian->f21_hubunganbidangstudi == 'Cukup Erat') ? 'checked':'' ?? ' }} value="Cukup Erat" style="width:15px;">
												</td>
												<td>Cukup Erat</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f21_hubunganbidangstudi" {{ ($isian->f21_hubunganbidangstudi == 'Kurang Erat') ? 'checked':'' ?? ' }} value="Kurang Erat" style="width:15px;">
												</td>
												<td>Kurang Erat</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f21_hubunganbidangstudi" {{ ($isian->f21_hubunganbidangstudi == 'Tidak Sama Sekali') ? 'checked':'' ?? ' }} value="Tidak Sama Sekali" style="width:15px;">
												</td>
												<td>Tidak Sama Sekali</td>
											</tr>
										</tbody>
									</table>
								</div>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-1">
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">25. Tingkat pendidikan apa yang paling tepat/sesuai untuk pekerjaan anda saat ini?</label>
								<div style="margin-left:20px;">
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>
													<input type="radio" name="f22_tingkatpendidikan" {{ ($isian->f22_tingkatpendidikan == 'Setingkat Lebih Tinggi') ? 'checked':'' ?? ' }} value="Setingkat Lebih Tinggi" style="width:15px;">
												</td>
												<td>Setingkat Lebih Tinggi</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f22_tingkatpendidikan" {{ ($isian->f22_tingkatpendidikan == 'Tingkat yang Sama') ? 'checked':'' ?? ' }} value="Tingkat yang Sama" style="width:15px;">
												</td>
												<td>Tingkat yang Sama</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f22_tingkatpendidikan" {{ ($isian->f22_tingkatpendidikan == 'Setingkat Lebih Rendah') ? 'checked':'' ?? ' }} value="Setingkat Lebih Rendah" style="width:15px;">
												</td>
												<td>Setingkat Lebih Rendah</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f22_tingkatpendidikan" {{ ($isian->f22_tingkatpendidikan == 'Tidak Perlu Pendidikan Tinggi') ? 'checked':'' ?? ' }} value="Tidak Perlu Pendidikan Tinggi" style="width:15px;">
												</td>
												<td>Tidak Perlu Pendidikan Tinggi</td>
											</tr>
										</tbody>
									</table>
								</div>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-1">
					<div class="row">
						<div class="col-md-6">
							<p>26. Pada saat lulus, pada tingkat mana kompetensi di bawah ini anda kuasai? (A)</p>
							<div style="margin-left: 20px"><b>Etika</b>
							</div>
							<div style="margin-left:30px;">
								<table cellpadding="5">
									<tbody>
										<tr>
											<td colspan="2">Sangat Rendah</td>
											<td style="width: 40px;">&nbsp;</td>
											<td colspan="2">Sangat Tinggi</td>
										</tr>
										<tr class="text-center">
											<td>1
												<input type="radio" name="etika_A" {{ ($isian->etika_A == '1') ? 'checked':'' ?? ' }} value="1">
											</td>
											<td>2
												<input type="radio" name="etika_A" {{ ($isian->etika_A == '2') ? 'checked':'' ?? ' }} value="2">
											</td>
											<td>3
												<input type="radio" name="etika_A" {{ ($isian->etika_A == '3') ? 'checked':'' ?? ' }} value="3">
											</td>
											<td>4
												<input type="radio" name="etika_A" {{ ($isian->etika_A == '4') ? 'checked':'' ?? ' }} value="4">
											</td>
											<td>5
												<input type="radio" name="etika_A" {{ ($isian->etika_A == '5') ? 'checked':'' ?? ' }} value="5">
											</td>
										</tr>
									</tbody>
								</table>
							</div>
							<br>
							<div style="margin-left: 20px"><b>Keahlian berdasarkan bidang ilmu</b>
							</div>
							<div style="margin-left:30px;">
								<table cellpadding="5">
									<tbody>
										<tr>
											<td colspan="2">Sangat Rendah</td>
											<td style="width: 40px;">&nbsp;</td>
											<td colspan="2">Sangat Tinggi</td>
										</tr>
										<tr class="text-center">
											<td>1
												<input type="radio" name="keahlianilmu_A" {{ ($isian->keahlianilmu_A == '1') ? 'checked':'' ?? ' }} value="1">
											</td>
											<td>2
												<input type="radio" name="keahlianilmu_A" {{ ($isian->keahlianilmu_A == '2') ? 'checked':'' ?? ' }} value="2">
											</td>
											<td>3
												<input type="radio" name="keahlianilmu_A" {{ ($isian->keahlianilmu_A == '3') ? 'checked':'' ?? ' }} value="3">
											</td>
											<td>4
												<input type="radio" name="keahlianilmu_A" {{ ($isian->keahlianilmu_A == '4') ? 'checked':'' ?? ' }} value="4">
											</td>
											<td>5
												<input type="radio" name="keahlianilmu_A" {{ ($isian->keahlianilmu_A == '5') ? 'checked':'' ?? ' }} value="5">
											</td>
										</tr>
									</tbody>
								</table>
							</div>
							<br>
							<div style="margin-left: 20px"><b>Bahasa Inggris</b>
							</div>
							<div style="margin-left:30px;">
								<table cellpadding="5">
									<tbody>
										<tr>
											<td colspan="2">Sangat Rendah</td>
											<td style="width: 40px;">&nbsp;</td>
											<td colspan="2">Sangat Tinggi</td>
										</tr>
										<tr class="text-center">
											<td>1
												<input type="radio" name="bahasainggris_A" {{ ($isian->bahasainggris_A == '1') ? 'checked':'' ?? ' }} value="1">
											</td>
											<td>2
												<input type="radio" name="bahasainggris_A" {{ ($isian->bahasainggris_A == '2') ? 'checked':'' ?? ' }} value="2">
											</td>
											<td>3
												<input type="radio" name="bahasainggris_A" {{ ($isian->bahasainggris_A == '3') ? 'checked':'' ?? ' }} value="3">
											</td>
											<td>4
												<input type="radio" name="bahasainggris_A" {{ ($isian->bahasainggris_A == '4') ? 'checked':'' ?? ' }} value="4">
											</td>
											<td>5
												<input type="radio" name="bahasainggris_A" {{ ($isian->bahasainggris_A == '5') ? 'checked':'' ?? ' }} value="5">
											</td>
										</tr>
									</tbody>
								</table>
							</div>
							<br>
							<div style="margin-left: 20px"><b>Penggunaan Teknologi Informasi</b>
							</div>
							<div style="margin-left:30px;">
								<table cellpadding="5">
									<tbody>
										<tr>
											<td colspan="2">Sangat Rendah</td>
											<td style="width: 40px;">&nbsp;</td>
											<td colspan="2">Sangat Tinggi</td>
										</tr>
										<tr class="text-center">
											<td>1
												<input type="radio" name="penggunaanteknologi_A" {{ ($isian->penggunaanteknologi_A == '1') ? 'checked':'' ?? ' }} value="1">
											</td>
											<td>2
												<input type="radio" name="penggunaanteknologi_A" {{ ($isian->penggunaanteknologi_A == '2') ? 'checked':'' ?? ' }} value="2">
											</td>
											<td>3
												<input type="radio" name="penggunaanteknologi_A" {{ ($isian->penggunaanteknologi_A == '3') ? 'checked':'' ?? ' }} value="3">
											</td>
											<td>4
												<input type="radio" name="penggunaanteknologi_A" {{ ($isian->penggunaanteknologi_A == '4') ? 'checked':'' ?? ' }} value="4">
											</td>
											<td>5
												<input type="radio" name="penggunaanteknologi_A" {{ ($isian->penggunaanteknologi_A == '5') ? 'checked':'' ?? ' }} value="5">
											</td>
										</tr>
									</tbody>
								</table>
							</div>
							<br>
							<div style="margin-left: 20px"><b>Komunikasi</b>
							</div>
							<div style="margin-left:30px;">
								<table cellpadding="5">
									<tbody>
										<tr>
											<td colspan="2">Sangat Rendah</td>
											<td style="width: 40px;">&nbsp;</td>
											<td colspan="2">Sangat Tinggi</td>
										</tr>
										<tr class="text-center">
											<td>1
												<input type="radio" name="komunikasi_A" {{ ($isian->komunikasi_A == '1') ? 'checked':'' ?? ' }} value="1">
											</td>
											<td>2
												<input type="radio" name="komunikasi_A" {{ ($isian->komunikasi_A == '2') ? 'checked':'' ?? ' }} value="2">
											</td>
											<td>3
												<input type="radio" name="komunikasi_A" {{ ($isian->komunikasi_A == '3') ? 'checked':'' ?? ' }} value="3">
											</td>
											<td>4
												<input type="radio" name="komunikasi_A" {{ ($isian->komunikasi_A == '4') ? 'checked':'' ?? ' }} value="4">
											</td>
											<td>5
												<input type="radio" name="komunikasi_A" {{ ($isian->komunikasi_A == '5') ? 'checked':'' ?? ' }} value="5">
											</td>
										</tr>
									</tbody>
								</table>
							</div>
							<br>
							<div style="margin-left: 20px"><b>Kerja sama tim</b>
							</div>
							<div style="margin-left:30px;">
								<table cellpadding="5">
									<tbody>
										<tr>
											<td colspan="2">Sangat Rendah</td>
											<td style="width: 40px;">&nbsp;</td>
											<td colspan="2">Sangat Tinggi</td>
										</tr>
										<tr class="text-center">
											<td>1
												<input type="radio" name="kerjasamatim_A" {{ ($isian->kerjasamatim_A == '1') ? 'checked':'' ?? ' }} value="1">
											</td>
											<td>2
												<input type="radio" name="kerjasamatim_A" {{ ($isian->kerjasamatim_A == '2') ? 'checked':'' ?? ' }} value="2">
											</td>
											<td>3
												<input type="radio" name="kerjasamatim_A" {{ ($isian->kerjasamatim_A == '3') ? 'checked':'' ?? ' }} value="3">
											</td>
											<td>4
												<input type="radio" name="kerjasamatim_A" {{ ($isian->kerjasamatim_A == '4') ? 'checked':'' ?? ' }} value="4">
											</td>
											<td>5
												<input type="radio" name="kerjasamatim_A" {{ ($isian->kerjasamatim_A == '5') ? 'checked':'' ?? ' }} value="5">
											</td>
										</tr>
									</tbody>
								</table>
							</div>
							<br>
							<div style="margin-left: 20px"><b>Pengembangan Diri</b>
							</div>
							<div style="margin-left:30px;">
								<table cellpadding="5">
									<tbody>
										<tr>
											<td colspan="2">Sangat Rendah</td>
											<td style="width: 40px;">&nbsp;</td>
											<td colspan="2">Sangat Tinggi</td>
										</tr>
										<tr class="text-center">
											<td>1
												<input type="radio" name="pengembangandiri_A" {{ ($isian->pengembangandiri_A == '1') ? 'checked':'' ?? ' }} value="1">
											</td>
											<td>2
												<input type="radio" name="pengembangandiri_A" {{ ($isian->pengembangandiri_A == '2') ? 'checked':'' ?? ' }} value="2">
											</td>
											<td>3
												<input type="radio" name="pengembangandiri_A" {{ ($isian->pengembangandiri_A == '3') ? 'checked':'' ?? ' }} value="3">
											</td>
											<td>4
												<input type="radio" name="pengembangandiri_A" {{ ($isian->pengembangandiri_A == '4') ? 'checked':'' ?? ' }} value="4">
											</td>
											<td>5
												<input type="radio" name="pengembangandiri_A" {{ ($isian->pengembangandiri_A == '5') ? 'checked':'' ?? ' }} value="5">
											</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
						<div class="col-md-6">
							<p>Pada saat ini, pada tingkat mana kompetensi di bawah ini diperlukan dalam pekerjaan? (B)</p>
							<div style="margin-left: 20px"><b>Etika</b>
							</div>
							<div style="margin-left:30px;">
								<table cellpadding="5">
									<tbody>
										<tr>
											<td colspan="2">Sangat Rendah</td>
											<td style="width: 40px;">&nbsp;</td>
											<td colspan="2">Sangat Tinggi</td>
										</tr>
										<tr class="text-center">
											<td>1
												<input type="radio" name="etika_B" {{ ($isian->etika_B == '1') ? 'checked':'' ?? ' }} value="1">
											</td>
											<td>2
												<input type="radio" name="etika_B" {{ ($isian->etika_B == '2') ? 'checked':'' ?? ' }} value="2">
											</td>
											<td>3
												<input type="radio" name="etika_B" {{ ($isian->etika_B == '3') ? 'checked':'' ?? ' }} value="3">
											</td>
											<td>4
												<input type="radio" name="etika_B" {{ ($isian->etika_B == '4') ? 'checked':'' ?? ' }} value="4">
											</td>
											<td>5
												<input type="radio" name="etika_B" {{ ($isian->etika_B == '5') ? 'checked':'' ?? ' }} value="5">
											</td>
										</tr>
									</tbody>
								</table>
							</div>
							<br>
							<div style="margin-left: 20px"><b>Keahlian berdasarkan bidang ilmu</b>
							</div>
							<div style="margin-left:30px;">
								<table cellpadding="5">
									<tbody>
										<tr>
											<td colspan="2">Sangat Rendah</td>
											<td style="width: 40px;">&nbsp;</td>
											<td colspan="2">Sangat Tinggi</td>
										</tr>
										<tr class="text-center">
											<td>1
												<input type="radio" name="keahlianilmu_B" {{ ($isian->keahlianilmu_B == '1') ? 'checked':'' ?? ' }} value="1">
											</td>
											<td>2
												<input type="radio" name="keahlianilmu_B" {{ ($isian->keahlianilmu_B == '2') ? 'checked':'' ?? ' }} value="2">
											</td>
											<td>3
												<input type="radio" name="keahlianilmu_B" {{ ($isian->keahlianilmu_B == '3') ? 'checked':'' ?? ' }} value="3">
											</td>
											<td>4
												<input type="radio" name="keahlianilmu_B" {{ ($isian->keahlianilmu_B == '4') ? 'checked':'' ?? ' }} value="4">
											</td>
											<td>5
												<input type="radio" name="keahlianilmu_B" {{ ($isian->keahlianilmu_B == '5') ? 'checked':'' ?? ' }} value="5">
											</td>
										</tr>
									</tbody>
								</table>
							</div>
							<br>
							<div style="margin-left: 20px"><b>Bahasa Inggris</b>
							</div>
							<div style="margin-left:30px;">
								<table cellpadding="5">
									<tbody>
										<tr>
											<td colspan="2">Sangat Rendah</td>
											<td style="width: 40px;">&nbsp;</td>
											<td colspan="2">Sangat Tinggi</td>
										</tr>
										<tr class="text-center">
											<td>1
												<input type="radio" name="bahasainggris_B" {{ ($isian->bahasainggris_B == '1') ? 'checked':'' ?? ' }} value="1">
											</td>
											<td>2
												<input type="radio" name="bahasainggris_B" {{ ($isian->bahasainggris_B == '2') ? 'checked':'' ?? ' }} value="2">
											</td>
											<td>3
												<input type="radio" name="bahasainggris_B" {{ ($isian->bahasainggris_B == '3') ? 'checked':'' ?? ' }} value="3">
											</td>
											<td>4
												<input type="radio" name="bahasainggris_B" {{ ($isian->bahasainggris_B == '4') ? 'checked':'' ?? ' }} value="4">
											</td>
											<td>5
												<input type="radio" name="bahasainggris_B" {{ ($isian->bahasainggris_B == '5') ? 'checked':'' ?? ' }} value="5">
											</td>
										</tr>
									</tbody>
								</table>
							</div>
							<br>
							<div style="margin-left: 20px"><b>Penggunaan Teknologi Informasi</b>
							</div>
							<div style="margin-left:30px;">
								<table cellpadding="5">
									<tbody>
										<tr>
											<td colspan="2">Sangat Rendah</td>
											<td style="width: 40px;">&nbsp;</td>
											<td colspan="2">Sangat Tinggi</td>
										</tr>
										<tr class="text-center">
											<td>1
												<input type="radio" name="penggunaanteknologi_B" {{ ($isian->penggunaanteknologi_B == '1') ? 'checked':'' ?? ' }} value="1">
											</td>
											<td>2
												<input type="radio" name="penggunaanteknologi_B" {{ ($isian->penggunaanteknologi_B == '2') ? 'checked':'' ?? ' }} value="2">
											</td>
											<td>3
												<input type="radio" name="penggunaanteknologi_B" {{ ($isian->penggunaanteknologi_B == '3') ? 'checked':'' ?? ' }} value="3">
											</td>
											<td>4
												<input type="radio" name="penggunaanteknologi_B" {{ ($isian->penggunaanteknologi_B == '4') ? 'checked':'' ?? ' }} value="4">
											</td>
											<td>5
												<input type="radio" name="penggunaanteknologi_B" {{ ($isian->penggunaanteknologi_B == '5') ? 'checked':'' ?? ' }} value="5">
											</td>
										</tr>
									</tbody>
								</table>
							</div>
							<br>
							<div style="margin-left: 20px"><b>Komunikasi</b>
							</div>
							<div style="margin-left:30px;">
								<table cellpadding="5">
									<tbody>
										<tr>
											<td colspan="2">Sangat Rendah</td>
											<td style="width: 40px;">&nbsp;</td>
											<td colspan="2">Sangat Tinggi</td>
										</tr>
										<tr class="text-center">
											<td>1
												<input type="radio" name="komunikasi_B" {{ ($isian->komunikasi_B == '1') ? 'checked':'' ?? ' }} value="1">
											</td>
											<td>2
												<input type="radio" name="komunikasi_B" {{ ($isian->komunikasi_B == '2') ? 'checked':'' ?? ' }} value="2">
											</td>
											<td>3
												<input type="radio" name="komunikasi_B" {{ ($isian->komunikasi_B == '3') ? 'checked':'' ?? ' }} value="3">
											</td>
											<td>4
												<input type="radio" name="komunikasi_B" {{ ($isian->komunikasi_B == '4') ? 'checked':'' ?? ' }} value="4">
											</td>
											<td>5
												<input type="radio" name="komunikasi_B" {{ ($isian->komunikasi_B == '5') ? 'checked':'' ?? ' }} value="5">
											</td>
										</tr>
									</tbody>
								</table>
							</div>
							<br>
							<div style="margin-left: 20px"><b>Kerja sama tim</b>
							</div>
							<div style="margin-left:30px;">
								<table cellpadding="5">
									<tbody>
										<tr>
											<td colspan="2">Sangat Rendah</td>
											<td style="width: 40px;">&nbsp;</td>
											<td colspan="2">Sangat Tinggi</td>
										</tr>
										<tr class="text-center">
											<td>1
												<input type="radio" name="kerjasamatim_B" {{ ($isian->kerjasamatim_B == '1') ? 'checked':'' ?? ' }} value="1">
											</td>
											<td>2
												<input type="radio" name="kerjasamatim_B" {{ ($isian->kerjasamatim_B == '2') ? 'checked':'' ?? ' }} value="2">
											</td>
											<td>3
												<input type="radio" name="kerjasamatim_B" {{ ($isian->kerjasamatim_B == '3') ? 'checked':'' ?? ' }} value="3">
											</td>
											<td>4
												<input type="radio" name="kerjasamatim_B" {{ ($isian->kerjasamatim_B == '4') ? 'checked':'' ?? ' }} value="4">
											</td>
											<td>5
												<input type="radio" name="kerjasamatim_B" {{ ($isian->kerjasamatim_B == '5') ? 'checked':'' ?? ' }} value="5">
											</td>
										</tr>
									</tbody>
								</table>
							</div>
							<br>
							<div style="margin-left: 20px"><b>Pengembangan Diri</b>
							</div>
							<div style="margin-left:30px;">
								<table cellpadding="5">
									<tbody>
										<tr>
											<td colspan="2">Sangat Rendah</td>
											<td style="width: 40px;">&nbsp;</td>
											<td colspan="2">Sangat Tinggi</td>
										</tr>
										<tr class="text-center">
											<td>1
												<input type="radio" name="pengembangandiri_B" {{ ($isian->pengembangandiri_B == '1') ? 'checked':'' ?? ' }} value="1">
											</td>
											<td>2
												<input type="radio" name="pengembangandiri_B" {{ ($isian->pengembangandiri_B == '2') ? 'checked':'' ?? ' }} value="2">
											</td>
											<td>3
												<input type="radio" name="pengembangandiri_B" {{ ($isian->pengembangandiri_B == '3') ? 'checked':'' ?? ' }} value="3">
											</td>
											<td>4
												<input type="radio" name="pengembangandiri_B" {{ ($isian->pengembangandiri_B == '4') ? 'checked':'' ?? ' }} value="4">
											</td>
											<td>5
												<input type="radio" name="pengembangandiri_B" {{ ($isian->pengembangandiri_B == '5') ? 'checked':'' ?? ' }} value="5">
											</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-1">
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">27. Menurut anda seberapa besar penekanan pada metode pembelajaran di bawah ini dilaksanakan di program studi anda?</label>
								<div style="margin-left: 20px">Perkuliahan</div>
								<div style="margin-left:30px;">
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>
													<input type="radio" name="f24_perkuliahan" {{ ($isian->f24_perkuliahan == 'Sangat Besar') ? 'checked':'' ?? ' }} value="Sangat Besar" style="width:15px;">
												</td>
												<td>Sangat Besar</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_perkuliahan" {{ ($isian->f24_perkuliahan == 'Besar') ? 'checked':'' ?? ' }} value="Besar" style="width:15px;">
												</td>
												<td>Besar</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_perkuliahan" {{ ($isian->f24_perkuliahan == 'Cukup Besar') ? 'checked':'' ?? ' }} value="Cukup Besar" style="width:15px;">
												</td>
												<td>Cukup Besar</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_perkuliahan" {{ ($isian->f24_perkuliahan == 'Kurang') ? 'checked':'' ?? ' }} value="Kurang" style="width:15px;">
												</td>
												<td>Kurang</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_perkuliahan" {{ ($isian->f24_perkuliahan == 'Tidak Sama Sekali') ? 'checked':'' ?? ' }} value="Tidak Sama Sekali" style="width:15px;">
												</td>
												<td>Tidak Sama Sekali</td>
											</tr>
										</tbody>
									</table>
								</div>
								<div style="margin-left: 20px">Demonstrasi</div>
								<div style="margin-left:30px;">
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>
													<input type="radio" name="f24_demonstrasi" {{ ($isian->f24_demonstrasi == 'Sangat Besar') ? 'checked':'' ?? ' }} value="Sangat Besar" style="width:15px;">
												</td>
												<td>Sangat Besar</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_demonstrasi" {{ ($isian->f24_demonstrasi == 'Besar') ? 'checked':'' ?? ' }} value="Besar" style="width:15px;">
												</td>
												<td>Besar</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_demonstrasi" {{ ($isian->f24_demonstrasi == 'Cukup Besar') ? 'checked':'' ?? ' }} value="Cukup Besar" style="width:15px;">
												</td>
												<td>Cukup Besar</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_demonstrasi" {{ ($isian->f24_demonstrasi == 'Kurang') ? 'checked':'' ?? ' }} value="Kurang" style="width:15px;">
												</td>
												<td>Kurang</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_demonstrasi" {{ ($isian->f24_demonstrasi == 'Tidak Sama Sekali') ? 'checked':'' ?? ' }} value="Tidak Sama Sekali" style="width:15px;">
												</td>
												<td>Tidak Sama Sekali</td>
											</tr>
										</tbody>
									</table>
								</div>
								<div style="margin-left: 20px">Partisipasi dalam proyek riset</div>
								<div style="margin-left:30px;">
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>
													<input type="radio" name="f24_partisipasiproyek" {{ ($isian->f24_partisipasiproyek == 'Sangat Besar') ? 'checked':'' ?? ' }} value="Sangat Besar" style="width:15px;">
												</td>
												<td>Sangat Besar</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_partisipasiproyek" {{ ($isian->f24_partisipasiproyek == 'Besar') ? 'checked':'' ?? ' }} value="Besar" style="width:15px;">
												</td>
												<td>Besar</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_partisipasiproyek" {{ ($isian->f24_partisipasiproyek == 'Cukup Besar') ? 'checked':'' ?? ' }} value="Cukup Besar" style="width:15px;">
												</td>
												<td>Cukup Besar</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_partisipasiproyek" {{ ($isian->f24_partisipasiproyek == 'Kurang') ? 'checked':'' ?? ' }} value="Kurang" style="width:15px;">
												</td>
												<td>Kurang</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_partisipasiproyek" {{ ($isian->f24_partisipasiproyek == 'Tidak Sama Sekali') ? 'checked':'' ?? ' }} value="Tidak Sama Sekali" style="width:15px;">
												</td>
												<td>Tidak Sama Sekali</td>
											</tr>
										</tbody>
									</table>
								</div>
								<div style="margin-left: 20px">Magang</div>
								<div style="margin-left:30px;">
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>
													<input type="radio" name="f24_magang" {{ ($isian->f24_magang == 'Sangat Besar') ? 'checked':'' ?? ' }} value="Sangat Besar" style="width:15px;">
												</td>
												<td>Sangat Besar</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_magang" {{ ($isian->f24_magang == 'Besar') ? 'checked':'' ?? ' }} value="Besar" style="width:15px;">
												</td>
												<td>Besar</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_magang" {{ ($isian->f24_magang == 'Cukup Besar') ? 'checked':'' ?? ' }} value="Cukup Besar" style="width:15px;">
												</td>
												<td>Cukup Besar</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_magang" {{ ($isian->f24_magang == 'Kurang') ? 'checked':'' ?? ' }} value="Kurang" style="width:15px;">
												</td>
												<td>Kurang</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_magang" {{ ($isian->f24_magang == 'Tidak Sama Sekali') ? 'checked':'' ?? ' }} value="Tidak Sama Sekali" style="width:15px;">
												</td>
												<td>Tidak Sama Sekali</td>
											</tr>
										</tbody>
									</table>
								</div>
								<div style="margin-left: 20px">Praktikum</div>
								<div style="margin-left:30px;">
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>
													<input type="radio" name="f24_praktikum" {{ ($isian->f24_praktikum == 'Sangat Besar') ? 'checked':'' ?? ' }} value="Sangat Besar" style="width:15px;">
												</td>
												<td>Sangat Besar</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_praktikum" {{ ($isian->f24_praktikum == 'Besar') ? 'checked':'' ?? ' }} value="Besar" style="width:15px;">
												</td>
												<td>Besar</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_praktikum" {{ ($isian->f24_praktikum == 'Cukup Besar') ? 'checked':'' ?? ' }} value="Cukup Besar" style="width:15px;">
												</td>
												<td>Cukup Besar</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_praktikum" {{ ($isian->f24_praktikum == 'Kurang') ? 'checked':'' ?? ' }} value="Kurang" style="width:15px;">
												</td>
												<td>Kurang</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_praktikum" {{ ($isian->f24_praktikum == 'Tidak Sama Sekali') ? 'checked':'' ?? ' }} value="Tidak Sama Sekali" style="width:15px;">
												</td>
												<td>Tidak Sama Sekali</td>
											</tr>
										</tbody>
									</table>
								</div>
								<div style="margin-left: 20px">Kerja Lapangan</div>
								<div style="margin-left:30px;">
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>
													<input type="radio" name="f24_kerjalapangan" {{ ($isian->f24_kerjalapangan == 'Sangat Besar') ? 'checked':'' ?? ' }} value="Sangat Besar" style="width:15px;">
												</td>
												<td>Sangat Besar</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_kerjalapangan" {{ ($isian->f24_kerjalapangan == 'Besar') ? 'checked':'' ?? ' }} value="Besar" style="width:15px;">
												</td>
												<td>Besar</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_kerjalapangan" {{ ($isian->f24_kerjalapangan == 'Cukup Besar') ? 'checked':'' ?? ' }} value="Cukup Besar" style="width:15px;">
												</td>
												<td>Cukup Besar</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_kerjalapangan" {{ ($isian->f24_kerjalapangan == 'Kurang') ? 'checked':'' ?? ' }} value="Kurang" style="width:15px;">
												</td>
												<td>Kurang</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_kerjalapangan" {{ ($isian->f24_kerjalapangan == 'Tidak Sama Sekali') ? 'checked':'' ?? ' }} value="Tidak Sama Sekali" style="width:15px;">
												</td>
												<td>Tidak Sama Sekali</td>
											</tr>
										</tbody>
									</table>
								</div>
								<div style="margin-left: 20px">Diskusi</div>
								<div style="margin-left:30px;">
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>
													<input type="radio" name="f24_diskusi" {{ ($isian->f24_diskusi == 'Sangat Besar') ? 'checked':'' ?? ' }} value="Sangat Besar" style="width:15px;">
												</td>
												<td>Sangat Besar</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_diskusi" {{ ($isian->f24_diskusi == 'Besar') ? 'checked':'' ?? ' }} value="Besar" style="width:15px;">
												</td>
												<td>Besar</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_diskusi" {{ ($isian->f24_diskusi == 'Cukup Besar') ? 'checked':'' ?? ' }} value="Cukup Besar" style="width:15px;">
												</td>
												<td>Cukup Besar</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_diskusi" {{ ($isian->f24_diskusi == 'Kurang') ? 'checked':'' ?? ' }} value="Kurang" style="width:15px;">
												</td>
												<td>Kurang</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f24_diskusi" {{ ($isian->f24_diskusi == 'Tidak Sama Sekali') ? 'checked':'' ?? ' }} value="Tidak Sama Sekali" style="width:15px;">
												</td>
												<td>Tidak Sama Sekali</td>
											</tr>
										</tbody>
									</table>
								</div>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-1">
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">28. Sebutkan sumber biaya dalam perkuliahan?</label>
								<div style="margin-left:20px;">
									<table cellpadding="5">
										<tbody>
											<tr>
												<td>
													<input type="radio" name="f26_sumberdanakuliah" {{ ($isian->f26_sumberdanakuliah == 'Biaya Sendiri / Keluarga') ? 'checked':'' ?? ' }} value="Biaya Sendiri / Keluarga" style="width:15px;">
												</td>
												<td>Biaya Sendiri / Keluarga</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f26_sumberdanakuliah" {{ ($isian->f26_sumberdanakuliah == 'Beasiswa ADIK') ? 'checked':'' ?? ' }} value="Beasiswa ADIK" style="width:15px;">
												</td>
												<td>Beasiswa ADIK</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f26_sumberdanakuliah" {{ ($isian->f26_sumberdanakuliah == 'Beasiswa BIDIKMISI') ? 'checked':'' ?? ' }} value="Beasiswa BIDIKMISI" style="width:15px;">
												</td>
												<td>Beasiswa BIDIKMISI</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f26_sumberdanakuliah" {{ ($isian->f26_sumberdanakuliah == 'Beasiswa PPA') ? 'checked':'' ?? ' }} value="Beasiswa PPA" style="width:15px;">
												</td>
												<td>Beasiswa PPA</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f26_sumberdanakuliah" {{ ($isian->f26_sumberdanakuliah == 'Beasiswa AFIRMASI') ? 'checked':'' ?? ' }} value="Beasiswa AFIRMASI" style="width:15px;">
												</td>
												<td>Beasiswa AFIRMASI</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f26_sumberdanakuliah" {{ ($isian->f26_sumberdanakuliah == 'Beasiswa Perusahaan/Swasta') ? 'checked':'' ?? ' }} value="Beasiswa Perusahaan/Swasta" style="width:15px;">
												</td>
												<td>Beasiswa Perusahaan/Swasta</td>
											</tr>
											<tr>
												<td>
													<input type="radio" name="f26_sumberdanakuliah" {{ ($isian->f26_sumberdanakuliah == 'Lainnya') ? 'checked':'' ?? ' }} value="Lainnya" style="width:15px;">
												</td>
												<td>Lainnya, tuliskan:</td>
											</tr>
										</tbody>
									</table>
									<input type="text" class="form-control" name="f26_sumberdanakuliahlainnya" value="{{ $isian->f26_sumberdanakuliahlainnya ?? ' }}" id="f26_sumberdanakuliahlainnya">
								</div>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-1">
					<div class="row">
						<div class="col-md-12 mb-1">
							<p>
								<label for="comment">29. Saran bagi Institusi :</label>
								<input type="text" class="form-control" id="f27_saraninstitusi" value="{{ $isian->f27_saraninstitusi ?? ' }}" name="f27_saraninstitusi">
							</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script>
	$("input,select,textarea").prop("disabled",true);
</script>
