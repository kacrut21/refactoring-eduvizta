	<p><?= $total_row ?></p>
	<div class="table-responsive">
	    <table class="table table-hover table-bordered tablesorter">
	        <thead class="bg-primary text-white">
	            <tr>
	                <td rowspan="2">No</td>
	                <td rowspan="2">Nomor Mahasiswa / NIM</td>
	                <td rowspan="2">Kode PT</td>
	                <td rowspan="2">Tahun Lulus</td>
	                <td rowspan="2">Kode Prodi</td>
	                <td rowspan="2">Nama</td>
	                <td rowspan="2">Nomor Telepon/HP</td>
	                <td rowspan="2">Alamat Email</td>
	                <td rowspan="2">NIK</td>
	                <td rowspan="2">NPWP</td>
	                <td rowspan="2">Jelaskan status Anda saat ini?</td>
	                <td rowspan="2">Dalam berapa bulan anda mendapatkan pekerjaan ? / Dalam berapa bulan setelah lulus anda memulai wiraswasta?</td>
	                <td rowspan="2">Berapa rata-rata pendapatan anda per bulan ? (take home pay)</td>
	                <td rowspan="2">Dimana lokasi tempat Anda bekerja?</td>
	                <td rowspan="2">Apa jenis perusahaan/instansi/institusi tempat anda bekerja sekarang?</td>
	                <td rowspan="2">Apa nama perusahaan/kantor tempat Anda bekerja?</td>
	                <td rowspan="2">Bila berwiraswasta, apa posisi/jabatan Anda saat ini ? <b>(Apabila F8 menjawab [3] Wiraswasta)</b></td>
	                <td rowspan="2">Apa tingkat tempat kerja Anda?</td>
	                <td colspan="4">Pertanyaan studi lanjut <b>(Apabila F8 menjawab [4] Melanjutkan Pendidikan)</b></td>
	                <td rowspan="2">Sebutkan sumberdana dalam pembiayaan kuliah? (bukan ketika Studi Lanjut)</i></td>
	                <td rowspan="2">Seberapa erat hubungan antara bidang studi dengan pekerjaan anda?</td>
	                <td rowspan="2">Tingkat pendidikan apa yang paling tepat/sesuai untuk pekerjaan anda saat ini?</td>
	                <td colspan="7">Pada saat lulus, pada tingkat mana kompetensi di bawah ini anda kuasai? (A)</td>
	                <td colspan="7">Pada saat ini, pada tingkat mana kompetensi di bawah ini diperlukan dalam pekerjaan? (B)</td>
	                <td colspan="7">Menurut anda seberapa besar penekanan pada metode pembelajaran di bawah ini dilaksanakan di program studi anda?</td>
	                <td rowspan="2">Kapan anda mulai mencari pekerjaan? Mohon pekerjaan sambilan tidak dimasukkan</td>
	                <td rowspan="2">Bagaimana anda mencari pekerjaan tersebut? Jawaban bisa lebih dari satu</td>
	                <td rowspan="2">Berapa perusahaan/instansi/institusi yang sudah anda lamar (lewat surat atau e-mail) sebelum anda memeroleh pekerjaan pertama?</td>
	                <td rowspan="2">Berapa banyak perusahaan/instansi/institusi yang merespons lamaran anda?</td>
	                <td rowspan="2">Berapa banyak perusahaan/instansi/institusi yang mengundang anda untuk wawancara?</td>
	                <td rowspan="2">Apakah anda aktif mencari pekerjaan dalam 4 minggu terakhir?</td>
	                <td rowspan="2">Jika menurut anda pekerjaan anda saat ini tidak sesuai dengan pendidikan anda, mengapa anda mengambilnya? Jawaban bisa lebih dari satu</td>
	            </tr>
	            <tr>
	                <td>Sumber Biaya</td>
	                <td>Perguruan Tinggi</td>
	                <td>Program Studi</td>
	                <td>Tanggal Masuk</td>
	                <td>Etika</td>
	                <td>Keahlian berdasarkan bidang ilmu</td>
	                <td>Bahasa Inggris</td>
	                <td>Penggunaan Teknologi Informasi</td>
	                <td>Komunikasi</td>
	                <td>Kerja sama tim</td>
	                <td>Pengembangan Diri</td>
	                <td>Etika</td>
	                <td>Keahlian berdasarkan bidang ilmu</td>
	                <td>Bahasa Inggris</td>
	                <td>Penggunaan Teknologi Informasi</td>
	                <td>Komunikasi</td>
	                <td>Kerja sama tim</td>
	                <td>Pengembangan Diri</td>
	                <td>Perkuliahan</td>
	                <td>Demonstrasi</td>
	                <td>Partisipasi dalam proyek riset</td>
	                <td>Magang</td>
	                <td>Praktikum</td>
	                <td>Kerja Lapangan</td>
	                <td>Diskusi</td>
	            </tr>
	        </thead>
	        <tbody>
	            <?php
                $nomor = 1;
                foreach ($query as $f) {
                    $kuis = json_decode($f->kuisioner, true);

                ?>
	                <tr>
	                    <td><?= $nomor++ ?></td>
	                    <td><?= $f->nim ?></td>
	                    <td><?= $f->kodept ?></td>
	                    <td><?= $f->tahunlulus ?></td>
	                    <td><?= $NamaProdi[$f->ProdiID] ?></td>
	                    <td><?= $f->nama ?></td>
	                    <td><?= $f->telp ?></td>
	                    <td><?= $f->email ?></td>
	                    <td><?= $f->nik ?></td>
	                    <td><?= $f->npwp ?></td>
	                    <td>
	                        <?php
                            if ($kuis['f8'] == '1') {
                                echo 'Bekerja (full time/part time)';
                            } elseif ($kuis['f8'] == '2') {
                                echo 'Belum memungkinkan bekerja';
                            } elseif ($kuis['f8'] == '3') {
                                echo 'Wiraswasta';
                            } elseif ($kuis['f8'] == '4') {
                                echo 'Melanjutkan Pendidikan';
                            } elseif ($kuis['f8'] == '5') {
                                echo 'Tidak Kerja tetapi sedang mencari kerja';
                            }
                            ?>
	                    </td>

	                    <td><?= empty($kuis['f502']) ? '0' : $kuis['f502'] ?> Bulan</td>
	                    <td><?= rupiah($kuis['f505']) ?></td>
	                    <td><?= get_wilayah($kuis['f5a1'])->Propinsi ?>
	                        <hr><?= get_wilayah($kuis['f5a2'])->Kota ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f1101'] == '1') {
                                echo 'Instansi pemerintah';
                            } elseif ($kuis['f1101'] == '2') {
                                echo 'Organisasi non-profit/Lembaga Swadaya Masyarakat';
                            } elseif ($kuis['f1101'] == '3') {
                                echo 'Perusahaan swasta';
                            } elseif ($kuis['f1101'] == '4') {
                                echo 'Wiraswasta/perusahaan sendiri';
                            } elseif ($kuis['f1101'] == '5') {
                                echo $kuis['f1102'];
                            } elseif ($kuis['f1101'] == '6') {
                                echo 'BUMN/BUMD';
                            } elseif ($kuis['f1101'] == '7') {
                                echo 'Institusi/Organisasi Multilateral';
                            }
                            ?>
	                    </td>
	                    <td><?= $kuis['f5b'] ?></td>
	                    <td>
	                        <?php
                            if ($kuis['f5c'] == '1') {
                                echo 'Founder';
                            } elseif ($kuis['f5c'] == '2') {
                                echo 'Co-Founder';
                            } elseif ($kuis['f5c'] == '3') {
                                echo 'Staff';
                            } elseif ($kuis['f5c'] == '4') {
                                echo 'Freelance/Kerja Lepas';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f5d'] == '1') {
                                echo 'Lokal/wilayah/wiraswasta tidak berbadan hukum';
                            } elseif ($kuis['f5d'] == '2') {
                                echo 'Nasional/wiraswasta berbadan hukum';
                            } elseif ($kuis['f5d'] == '3') {
                                echo 'Multinasional/internasional';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f18a'] == '1') {
                                echo 'Biaya Sendiri';
                            } elseif ($kuis['f18a'] == '2') {
                                echo 'Beasiswa';
                            }
                            ?>
	                    </td>
	                    <td><?= $kuis['f18b'] ?></td>
	                    <td><?= $kuis['f18c'] ?></td>
	                    <td><?= tgl($kuis['f18d']) ?></td>
	                    <td>
	                        <?php
                            if ($kuis['f1201'] == '1') {
                                echo 'Biaya Sendiri / Keluarga';
                            } elseif ($kuis['f1201'] == '2') {
                                echo 'Beasiswa ADIK';
                            } elseif ($kuis['f1201'] == '3') {
                                echo 'Beasiswa BIDIKMISI';
                            } elseif ($kuis['f1201'] == '4') {
                                echo 'Beasiswa PPA';
                            } elseif ($kuis['f1201'] == '5') {
                                echo 'Beasiswa AFIRMASI';
                            } elseif ($kuis['f1201'] == '6') {
                                echo 'Beasiswa Perusahaan/Swasta';
                            } elseif ($kuis['f1201'] == '7') {
                                echo $kuis['f1202'];
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f14'] == '1') {
                                echo 'Sangat Erat';
                            } elseif ($kuis['f14'] == '2') {
                                echo 'Erat';
                            } elseif ($kuis['f14'] == '3') {
                                echo 'Cukup Erat';
                            } elseif ($kuis['f14'] == '4') {
                                echo 'Kurang Erat';
                            } elseif ($kuis['f14'] == '5') {
                                echo 'Tidak Sama Sekali';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f15'] == '1') {
                                echo 'Setingkat Lebih Tinggi';
                            } elseif ($kuis['f15'] == '2') {
                                echo 'Tingkat yang Sama';
                            } elseif ($kuis['f15'] == '3') {
                                echo 'Setingkat Lebih Rendah';
                            } elseif ($kuis['f15'] == '4') {
                                echo 'Tidak Perlu Pendidikan Tinggi';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f1761'] == '1' or $kuis['f1761'] == '2') {
                                echo 'Sangat Rendah';
                            } elseif ($kuis['f1761'] == '4' or $kuis['f1761'] == '5') {
                                echo 'Sangat Tinggi';
                            } else {
                                echo 'Sedang';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f1763'] == '1' or $kuis['f1763'] == '2') {
                                echo 'Sangat Rendah';
                            } elseif ($kuis['f1763'] == '4' or $kuis['f1763'] == '5') {
                                echo 'Sangat Tinggi';
                            } else {
                                echo 'Sedang';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f1765'] == '1' or $kuis['f1765'] == '2') {
                                echo 'Sangat Rendah';
                            } elseif ($kuis['f1765'] == '4' or $kuis['f1765'] == '5') {
                                echo 'Sangat Tinggi';
                            } else {
                                echo 'Sedang';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f1767'] == '1' or $kuis['f1767'] == '2') {
                                echo 'Sangat Rendah';
                            } elseif ($kuis['f1767'] == '4' or $kuis['f1767'] == '5') {
                                echo 'Sangat Tinggi';
                            } else {
                                echo 'Sedang';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f1769'] == '1' or $kuis['f1769'] == '2') {
                                echo 'Sangat Rendah';
                            } elseif ($kuis['f1769'] == '4' or $kuis['f1769'] == '5') {
                                echo 'Sangat Tinggi';
                            } else {
                                echo 'Sedang';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f1771'] == '1' or $kuis['f1771'] == '2') {
                                echo 'Sangat Rendah';
                            } elseif ($kuis['f1771'] == '4' or $kuis['f1771'] == '5') {
                                echo 'Sangat Tinggi';
                            } else {
                                echo 'Sedang';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f1773'] == '1' or $kuis['f1773'] == '2') {
                                echo 'Sangat Rendah';
                            } elseif ($kuis['f1773'] == '4' or $kuis['f1773'] == '5') {
                                echo 'Sangat Tinggi';
                            } else {
                                echo 'Sedang';
                            }
                            ?>
	                    </td>

	                    <!-- batas -->

	                    <td>
	                        <?php
                            if ($kuis['f1762'] == '1' or $kuis['f1762'] == '2') {
                                echo 'Sangat Rendah';
                            } elseif ($kuis['f1762'] == '4' or $kuis['f1762'] == '5') {
                                echo 'Sangat Tinggi';
                            } else {
                                echo 'Sedang';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f1764'] == '1' or $kuis['f1764'] == '2') {
                                echo 'Sangat Rendah';
                            } elseif ($kuis['f1764'] == '4' or $kuis['f1764'] == '5') {
                                echo 'Sangat Tinggi';
                            } else {
                                echo 'Sedang';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f1766'] == '1' or $kuis['f1766'] == '2') {
                                echo 'Sangat Rendah';
                            } elseif ($kuis['f1766'] == '4' or $kuis['f1766'] == '5') {
                                echo 'Sangat Tinggi';
                            } else {
                                echo 'Sedang';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f1768'] == '1' or $kuis['f1768'] == '2') {
                                echo 'Sangat Rendah';
                            } elseif ($kuis['f1768'] == '4' or $kuis['f1768'] == '5') {
                                echo 'Sangat Tinggi';
                            } else {
                                echo 'Sedang';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f1770'] == '1' or $kuis['f1770'] == '2') {
                                echo 'Sangat Rendah';
                            } elseif ($kuis['f1770'] == '4' or $kuis['f1770'] == '5') {
                                echo 'Sangat Tinggi';
                            } else {
                                echo 'Sedang';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f1772'] == '1' or $kuis['f1772'] == '2') {
                                echo 'Sangat Rendah';
                            } elseif ($kuis['f1772'] == '4' or $kuis['f1772'] == '5') {
                                echo 'Sangat Tinggi';
                            } else {
                                echo 'Sedang';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f1774'] == '1' or $kuis['f1774'] == '2') {
                                echo 'Sangat Rendah';
                            } elseif ($kuis['f1774'] == '4' or $kuis['f1774'] == '5') {
                                echo 'Sangat Tinggi';
                            } else {
                                echo 'Sedang';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f21'] == '1') {
                                echo 'Sangat Besar';
                            } elseif ($kuis['f21'] == '2') {
                                echo 'Besar';
                            } elseif ($kuis['f21'] == '3') {
                                echo 'Cukup Besar';
                            } elseif ($kuis['f21'] == '4') {
                                echo 'Kurang';
                            } elseif ($kuis['f21'] == '5') {
                                echo 'Tidak Sama Sekali';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f22'] == '1') {
                                echo 'Sangat Besar';
                            } elseif ($kuis['f22'] == '2') {
                                echo 'Besar';
                            } elseif ($kuis['f22'] == '3') {
                                echo 'Cukup Besar';
                            } elseif ($kuis['f22'] == '4') {
                                echo 'Kurang';
                            } elseif ($kuis['f22'] == '5') {
                                echo 'Tidak Sama Sekali';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f23'] == '1') {
                                echo 'Sangat Besar';
                            } elseif ($kuis['f23'] == '2') {
                                echo 'Besar';
                            } elseif ($kuis['f23'] == '3') {
                                echo 'Cukup Besar';
                            } elseif ($kuis['f23'] == '4') {
                                echo 'Kurang';
                            } elseif ($kuis['f23'] == '5') {
                                echo 'Tidak Sama Sekali';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f24'] == '1') {
                                echo 'Sangat Besar';
                            } elseif ($kuis['f24'] == '2') {
                                echo 'Besar';
                            } elseif ($kuis['f24'] == '3') {
                                echo 'Cukup Besar';
                            } elseif ($kuis['f24'] == '4') {
                                echo 'Kurang';
                            } elseif ($kuis['f24'] == '5') {
                                echo 'Tidak Sama Sekali';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f25'] == '1') {
                                echo 'Sangat Besar';
                            } elseif ($kuis['f25'] == '2') {
                                echo 'Besar';
                            } elseif ($kuis['f25'] == '3') {
                                echo 'Cukup Besar';
                            } elseif ($kuis['f25'] == '4') {
                                echo 'Kurang';
                            } elseif ($kuis['f25'] == '5') {
                                echo 'Tidak Sama Sekali';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f26'] == '1') {
                                echo 'Sangat Besar';
                            } elseif ($kuis['f26'] == '2') {
                                echo 'Besar';
                            } elseif ($kuis['f26'] == '3') {
                                echo 'Cukup Besar';
                            } elseif ($kuis['f26'] == '4') {
                                echo 'Kurang';
                            } elseif ($kuis['f26'] == '5') {
                                echo 'Tidak Sama Sekali';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f27'] == '1') {
                                echo 'Sangat Besar';
                            } elseif ($kuis['f27'] == '2') {
                                echo 'Besar';
                            } elseif ($kuis['f27'] == '3') {
                                echo 'Cukup Besar';
                            } elseif ($kuis['f27'] == '4') {
                                echo 'Kurang';
                            } elseif ($kuis['f27'] == '5') {
                                echo 'Tidak Sama Sekali';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f301'] == '1') {
                                echo 'Kira - Kira ' . $kuis['f302'] . '  bulan sebelum  lulus';
                            } elseif ($kuis['f301'] == '2') {
                                echo 'Kira - Kira ' . $kuis['f303'] . '  bulan sesudah lulus';
                            } else {
                                echo 'Saya tidak mencari kerja';
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f401']) {
                                echo 'Melalui iklan di koran/majalah, brosur <hr>';
                            }
                            if ($kuis['f402']) {
                                echo 'Melamar ke perusahaan tanpa mengetahui lowongan yang ada <hr>';
                            }
                            if ($kuis['f403']) {
                                echo 'Pergi ke bursa/pameran kerja <hr>';
                            }
                            if ($kuis['f404']) {
                                echo 'Mencari lewat internet/iklan online/milis <hr>';
                            }
                            if ($kuis['f405']) {
                                echo 'Dihubungi oleh perusahaan <hr>';
                            }
                            if ($kuis['f406']) {
                                echo 'Menghubungi Kemenakertrans <hr>';
                            }
                            if ($kuis['f407']) {
                                echo 'Menghubungi agen tenaga kerja komersial/swasta <hr>';
                            }
                            if ($kuis['f408']) {
                                echo 'Memeroleh informasi dari pusat/kantor pengembangan karir fakultas/universitas <hr>';
                            }
                            if ($kuis['f409']) {
                                echo 'Menghubungi kantor kemahasiswaan/hubungan alumni <hr>';
                            }
                            if ($kuis['f4010']) {
                                echo 'Membangun jejaring (network) sejak masih kuliah <hr>';
                            }
                            if ($kuis['f4011']) {
                                echo 'Melalui relasi (misalnya dosen, orang tua, saudara, teman, dll.) <hr>';
                            }
                            if ($kuis['f4012']) {
                                echo 'Membangun bisnis sendiri  <hr>';
                            }
                            if ($kuis['f4013']) {
                                echo 'Melalui penempatan kerja atau magang <hr>';
                            }
                            if ($kuis['f4014']) {
                                echo 'Bekerja di tempat yang sama dengan tempat kerja semasa kuliah <hr>';
                            }
                            if ($kuis['f4016']) {
                                echo $kuis['f4016'];
                            }
                            ?>
	                    </td>
	                    <td><?= $kuis['f6'] ?> perusahaan/instansi/institusi</td>
	                    <td><?= $kuis['f7'] ?> perusahaan/instansi/institusi</td>
	                    <td><?= $kuis['f7a'] ?> perusahaan/instansi/institusi</td>
	                    <td>
	                        <?php
                            if ($kuis['f1001'] == '1') {
                                echo 'Tidak';
                            } elseif ($kuis['f1001'] == '2') {
                                echo 'Tidak, tapi saya sedang menunggu hasil lamaran kerja';
                            } elseif ($kuis['f1001'] == '3') {
                                echo 'Ya, saya akan mulai bekerja dalam 2 minggu ke depan';
                            } elseif ($kuis['f1001'] == '4') {
                                echo 'Ya, tapi saya belum pasti akan bekerja dalam 2 minggu ke depan';
                            } elseif ($kuis['f1001'] == '5') {
                                echo $kuis['f1002'];
                            }
                            ?>
	                    </td>
	                    <td>
	                        <?php
                            if ($kuis['f1601'] == '1') {
                                echo 'Pertanyaan tidak sesuai; pekerjaan saya sekarang sudah sesuai dengan pendidikan saya.  <hr>';
                            }
                            if ($kuis['f1602'] == '2') {
                                echo 'Saya belum mendapatkan pekerjaan yang lebih sesuai. <hr>';
                            }
                            if ($kuis['f1603'] == '3') {
                                echo 'Di pekerjaan ini saya memeroleh prospek karir yang baik. <hr>';
                            }
                            if ($kuis['f1604'] == '4') {
                                echo 'Saya lebih suka bekerja di area pekerjaan yang tidak ada hubungannya dengan pendidikan saya. <hr>';
                            }
                            if ($kuis['f1605'] == '5') {
                                echo 'Saya dipromosikan ke posisi yang kurang berhubungan dengan pendidikan saya dibanding posisi sebelumnya. <hr>';
                            }
                            if ($kuis['f1606'] == '6') {
                                echo 'Saya dapat memeroleh pendapatan yang lebih tinggi di pekerjaan ini. <hr>';
                            }
                            if ($kuis['f1607'] == '7') {
                                echo 'Pekerjaan saya saat ini lebih aman/terjamin/secure <hr>';
                            }
                            if ($kuis['f1608'] == '8') {
                                echo 'Pekerjaan saya saat ini lebih menarik <hr>';
                            }
                            if ($kuis['f1609'] == '9') {
                                echo 'Pekerjaan saya saat ini lebih memungkinkan saya mengambil pekerjaan tambahan/jadwal yang fleksibel, dll. <hr>';
                            }
                            if ($kuis['f1610'] == '10') {
                                echo 'Pekerjaan saya saat ini lokasinya lebih dekat dari rumah saya. <hr>';
                            }
                            if ($kuis['f1611'] == '11') {
                                echo 'Pekerjaan saya saat ini dapat lebih menjamin kebutuhan keluarga saya. <hr>';
                            }
                            if ($kuis['f1612'] == '12') {
                                echo 'Pada awal meniti karir ini, saya harus menerima pekerjaan yang tidak berhubungan dengan pendidikan saya. <hr>';
                            }
                            if ($kuis['f1613'] == '13') {
                                echo $kuis['f1614'];
                            }
                            ?>
	                    </td>
	                </tr>
	            <?php } ?>
	        </tbody>
	    </table>
	</div>
