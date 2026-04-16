@extends('layouts.template1')
@section('content')

@php
    $row = $row ?? new stdClass();
    $save = $save ?? 1;

    $judul = ($save == 1) ? 'Tambah Data Dosen' : 'Lihat Data Dosen';
    $slog  = ($save == 1) ? 'Tambah Data Dosen' : 'Lihat Data : ' . ($row->Title ?? '') . ' ' . ($row->Nama ?? '') . ', ' . ($row->Gelar ?? '');
    $btn   = ($save == 1) ? 'Tambah' : 'Edit';

    // Wilayah dosen
    $kota_dosen = null;
    if (!empty($row->KotaID ?? '')) {
        $kota_dosen = get_wilayah($row->KotaID);
    }
@endphp

<form id="f_dosen" action="{{ url('dosen/save/' . ($save ?? 1)) }}" onsubmit="savedata(this); return false;" enctype="multipart/form-data">
	@csrf
	<input type="hidden" name="ID" value="{{ $row->ID ?? '' }}" id="ID">
	<div class="row">
		<div class="col-md-4">
			<div class="tab-content p-0 border-none">
				<div class="card">
					<div class="card-body">
						<div class="well-img">
							<div class="col-md-12 text-center">
								{!! get_photo($row->ID ?? '', $row->Foto ?? '', $row->Kelamin ?? '', 'dosen', 'photo_profile') !!}
							</div>
							<!-- <input class="mt-3 mb-2" type="file" name="Foto" id="Foto"> -->
							<input type="hidden" name="NamaFoto" id="NamaFoto" value="{{ $row->Foto ?? '' }}">
							<!-- <strong>*Maksimal Ukuran Upload Foto : <br> 1 MB</strong> -->
						</div>
					</div>
				</div>
				<div class="card">
					<div class="card-body p-2">
						<ul class="nav nav-tabs custom mb-3 d-block">
							<li class="nav-item">
								<a href="#tab-details" data-toggle="tab" aria-expanded="false" class="nav-link active">
									<span class="d-sm-block"><i class="mdi mdi-account mr-1 font-size-16"></i> Biodata</span>
								</a>
							</li>
							<li class="nav-item">
								<a href="#tab-academic" data-toggle="tab" aria-expanded="false" class="nav-link">
									<span class="d-sm-block"><i class="mdi mdi-certificate mr-1 font-size-16"></i> Akademik</span>
								</a>
							</li>
							<!-- <li class="nav-item">
								<a href="#tab-upload-dokumen" data-toggle="tab" aria-expanded="false" class="nav-link">
									<span class="d-sm-block"><i class="mdi mdi-file mr-1 font-size-16"></i> Upload Dokumen</span>
								</a>
							</li> -->
						</ul>
						<button onClick="btnEdit({{ $save ?? 1 }},'1')" type="button" class="btn btn-bordered-success waves-effect width-md waves-light btn-block btnEdit"><span class="hidden-phone">{{ $btn ?? '' }} Data</span></button>
						<button type="submit" class="btn btn-bordered-primary waves-effect width-md waves-light btn-block btnSave">Simpan Data</button>
						<button type="button" onClick="back()" class="btn btn-bordered-danger waves-effect width-md waves-light btn-block">Kembali</button>
					</div>
				</div>

		</div>
		<div class="col-md-8">
			<div class="tab-content p-0 border-none">
				<div role="tabpanel" class="tab-pane fade show active" id="tab-details">
					<div class="card">
						<h5 class="card-header bg-primary text-white">{{ __('dosen.data_diri') }}</h5>
						<div class="card-body">
							<div class="form-horizontal">
								
								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="NIP">NIP */ Nama *</label>
									<div class="col-md-4">
										<input type="text" {{ $save == 2 ? 'readonly' : '' }} data-required="true" data-alert="NIP harus diisi" id="NIP" name="NIP" class="form-control number" value="{{ $row->NIP ?? '' }}" />
									</div>
									<div class="col-md-4">
										<input type="text" data-required="true" data-alert="Nama harus diisi" id="Nama" name="Nama" class="form-control"  value="{{ $row->Nama ?? '' }}" maxlength="50" />
									</div>
								</div>
								
								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="NIDN">NIDN/NIDK/NUPN</label>
									<div class="col-md-8">
										<input type="text" id="NIDN" name="NIDN" class="form-control number" value="{{ $row->NIDN ?? '' }}" />
									</div>
								</div>

								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="TempatLahir">Tempat */ Tanggal Lahir *</label>
									<div class="col-md-4">
										<input type="text" id="TempatLahir" data-required="true" data-alert="Tempat Lahir harus diisi" name="TempatLahir" class="form-control" value="{{ $row->TempatLahir ?? '' }}" />
									</div>
									<div class="col-md-4">
										<input type="text" id="TanggalLahir" data-required="true" data-alert="Tanggal Lahir harus diisi" name="TanggalLahir" class="form-control datepicker" value="{{ gantitanggal($row->TanggalLahir ?? '', 'd/m/Y') }}" />
									</div>
								</div>
								
								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="Kelamin">Jenis Kelamin *</label>
									<div class="col-md-4">
										<label class="mr-1">
											<input type="radio" id="Kelamin" name="Kelamin" {{ ($row->Kelamin ?? '') == 'L' ? 'checked' : '' }} value="L" />
											<span>Laki-laki</span>
										</label>
										<label>
											<input type="radio" id="Kelamin" name="Kelamin" {{ ($row->Kelamin ?? '') == 'P' ? 'checked' : '' }} value="P" />
											<span>Perempuan</span>
										</label>
										<label for="Kelamin" class="error" id="Kelamin-error" style="display:none;"></label>
									</div>
								</div>
								
								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="AgamaID">Agama</label>
									<div class="col-md-8">
										<select class="form-control" name="AgamaID" data-required="true" data-alert="Agama harus diisi" id="AgamaID">
											<option value="" selected="selected">-- Pilih Agama --</option>
											@foreach(get_all('agama') as $raw)
												<option {{ ($raw->ID ?? '') == ($row->AgamaID ?? '') ? 'selected' : '' }} value="{{ $raw->ID ?? '' }}">{{ $raw->Nama ?? '' }}</option>
											@endforeach
										</select>
									</div>
								</div>

								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="Goldar">Golongan Darah </label>
									<div class="col-md-4">
										@foreach(['A', 'B', 'AB', 'O'] as $gd)
											<label class="mr-1">
												<input type="radio" id="Goldar{{ $gd }}" name="Goldar" {{ ($row->Goldar ?? '') == $gd ? 'checked' : '' }} value="{{ $gd }}" />
												<span>{{ $gd }}</span>
											</label>
										@endforeach
										<label for="Goldar" class="error" style="display:none;" id="Goldar-error"></label>
									</div>
								</div>

								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="JenisIdentitas">Jenis */No Identitas *</label>
									<div class="col-md-4">
										<select id="JenisIdentitas" data-required="true" data-alert="Jenis Identitas harus diisi" name="JenisIdentitas" class="form-control">
											<option {{ ($row->JenisIdentitas ?? '') == 'KTP' ? 'selected' : '' }} value="KTP">KTP</option>
											<option {{ ($row->JenisIdentitas ?? '') == 'SIM' ? 'selected' : '' }} value="SIM">SIM</option>
											<option {{ ($row->JenisIdentitas ?? '') == 'KK' ? 'selected' : '' }} value="KK">KK</option>
										</select>
									</div>
									<div class="col-md-4">
										<input type="number" data-required="true" data-alert="No Identitas harus diisi" id="NoIdentitas" name="NoIdentitas" class="form-control number" value="{{ $row->NoIdentitas ?? '' }}" />
									</div>
								</div>

								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="NoKK">No KK</label>
									<div class="col-md-8">
										<input type="number" id="NoKK" name="NoKK" class="form-control number" value="{{ $row->NoKK ?? '' }}" />
									</div>
								</div>

								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="Berat">Berat/Tinggi Badan</label>
									<div class="col-md-4">
										<input type="number" id="Berat" name="Berat" class="form-control number" value="{{ $row->Berat ?? '' }}" />
									</div>
									<div class="col-md-4">
										<input type="number" id="TinggiBadan" name="TinggiBadan" class="form-control number" value="{{ $row->TinggiBadan ?? '' }}" />
									</div>
								</div>

								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="JumlahAnak">Jumlah Anak / Nama Pasangan</label>
									<div class="col-md-4">
										<input type="number" id="JumlahAnak" name="JumlahAnak" class="form-control number" value="{{ $row->JumlahAnak ?? '' }}" />
									</div>
									<div class="col-md-4">
										<input type="text" id="NamaPasangan" name="NamaPasangan" class="form-control number" value="{{ $row->NamaPasangan ?? '' }}" />
									</div>
								</div>

								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="NoSeriDosen">No Seri Dosen / NPWP</label>
									<div class="col-md-4">
										<input type="number" id="NoSeriDosen" name="NoSeriDosen" class="form-control number" value="{{ $row->NoSeriDosen ?? '' }}" />
									</div>
									<div class="col-md-4">
										<input type="text" id="PunyaNPWP" name="PunyaNPWP" class="form-control" value="{{ $row->PunyaNPWP ?? '' }}"/>
									</div>
								</div>

								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="NoRekening">No Rekening */ a.n Rek *</label>
									<div class="col-md-4">
										<input type="number" data-required="true" data-alert="No Rekening harus diisi" id="NoRekening" name="NoRekening" class="form-control number" value="{{ $row->NoRekening ?? '' }}" placeholder="Nomor Rekening"/>
									</div>
									<div class="col-md-4">
										<input type="text" data-required="true" data-alert="a.n Rekening harus diisi" id="AtasNamaRekening" name="AtasNamaRekening" class="form-control" value="{{ $row->AtasNamaRekening ?? '' }}" placeholder="Atas Nama Rekening"/>
									</div>
								</div>

								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="NoKontakDarurat">Nomor Kontak Darurat</label>
									<div class="col-md-8">
										<input type="text" id="NoKontakDarurat" name="NoKontakDarurat" class="form-control" value="{{ $row->NoKontakDarurat ?? '' }}" placeholder=""/>
									</div>
								</div>

								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="ID_finger">ID finger</label>
									<div class="col-md-8">
										<input type="text" id="ID_finger" name="ID_finger" class="form-control" value="{{ $row->ID_finger ?? '' }}" placeholder=""/>
										<br>
										<small>Jika ID finger yang diinput sudah dimiliki dosen lain, maka ID finger tidak akan tersimpan.</small>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="card">
						<h5 class="card-header bg-primary text-white">{{ __('dosen.data_alamat') }}</h5>
						<div class="card-body">
							<div class="form-horizontal">
								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="KotaID">Kota/Kode Pos</label>
									<div class="col-md-4">
										<select class="wilayah form-control" id="KotaID" name="KotaID">
										</select>
									</div>
									<div class="col-md-4">
										<input type="text" maxlength="5" id="KodePos" onkeypress="return event.charCode > 47 && event.charCode < 58;" name="KodePos" class="form-control" value="{{ $row->KodePos ?? '' }}" >
									</div>
								</div>
								
								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="Alamat">Alamat *</label>
									<div class="col-md-8">
										<textarea id="Alamat" name="Alamat" data-required="true" data-alert="Alamat harus diisi" class="form-control">{{ $row->Alamat ?? '' }}</textarea>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="card">
						<h5 class="card-header bg-primary text-white">{{ __('dosen.data_kontak') }}</h5>
						<div class="card-body">
							<div class="form-horizontal">
								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="Telepon">Telepon/HP *</label>
									<div class="col-md-4">
										<input type="text" id="Telepon" name="Telepon" class="form-control" value="{{ $row->Telepon ?? '' }}" />
									</div>
									<div class="col-md-4">
										<input type="text" id="HP" name="HP" data-required="true" data-alert="Telepon harus diisi" onkeypress="return event.charCode > 47 && event.charCode < 58;" class="form-control" value="{{ $row->HP ?? '' }}" />
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="Email">Email</label>
									<div class="col-md-4">
										<input type="email" id="Email" name="Email" class="form-control number" value="{{ $row->Email ?? '' }}" />
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div role="tabpanel" class="tab-pane fade" id="tab-academic">
					<div class="card">
						<h5 class="card-header bg-primary text-white">{{ __('dosen.status_akademik') }}</h5>
						<div class="card-body">
							<div class="form-horizontal">
								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="Title">Gelar Depan/Belakang</label>
									<div class="col-md-4">
										<input type="text" id="Title" name="Title" class="form-control" value="{{ $row->Title ?? '' }}" />
									</div>
									<div class="col-md-4">
										<input type="text" id="Gelar" name="Gelar" class="form-control" value="{{ $row->Gelar ?? '' }}" />
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="StatusPegawai">Status Dosen *</label>
									<div class="col-md-8">
										<select onchange="cekstat()" class="form-control" data-required="true" data-alert="Status Dosen harus diisi" name="StatusPegawai" id="StatusPegawai">
											<option value="">-- Pilih Status Dosen --</option>
											<!-- CI3: Tetap / Tidak Tetap options — diganti dari tabel statusdosen -->
											<!-- <option ...>Tetap</option> -->
											<!-- <option ...>Tidak Tetap</option> -->
											@foreach($status_dosen as $stt)
												<option value="{{ $stt->ID ?? '' }}" {{ ($row->StatusPegawai ?? '') == ($stt->ID ?? '') ? 'selected' : '' }}>{{ $stt->Nama ?? '' }}</option>
											@endforeach
										</select>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="StatusAktif">Status Aktif *</label>
									<div class="col-md-4">
										<label>
											<input type="radio" id="StatusAktif" name="StatusAktif" {{ (($row->StatusAktif ?? '') == '1' || ($row->StatusAktif ?? '') == '' || $save == 1) ? 'checked' : '' }} value="1" required/>
											<span>Aktif</span>
										</label>
										<label>
											<input type="radio" id="StatusAktif" name="StatusAktif" {{ ($row->StatusAktif ?? '') == '0' ? 'checked' : '' }} value="0" />
											<span>Tidak Aktif</span>
										</label>
									</div>
								</div>
								<div id="cekstatdiv">
									<div class="form-group row">
										<label class="col-md-4 col-form-label" for="GolonganID">Golongan/Jabatan</label>
										<div class="col-md-4">
											<select class="form-control" name="GolonganID" id="GolonganID">
												<option value="" selected>-- Pilih Golongan --</option>
												@foreach(get_all('golongan') as $raw)
													<option {{ ($raw->ID ?? '') == ($row->GolonganID ?? '') ? 'selected' : '' }} value="{{ $raw->ID ?? '' }}">{{ $raw->Nama ?? '' }}</option>
												@endforeach
											</select>
										</div>
										<div class="col-md-4">
											<select class="form-control" name="JabatanID" id="JabatanID">
												<option value="" selected>-- Pilih Jabatan --</option>
												@foreach(get_all('jabatan') as $raw)
													<option {{ ($raw->ID ?? '') == ($row->JabatanID ?? '') ? 'selected' : '' }} value="{{ $raw->ID ?? '' }}">{{ ($raw->singkatan ?? '') . '-' . ($raw->Nama ?? '') }}</option>
												@endforeach
											</select>
										</div>
									</div>

									<div class="form-group row">
										<label class="col-md-4 col-form-label" for="JabatanStrukturalID">Jabatan Struktural </label>
										<div class="col-md-8">
											<select class="form-control" name="JabatanStrukturalID" id="JabatanStrukturalID" onchange="show_level()">
												<option value="" selected>-- Pilih Jabatan --</option>
												@foreach(get_all('jabatanstruktural') as $raw)
													<option {{ ($raw->ID ?? '') == ($row->JabatanStrukturalID ?? '') ? 'selected' : '' }} value="{{ $raw->ID ?? '' }}">{{ ($raw->Singkatan ?? '') . '-' . ($raw->Nama ?? '') }}</option>
												@endforeach
											</select>
										</div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="PilihanSertifikasiDosen">Pilihan Sertifikasi Dosen </label>
									<div class="col-md-4">
										<label>
											<input type="radio" id="PilihanSertifikasiDosen" name="PilihanSertifikasiDosen" {{ (($row->PilihanSertifikasiDosen ?? '') == '1' || ($row->PilihanSertifikasiDosen ?? '') == '') ? 'checked' : '' }} value="1" />
											<span>YA</span>
										</label>
										<label>
											<input type="radio" id="PilihanSertifikasiDosen" name="PilihanSertifikasiDosen" {{ ($row->PilihanSertifikasiDosen ?? '') == '0' ? 'checked' : '' }} value="0" />
											<span>Tidak</span>
										</label>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="Study">Masa Study </label>
									<div class="col-md-4">
										<label>
											<input type="radio" id="Study" name="Study" {{ ($row->Study ?? '') == '1' ? 'checked' : '' }} value="1" />
											<span>YA</span>
										</label>
										<label>
											<input type="radio" id="Study" name="Study" {{ (($row->Study ?? '') == '0' || ($row->Study ?? '') == '') ? 'checked' : '' }} value="0" />
											<span>Tidak</span>
										</label>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="card">
						<h5 class="card-header bg-primary text-white">{{ __('dosen.data_akademik') }}</h5>
						<div class="card-body">
							<div class="form-horizontal">
								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="MulaiAktif">Mulai Aktif/Akta</label>
									<div class="col-md-4">
										<input type="text" id="MulaiAktif" name="MulaiAktif" class="form-control datepicker" value="{{ gantitanggal($row->MulaiAktif ?? '', 'd/m/Y') }}" />
									</div>
									<div class="col-md-4">
										<input type="text" id="Akta" name="Akta" class="form-control" value="{{ $row->Akta ?? '' }}" />
									</div>
								</div>
								
								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="ProdiID">Prodi *</label>
									<div class="col-md-8">
										<select id="ProdiID" data-required="true" data-alert="Homebase / Program Studi harus diisi" name="ProdiID" class="form-control">
											<option value="" selected>-- Pilih Prodi --</option>
											@foreach(get_all('programstudi') as $raw)
												<option {{ ($raw->ID ?? '') == ($row->ProdiID ?? '') ? 'selected' : '' }} value="{{ $raw->ID ?? '' }}">{{ $raw->Nama ?? '' }}</option>
											@endforeach
										</select>
									</div>
								</div>
								
								<div class="form-group row">
									<label class="col-md-4 col-form-label" for="JenjangID">Jenjang *</label>
									<div class="col-md-8">
										<select id="JenjangID" data-required="true" data-alert="Jenjang harus diisi" name="JenjangID" class="form-control">
											<option value="" selected>-- Pilih Jenjang --</option>
											@foreach(get_all('jenjang') as $raw)
												<option {{ ($raw->ID ?? '') == ($row->JenjangID ?? '') ? 'selected' : '' }} value="{{ $raw->ID ?? '' }}">{{ $raw->Nama ?? '' }}</option>
											@endforeach
										</select>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div role="tabpanel" class="tab-pane fade" id="tab-upload-dokumen">
					<div class="card">
						<h5 class="card-header bg-primary text-white">{{ __('dosen.title') }} — Upload Dokumen</h5>
						<div class="card-body">
						<table>
							<tr>
								<td style="border: none; vertical-align: top;">
									<label class="col-form-label span3" style="text-align:left; font-weight: bold; font-size: 11pt; vertical-align: top;">KTP</label>
								</td>
								<td style="border: none; padding-left: 30px; padding-bottom: 10px;">
									<input name="KTP" id="KTP" type="file" class="form-control" style="width: 97%;">
									<br>
									<label class="col-form-label" style="text-align:left; font-size: 9.5pt; width: 100%;">Format File : .jpeg, .jpg, .png, .gif, .pdf</label>
									<label class="col-form-label" style="text-align:left; font-size: 9.5pt; width: 100%;">File Sebelumnya : {{ ($row->FileKTP ?? '') ? '&nbsp; <a class="btn btn-info" href="' . url('dev/dosen/'.($row->NIP ?? '').'/document/ktp/'.($row->FileKTP ?? '')) . '" target="_blank">Lihat</a>' : '(Tidak Ada)' }}</label>
								</td>
							</tr>
							<tr><td style="border: none;"><label class="col-form-label span3" style="font-weight: bold; font-size: 11pt;">Ijazah</label></td></tr>
							@foreach([['Ijazah', 'FileIjazah', 'S1'], ['Ijazah2', 'FileIjazah2', 'S2'], ['Ijazah3', 'FileIjazah3', 'S3']] as $ij)
							<tr>
								<td style="width: 32%; border: none; vertical-align: top;"><h5 style="padding-left: 40px; font-weight: bold;">{{ ['a.','b.','c.'][$loop->index] }} Ijazah {{ $ij[2] }}</h5></td>
								<td style="padding-left: 30px; padding-bottom: 10px; border: none;">
									<input name="{{ $ij[0] }}" id="{{ $ij[0] }}" type="file" class="form-control" style="width: 97%;">
									<label class="col-form-label" style="text-align:left; font-size: 9.5pt; width: 100%;">Format File : .jpeg, .jpg, .png, .gif, .pdf</label>
									<label class="col-form-label" style="text-align:left; width: 100%;">File Sebelumnya : {{ ($row->{$ij[1]} ?? '') ? '<a class="btn btn-info" href="'.url('dev/dosen/'.($row->NIP ?? '').'/document/ijazah/'.($row->{$ij[1]} ?? '')).'" target="_blank">Lihat</a>' : '(Tidak Ada)' }}</label>
								</td>
							</tr>
							@endforeach
							<tr><td style="border: none;"><label class="col-form-label" style="font-weight: bold; font-size: 11pt;">Transkrip</label></td></tr>
							@foreach([['Transkrip', 'FileTranskrip', 'S1'], ['Transkrip2', 'FileTranskrip2', 'S2'], ['Transkrip3', 'FileTranskrip3', 'S3']] as $tr)
							<tr>
								<td style="width: 32%; border: none; vertical-align: top;"><h5 style="font-weight: bold; padding-left: 40px;">{{ ['a.','b.','c.'][$loop->index] }} Transkrip {{ $tr[2] }}</h5></td>
								<td style="padding-left: 30px; padding-bottom: 10px; border: none;">
									<input name="{{ $tr[0] }}" id="{{ $tr[0] }}" type="file" class="form-control" style="width: 97%;">
									<label class="col-form-label" style="text-align:left; font-size: 9.5pt; width: 100%;">Format File : .jpeg, .jpg, .png, .gif, .pdf</label>
									<label class="col-form-label" style="text-align:left; width: 100%;">File Sebelumnya : {{ ($row->{$tr[1]} ?? '') ? '<a class="btn btn-info" href="'.url('dev/dosen/'.($row->NIP ?? '').'/document/transkrip/'.($row->{$tr[1]} ?? '')).'" target="_blank">Lihat</a>' : '(Tidak Ada)' }}</label>
								</td>
							</tr>
							@endforeach
							<tr>
								<td style="width: 32%; border: none; vertical-align: top;">
									<label class="col-form-label" style="font-weight: bold; font-size: 11pt;">Dokumen Lainnya</label>
								</td>
								<td style="padding-left: 30px; border: none; vertical-align: top;">
									<input name="Lainnya[]" id="Lainnya" type="file" class="form-control" style="width: 97%;" multiple>
									<label class="col-form-label" style="text-align:left; font-size: 9.5pt; width: 100%;">Format File : .jpeg, .jpg, .png, .gif, .pdf</label>
									<label class="col-form-label" style="text-align:left; font-size: 9.5pt; width: 100%;">File Sebelumnya :</label>
									<br><br>
									<table style="width: 100%;" align="left" class="table table-bordered">
										<thead class="bg-primary text-white">
											<tr><th>No</th><th>File</th><th colspan="2">Action</th></tr>
										</thead>
										<tbody id="dokumen_body">
										</tbody>
									</table>
								</td>
							</tr>
						</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</form>

