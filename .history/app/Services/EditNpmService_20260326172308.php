<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class EditNpmService
{
    public function getMahasiswaById($mhswID)
    {
        return DB::table('mahasiswa')->where('ID', $mhswID)->first();
    }

    public function save(array $post): array
    {
        $status = 0;
        $message = 'Data gagal diupdate.';

        $list_tabel_update = [
            'rencanastudi' => 'NPM',
            'nilai' => 'NPM',
            'tagihan_mahasiswa' => 'NPM',
            'skripsi' => 'NIM',
            'pengajuan_proposal' => 'NIM',
            'mahasiswa_pkl' => 'NIM',
            'mahasiswa_komprehensif' => 'NIM',
            'mahasiswa_kkn' => 'NIM',
            'feeder_data_mahasiswa' => 'nim',
            'feeder_data_krs' => 'nim',
            'feeder_data_nilai' => 'nim',
            'feeder_data_nilai_transfer' => 'nim',
            'draft_tagihan_mahasiswa' => 'NPM',
            'pengajuan_pembayaran' => 'NPM',
            'rencanastudi_waiting' => 'NPM',
            'checkout_rencanastudi' => 'NPM',
            'rekomendasi_batal_rencanastudi' => 'NPM',
            'setup_mahasiswa_diskon_sampai_lulus' => 'NPM',
            'mahasiswa_diskon' => 'NPM',
        ];

        $list_foreign_update = [
            'rencanastudi' => 'MhswID',
            'nilai' => 'MhswID',
            'tagihan_mahasiswa' => 'MhswID',
            'skripsi' => 'MhswID',
            'pengajuan_proposal' => 'MhswID',
            'mahasiswa_pkl' => 'MhswID',
            'mahasiswa_komprehensif' => 'MhswID',
            'mahasiswa_kkn' => 'MhswID',
            'feeder_data_mahasiswa' => 'MhswID',
            'feeder_data_krs' => 'MhswID',
            'feeder_data_nilai' => 'MhswID',
            'feeder_data_nilai_transfer' => 'MhswID',
            'draft_tagihan_mahasiswa' => 'MhswID',
            'pengajuan_pembayaran' => 'MhswID',
            'rencanastudi_waiting' => 'MhswID',
            'checkout_rencanastudi' => 'MhswID',
            'rekomendasi_batal_rencanastudi' => 'MhswID',
            'setup_mahasiswa_diskon_sampai_lulus' => 'MhswID',
            'mahasiswa_diskon' => 'MhswID',
        ];

        $list_table_cicilan = [
            'cicilan_tagihan_mahasiswa' => 'tagihan_mahasiswa',
            'cicilan_tagihan_mahasiswa_detail' => 'tagihan_mahasiswa_detail',
            'cicilan_tagihan_mahasiswa_semester' => 'tagihan_mahasiswa_semester',
            'cicilan_tagihan_mahasiswa_termin' => 'tagihan_mahasiswa_termin',
            'cicilan_tagihan_mahasiswa_termin_semester' => 'tagihan_mahasiswa_termin_semester',
            'cicilan_tagihan_mahasiswa_termin_total' => 'tagihan_mahasiswa_termin_total',
        ];

        $foreignkey_table_cicilan = [
            'cicilan_tagihan_mahasiswa' => 'TagihanMahasiswaID',
            'cicilan_tagihan_mahasiswa_detail' => 'TagihanMahasiswaDetailID',
            'cicilan_tagihan_mahasiswa_semester' => 'TagihanMahasiswaSemesterID',
            'cicilan_tagihan_mahasiswa_termin' => 'TagihanMahasiswaTerminID',
            'cicilan_tagihan_mahasiswa_termin_semester' => 'TagihanMahasiswaTerminSemesterID',
            'cicilan_tagihan_mahasiswa_termin_total' => 'TagihanMahasiswaTerminTotalID',
        ];

        $MhswID = $post['MhswID'] ?? '';
        $NPMBaru = $post['NPMBaru'] ?? '';

        if (!empty($MhswID) && !empty($NPMBaru)) {
            $mhsw = $this->getMahasiswaById($MhswID);

            $akses = 0;

            $cek_npm_ada = DB::table('mahasiswa')
                ->where('NPM', $NPMBaru)
                ->where('ID', '!=', $MhswID)
                ->first();

            if (empty($cek_npm_ada)) {
                $akses = 1;
            } else {
                $message = 'Mahasiswa lain dengan NPM ini sudah ada!';
            }

            if (!empty($mhsw) && $akses == 1) {
                $upd_mhsw['NPM'] = $NPMBaru;

                $run = DB::table('mahasiswa')
                    ->where('ID', $mhsw->ID)
                    ->update($upd_mhsw);

                if ($run) {
                    $ins_log = [];
                    $ins_log['MhswID'] = $mhsw->ID;
                    $ins_log['NPMLama'] = $mhsw->NPM;
                    $ins_log['NPMBaru'] = $NPMBaru;
                    $ins_log['createdAt'] = date('Y-m-d H:i:s');
                    $ins_log['UserID'] = Session::get('UserID');

                    DB::table('log_editnpm')->insert($ins_log);

                    $update_user['Nama'] = $NPMBaru;
                    $update_user['Password'] = md5($NPMBaru);
                    DB::table('user')
                        ->where('EntityID', $mhsw->ID)
                        ->where('TabelUserID', '4')
                        ->update($update_user);

                    foreach ($list_table_cicilan as $table_cicilan => $referensi_table) {
                        $list_id_table = DB::select('SELECT ID FROM ' . $referensi_table . ' WHERE MhswID = ?', [$MhswID]);

                        foreach ($list_id_table as $index => $value) {
                            $nama_foreign_key = $foreignkey_table_cicilan[$table_cicilan];

                            DB::table($table_cicilan)
                                ->where($nama_foreign_key, $mhsw->ID)
                                ->update($upd_mhsw);
                        }
                    }

                    $from_path = CLIENT_PATH . '/mahasiswa/' . $mhsw->NPM;
                    $to_path = CLIENT_PATH . '/mahasiswa/' . $NPMBaru;
                    rename($from_path, $to_path);

                    $table = null;
                    foreach ($list_tabel_update as $tabel => $nama_field) {
                        $nama_foreign_key = $list_foreign_update[$tabel];

                        if (!empty($nama_foreign_key) && !empty($table) && !empty($nama_field)) {
                            $upd_lainnya = [];

                            $upd_lainnya[$nama_field] = $NPMBaru;
                            DB::table($tabel)
                                ->where($nama_foreign_key, $mhsw->ID)
                                ->update($upd_lainnya);
                        }
                    }

                    $status = 1;
                }
            }
        }

        if ($status == 1) {
            $message = 'Data berhasil diupdate';
        }

        $response = [];
        $response['status'] = $status;
        $response['message'] = $message;

        return $response;
    }
}
