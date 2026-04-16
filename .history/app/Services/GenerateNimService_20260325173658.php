<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class GenerateNimService
{
    protected string $dbAisName;
    protected string $apiUrl;

    public function __construct()
    {
        $this->dbAisName = (string) env('DB_AIS_NAME', DB::getDatabaseName());
        $this->apiUrl = rtrim((string) env('API_URL', ''), '/');
    }

    public function get_data($limit, $offset, $programID = '', $prodiID = '', $tahunMasuk = '', $jenisMhsw = '', $keyword = '', $orderby = '', $descasc = '')
    {
        $query = $this->buildDataQuery($programID, $prodiID, $tahunMasuk, $jenisMhsw, $keyword, $orderby, $descasc);

        if ($limit !== null) {
            $query->limit($limit);
        }

        if ($offset !== null) {
            $query->offset($offset);
        }

        return $query->get();
    }

    public function count_all($programID = '', $prodiID = '', $tahunMasuk = '', $jenisMhsw = '', $keyword = '', $orderby = '', $descasc = '')
    {
        return $this->buildDataQuery($programID, $prodiID, $tahunMasuk, $jenisMhsw, $keyword, $orderby, $descasc)
            ->get()
            ->count();
    }

    public function get_tahun()
    {
        return DB::select(
            "SELECT mahasiswa.TahunMasuk AS TahunMasuk
             FROM {$this->dbAisName}.mahasiswa
             INNER JOIN pmb_tbl_gelombang_detail ON pmb_tbl_gelombang_detail.id = mahasiswa.gelombang_detail_pmb
             INNER JOIN pmb_tbl_gelombang ON pmb_tbl_gelombang.id = pmb_tbl_gelombang_detail.gelombang_id
             WHERE mahasiswa.statusregistrasi_pmb = '1' AND mahasiswa.jenis_mhsw = 'calon'
             GROUP BY mahasiswa.TahunMasuk"
        );
    }

    public function get_jenis_mhsw()
    {
        return DB::table('mahasiswa')->groupBy('jenis_mhsw')->get();
    }

    public function getPendaftarById($id)
    {
        return DB::table("{$this->dbAisName}.mahasiswa")
            ->where('ID', $id)
            ->first();
    }

    public function generateNIM($id): array
    {
        if (empty($id)) {
            return [
                'status' => 0,
                'message' => 'ID mahaiswa tidak ada !',
            ];
        }

        $noujian = get_field($id, 'mahasiswa', 'noujian_pmb');
        if (empty($noujian)) {
            return [
                'status' => 0,
                'message' => 'Nomor Ujian tidak ada !',
            ];
        }

        if ($this->apiUrl === '') {
            return [
                'status' => 0,
                'message' => 'API URL Generate NIM belum dikonfigurasi.',
            ];
        }

        $response = Http::timeout(30)->acceptJson()->get($this->apiUrl . '/getNIMPMB/', [
            'ID' => $id,
        ]);

        if (!$response->successful()) {
            return [
                'status' => 0,
                'message' => 'Generate NIM API gagal diakses. HTTP ' . $response->status(),
            ];
        }

        $data = $response->json();
        if (!is_array($data)) {
            return [
                'status' => 0,
                'message' => 'Response Generate NIM API tidak valid.',
            ];
        }

        return [
            'status' => (int) ($data['status'] ?? 0),
            'message' => $data['message'] ?? 'Generate NIM gagal diproses.',
        ];
    }

    protected function buildDataQuery($programID = '', $prodiID = '', $tahunMasuk = '', $jenisMhsw = '', $keyword = '', $orderby = '', $descasc = '')
    {
        $user = DB::table('user')->where('ID', Session::get('UserID'))->first();
        $arrProdi = !empty($user?->ProdiID) ? explode(',', $user->ProdiID) : null;
        $levelKode = array_filter(explode(',', (string) Session::get('LevelKode')));

        $query = DB::table("{$this->dbAisName}.mahasiswa as mahasiswa")
            ->selectRaw(
                'mahasiswa.id AS ID,
                jenis_pendaftaran.Nama AS statuspindahan,
                mahasiswa.Nama,
                IF(mahasiswa.jenis_mhsw = "mhsw", 1, 0) as generate,
                mahasiswa.noujian_pmb,
                program.Nama AS nama_program,
                CONCAT(jenjang.Nama, "-", programstudi.Nama) AS nama_prodi,
                CONCAT(jenjang_lulus.Nama, "-", programstudi_lulus.Nama) AS nama_prodi_lulus,
                CONCAT(pmb_tbl_gelombang.Nama, " - ", "Rp.", pmb_tbl_gelombang_detail.biaya) AS nama_gelombang,
                mahasiswa.TahunMasuk as tahun,
                mahasiswa.TglBuat as TglBuat,
                mahasiswa.StatusPindahan as JenisMhsw,
                mahasiswa.KotaID as Kota,
                mahasiswa.SekolahID as Sekolah,
                mahasiswa.userid_pmb as agent,
                mahasiswa.NPM'
            );

        if ($programID) {
            $query->where('program.ID', $programID);
        }

        if ($prodiID) {
            $prodiIds = explode(',', $prodiID);
            $query->where(function ($builder) use ($prodiIds) {
                $builder->whereIn('programstudi.ID', $prodiIds)
                    ->orWhereIn('programstudi_lulus.ID', $prodiIds);
            });
        } elseif (!in_array('SPR', $levelKode, true) && $arrProdi) {
            $query->where(function ($builder) use ($arrProdi) {
                $builder->whereIn('programstudi.ID', $arrProdi)
                    ->orWhereIn('programstudi_lulus.ID', $arrProdi);
            });
        }

        if ($tahunMasuk) {
            $query->where('mahasiswa.TahunMasuk', $tahunMasuk);
        }

        if ($jenisMhsw) {
            $query->where('mahasiswa.jenis_mhsw', $jenisMhsw);
        }

        if ($keyword) {
            $safeKeyword = '%' . $keyword . '%';
            $query->where(function ($builder) use ($safeKeyword) {
                $builder->where('mahasiswa.Nama', 'like', $safeKeyword)
                    ->orWhere('mahasiswa.noujian_pmb', 'like', $safeKeyword)
                    ->orWhere('mahasiswa.NPM', 'like', $safeKeyword);
            });
        }

        $clientPrefix = defined('CLIENT_PREFIX') ? constant('CLIENT_PREFIX') : null;

        if ($clientPrefix === 'universitaspancasakti') {
            $query->leftJoin("{$this->dbAisName}.tagihan_mahasiswa as tagihan_mahasiswa", function ($join) {
                $join->on('tagihan_mahasiswa.MhswID', '=', 'mahasiswa.ID')
                    ->where('tagihan_mahasiswa.JenisBiayaID', '!=', 32);
            });
        } else {
            $query->join("{$this->dbAisName}.tagihan_mahasiswa as tagihan_mahasiswa", function ($join) {
                $join->on('tagihan_mahasiswa.MhswID', '=', 'mahasiswa.ID')
                    ->where('tagihan_mahasiswa.JenisBiayaID', '!=', 32);
            });
            $query->havingRaw('(SUM(tagihan_mahasiswa.TotalCicilan) > 0 OR SUM(tagihan_mahasiswa.Jumlah) = 0)');
        }

        $query->join("{$this->dbAisName}.program as program", 'program.ID', '=', 'mahasiswa.ProgramID')
            ->join("{$this->dbAisName}.programstudi as programstudi", 'programstudi.ID', '=', 'mahasiswa.pilihan1')
            ->leftJoin("{$this->dbAisName}.programstudi as programstudi_lulus", 'programstudi_lulus.ID', '=', 'mahasiswa.prodilulus_pmb')
            ->join("{$this->dbAisName}.jenjang as jenjang", 'jenjang.ID', '=', 'programstudi.JenjangID')
            ->leftJoin("{$this->dbAisName}.jenjang as jenjang_lulus", 'jenjang_lulus.ID', '=', 'programstudi_lulus.JenjangID')
            ->join("{$this->dbAisName}.pmb_tbl_gelombang_detail as pmb_tbl_gelombang_detail", 'pmb_tbl_gelombang_detail.id', '=', 'mahasiswa.gelombang_detail_pmb')
            ->join("{$this->dbAisName}.pmb_tbl_gelombang as pmb_tbl_gelombang", 'pmb_tbl_gelombang.id', '=', 'pmb_tbl_gelombang_detail.gelombang_id')
            ->leftJoin("{$this->dbAisName}.jenis_pendaftaran as jenis_pendaftaran", 'jenis_pendaftaran.Kode', '=', 'mahasiswa.StatusPindahan')
            ->where('mahasiswa.statuslulus_pmb', 1)
            ->groupBy('mahasiswa.ID');

        $allowedOrder = [
            'mahasiswa.Nama',
            'mahasiswa.noujian_pmb',
            'mahasiswa.NPM',
        ];
        $direction = strtoupper($descasc) === 'DESC' ? 'DESC' : 'ASC';

        if ($orderby && in_array($orderby, $allowedOrder, true)) {
            $query->orderBy($orderby, $direction);
        } else {
            $query->orderBy('mahasiswa.noujian_pmb', 'ASC');
        }

        return $query;
    }
}