@endsection

@push('scripts')
<script type="text/javascript">

function changekota(propinsi) {
	$("#KotaID").load("{{ url('propinsi/changekota') }}?PropinsiID="+propinsi+"&KotaID={{ $row->KotaID ?? '' }}");
}

changekota('{{ $row->PropinsiID ?? '' }}');

@if($save == 2 && $kota_dosen)
$('#KotaID').select2({
	data: [
	{
		id: '{{ ($kota_dosen->Negara ?? '') . '_' . ($kota_dosen->Kode_Propinsi ?? '') . '_' . ($kota_dosen->Kode_Kota ?? '') }}',
		text: '{{ $kota_dosen->Kota ?? '' }}'
	},
]});
@endif

$('.wilayah').select2({
	ajax: {
		url: '{{ url("propinsi/json_wilayah") }}',
		dataType: 'json',
		delay: 250,
		data: function (params) {
			return {
				q: params.term,
				page: params.page,
				group: '02',
				kode: '0',
				identitas: 'dosen',
			};
		},
		processResults: function (data,params) {
			params.page = params.page || 1;
			return {
				results: data.items,
			};
		},
		cache: true
	}
});

function savedata(formz){
	var alert_n = "";
	$("[data-required='true']").each(function(){
		var notif = $(this).data('alert');
		if( $(this).val() == '' ){
			alert_n += '<li style="text-align:left;">' + notif + '</li>';
		}
	});
	if(alert_n != ""){
		swal('Peringatan !','Masih ada data wajib yang belum diisi (Bertanda *).<br> Silahkan cek kembali form isian data !<br> <br><span style="display:block;text-align:left;font-weight:bold;">Data Yang Belum Diisi</span> <ul>'+alert_n+'</ul>','warning');
		return;	
	}

	var formData = new FormData(formz);
	$.ajax({
		type:'POST',
		url: $(formz).attr('action'),
		data:formData,
		cache:false,
		contentType: false,
		processData: false,		
		beforeSend: function(r){
		silahkantunggu();
		},
		success:function(data){
		if(data == 'gagal'){
			alertfail();
			berhasil();
		}else{	
			if({{ $save ?? 1 }} == '1')
			{
				window.location.href = "{{ url('dosen') }}";
			}
			
			if({{ $save ?? 1 }} == '2')
			{
				window.location.href = "{{ url('dosen/view/' . ($row->ID ?? '')) }}";
			}
			berhasil();
			alertsuccess();
		}
		},
		error: function(data){
			$(".btnSave").html('Simpan Data');
			$(".btnSave").removeAttr("disabled");
			$( ".alert-error" ).animate({ backgroundColor: "#ec9b9b" }, 1000 );
			$( ".alert-error" ).animate({ backgroundColor: "#df3d3d" }, 1000 );
			$( ".alert-error" ).animate({ backgroundColor: "#ec9b9b" }, 1000 );
			$( ".alert-error" ).animate({ backgroundColor: "#df3d3d" }, 1000 );
			
			$(".alert-error").show();
			$(".alert-error-content").html("Terjadi kesalahan. Silahkan coba lagi.");
			window.setTimeout(function() { $(".alert-error").slideUp( "slow" ); }, 6000);
		}
	});
}
	
function btnEdit(type, checkid) {
	$(".number").attr('disabled',true);
	$("input:text").attr('disabled',true);
	$("input:file").attr('disabled',true);
	$("input:radio").attr('disabled',true);
	$("button:submit").attr('disabled',true);
	$("select").attr('disabled',true);
	$("textarea").attr('disabled',true);
	$(".btnSave").css('display','none');
	
	if (checkid == 1) 
	{
		$(".number").removeAttr('disabled');
		$("input:text").removeAttr('disabled');
		$("input:file").removeAttr('disabled');
		$("input:radio").removeAttr('disabled');
		$("select").removeAttr('disabled');
		$("textarea").removeAttr('disabled');
		$("button:submit").removeAttr('disabled');
		$(".btnEdit").fadeOut(0);
		$(".btnSave").fadeIn(0);
	}
}
btnEdit({{ $save ?? 1 }});
	
function cekstat() {
	var a = $("#StatusPegawai option:selected").val();

	if (a == '2') {
		$("#cekstatdiv").hide();
		$("#JabatanStrukturalID").val('');
	} else {
		$("#cekstatdiv").show();
	}
}

$(".datepicker").datepicker({
	dateFormat: 'dd/mm/yy',
	yearRange: '1980:{{ date("Y") + 5 }}',
	changeMonth: true,
	changeYear: true
});
$( ".datepicker" ).css("margin-right","5px");

function show_level() {
	var jabatanstruktural = $("#JabatanStrukturalID").val();
	if(jabatanstruktural == '') {
		$("#level_user").hide();
	} else {
		$("#level_user").show();		
	}
}
</script>
@endpush
