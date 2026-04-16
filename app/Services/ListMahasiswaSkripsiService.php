<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ListMahasiswaSkripsiService
{
    public function getDataTahunSemester()
    {
        return DB::table('tahun')
            ->select('ID', 'TahunID', 'Nama', 'Semester', 'ProsesBuka')
            ->orderBy('TahunID', 'DESC')
            ->get();
    }

    public function getDataTahunAngkatan()
    {
        return DB::table('mahasiswa')
            ->select('TahunMasuk')
            ->where('TahunMasuk', '!=', '')
            ->groupBy('TahunMasuk')
            ->orderBy('TahunMasuk', 'DESC')
            ->get();
    }

    public function getData($limit, $offset, $TahunMasuk = '', $TahunID = '', $ProgramID = '', $ProdiID = '', $keyword = '', $PengajuanProposal = '')
    {
        $query = $this->baseDataQuery($TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword, $PengajuanProposal)
            ->orderBy('mahasiswa.NPM');

        if ($limit !== null && $limit !== '') {
            $query->limit((int) $limit);

            if ($offset !== null && $offset !== '') {
                $query->offset((int) $offset);
            }
        }

        return $query->get();
    }

    public function countData($TahunMasuk = '', $TahunID = '', $ProgramID = '', $ProdiID = '', $keyword = '', $PengajuanProposal = '')
    {
        return $this->baseCountQuery($TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword, $PengajuanProposal)
            ->get()
            ->count();
    }

    public function getListDosenPembimbingSkripsi($TahunID)
    {
        return DB::table('dosen as b')
            ->selectRaw("b.ID,b.Nama,b.NIP,b.NIDN,b.Title,b.Gelar,count(a.MhswID) as JumlahBimbingan")
            ->leftJoin('skripsi as a', function ($join) use ($TahunID) {
                $join->on('a.PembimbingSkripsi', '=', 'b.ID');
                if ($this->hasFilterValue($TahunID)) {
                    $join->where('a.TahunID', '=', $TahunID);
                }
            })
            ->where('Nama', 'not like', '%-%')
            ->groupBy('b.ID', 'b.Nama', 'b.NIP', 'b.NIDN', 'b.Title', 'b.Gelar')
            ->orderBy('b.Nama', 'ASC')
            ->get();
    }

    public function getListDosenPembimbingProposal($TahunID)
    {
        return DB::table('dosen as b')
            ->selectRaw("b.ID,b.Nama,b.NIP,b.NIDN,b.Title,b.Gelar,count(a.MhswID) as JumlahBimbingan")
            ->leftJoin('skripsi as a', function ($join) use ($TahunID) {
                $join->on('a.PembimbingProposal', '=', 'b.ID');
                if ($this->hasFilterValue($TahunID)) {
                    $join->where('a.TahunID', '=', $TahunID);
                }
            })
            ->where('Nama', 'not like', '%-%')
            ->groupBy('b.ID', 'b.Nama', 'b.NIP', 'b.NIDN', 'b.Title', 'b.Gelar')
            ->orderBy('b.Nama', 'ASC')
            ->get();
    }

    public function getListDosenDosenKBK($TahunID)
    {
        return DB::table('karyawan as b')
            ->selectRaw("b.ID,b.Nama,b.NIP,'' as NIDN,b.Title,b.Gelar,count(a.MhswID) as JumlahBimbingan")
            ->leftJoin('skripsi as a', function ($join) use ($TahunID) {
                $join->on('a.DosenKBK', '=', 'b.ID');
                if ($this->hasFilterValue($TahunID)) {
                    $join->where('a.TahunID', '=', $TahunID);
                }
            })
            ->join('user', function ($join) {
                $join->on('user.EntityID', '=', 'b.ID')
                    ->where('user.TabelUserID', '=', 1);
            })
            ->join('leveluser', function ($join) {
                $join->on('leveluser.UserID', '=', 'user.ID')
                    ->where('leveluser.LevelID', '=', 19);
            })
            ->where('b.Nama', 'not like', '%-%')
            ->groupBy('b.ID', 'b.Nama', 'b.NIP', 'b.Title', 'b.Gelar')
            ->orderBy('b.Nama', 'ASC')
            ->get();
    }

    public function getHilangkanDosenKbk()
    {
        $setup = get_setup_app('setup_tugas_akhir');
        $metadata = json_decode($setup->metadata ?? '{}', true);

        return $metadata['hilangkan_proses_approval_dosen_kbk'] ?? '0';
    }

    public function getSkripsiById($skripsiId)
    {
        return DB::table('skripsi')->where('ID', $skripsiId)->first();
    }

    public function getJudulAlternatif($skripsiId)
    {
        return DB::table('judul_skripsi_alternatif')->where('SkripsiID', $skripsiId)->get();
    }

    public function getSkripsiByKrsId($krsId)
    {
        return DB::table('skripsi')->where('KRSID', $krsId)->first();
    }

    public function getRencanaStudiById($id)
    {
        return DB::table('rencanastudi')->where('ID', $id)->first();
    }

    public function getMahasiswaById($id)
    {
        return DB::table('mahasiswa')->where('ID', $id)->first();
    }

    public function findOrCreateSkripsiFromKrs($krsId, $userId)
    {
        $krs = $this->getRencanaStudiById($krsId);
        if (! $krs) {
            return null;
        }

        $mahasiswa = $this->getMahasiswaById($krs->MhswID);
        if (! $mahasiswa) {
            return null;
        }

        $skripsi = DB::table('skripsi')
            ->where('MhswID', $krs->MhswID)
            ->where('TahunID', $krs->TahunID)
            ->first();

        if ($skripsi) {
            return $skripsi;
        }

        $data = [
            'KRSID' => $krs->ID,
            'TahunID' => $krs->TahunID,
            'MhswID' => $mahasiswa->ID,
            'NIM' => $mahasiswa->NPM,
            'ProdiID' => $mahasiswa->ProdiID,
            'JenjangID' => $mahasiswa->JenjangID,
            'ProgramID' => $mahasiswa->ProgramID,
            'TahunMasuk' => $mahasiswa->TahunMasuk,
            'NamaLengkap' => $mahasiswa->Nama,
            'HP' => $mahasiswa->HP,
            'user_id' => $userId,
        ];

        $id = DB::table('skripsi')->insertGetId($data);

        return DB::table('skripsi')->where('ID', $id)->first();
    }

    public function updateOrCreatePembimbingSkripsi($krsId, $pembimbingId, $userId)
    {
        $skripsi = $this->findOrCreateSkripsiFromKrs($krsId, $userId);
        if (! $skripsi) {
            return false;
        }

        return DB::table('skripsi')->where('ID', $skripsi->ID)->update([
            'PembimbingSkripsi' => $pembimbingId,
            'PembimbingProposal' => $pembimbingId,
            'LastUpdateUserID' => $userId,
        ]);
    }

    public function updateOrCreatePembimbingProposal($krsId, $pembimbingId, $userId)
    {
        $skripsi = $this->findOrCreateSkripsiFromKrs($krsId, $userId);
        if (! $skripsi) {
            return false;
        }

        return DB::table('skripsi')->where('ID', $skripsi->ID)->update([
            'PembimbingProposal' => $pembimbingId,
            'PembimbingSkripsi' => $pembimbingId,
            'LastUpdateUserID' => $userId,
        ]);
    }

    public function updateOrCreateDosenKbk($krsId, $dosenId, $userId)
    {
        $skripsi = $this->findOrCreateSkripsiFromKrs($krsId, $userId);
        if (! $skripsi) {
            return false;
        }

        return DB::table('skripsi')->where('ID', $skripsi->ID)->update([
            'DosenKBK' => $dosenId,
            'LastUpdateUserID' => $userId,
        ]);
    }

    public function getPdfSkData($TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword, $PengajuanProposal)
    {
        $rows = $this->getData(10000000, 0, $TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword, $PengajuanProposal);
        $listDosen = $this->getListDosenPembimbingSkripsi($TahunID);
        $pembimbing = [];

        foreach ($listDosen as $row) {
            $pembimbing[$row->ID] = $row;
        }

        return [
            'query' => $rows,
            'pembimbing' => $pembimbing,
        ];
    }

    public function updateJudulData($id, array $data)
    {
        return DB::table('skripsi')->where('ID', $id)->update($data);
    }

    public function getPengajuanModalData($krsId)
    {
        $skripsi = $this->getSkripsiByKrsId($krsId);
        if (! $skripsi) {
            return null;
        }

        $pembimbingProposal = $this->mapPembimbingValues($skripsi->PembimbingProposal ?? '');
        $pembimbingTa = $this->mapPembimbingValues($skripsi->PembimbingSkripsi ?? '');

        return [
            'pengajuan' => $skripsi,
            'count_bimbingan_proposal' => DB::table('bimbingan_proposal')->where('SkripsiID', $skripsi->ID)->count(),
            'count_bimbingan_skripsi' => DB::table('bimbingan_skripsi')->where('SkripsiID', $skripsi->ID)->count(),
            'bimbingan_proposal' => DB::table('setup_bimbingan_proposal')->where('ProdiID', $skripsi->ProdiID)->first(),
            'bimbingan_ta' => DB::table('setup_bimbingan_ta')->where('ProdiID', $skripsi->ProdiID)->first(),
            'data_pembimbing_proposal' => $pembimbingProposal,
            'data_pembimbing_ta' => $pembimbingTa,
            'hilangkan_dosen_kbk' => $this->getHilangkanDosenKbk(),
        ];
    }

    public function searchPembimbing($search = '', $except = '')
    {
        $query = DB::table('dosen');
        $exceptIds = array_values(array_filter(explode(',', (string) $except), fn ($value) => $value !== '' && $value !== '-'));

        if ($search !== '') {
            $query->whereRaw('concat(NIP," - ",IF(Title != "" AND Title IS NOT NULL,concat(Title," "),""),Nama,IF(Gelar != "" AND Gelar IS NOT NULL,concat(" ",Gelar),"")) like ?', ['%' . $search . '%']);
        }

        if (! empty($exceptIds)) {
            $query->whereNotIn('ID', $exceptIds);
        }

        $list = $query->get();
        $items = [];
        foreach ($list as $row) {
            $items[] = [
                'id' => $row->ID,
                'text' => $row->NIP . ' - ' . ($row->Title ? $row->Title . ' ' : '') . $row->Nama . ($row->Gelar ? ' ' . $row->Gelar : ''),
            ];
        }

        return ['items' => $items];
    }

    public function savePembimbing($id, array $pembimbingTugasAkhir, array $pembimbingProposal, $userId)
    {
        $payload = [
            'PembimbingSkripsi' => implode(',', $pembimbingTugasAkhir),
            'PembimbingProposal' => implode(',', $pembimbingProposal),
            'LastUpdateUserID' => $userId,
        ];

        return DB::table('skripsi')->where('ID', $id)->update($payload);
    }

    public function buildDosenMap(): array
    {
        return DB::table('dosen')->get()->keyBy('ID')->all();
    }

    protected function baseDataQuery($TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword, $PengajuanProposal)
    {
        return DB::table('mahasiswa')
            ->selectRaw("rencanastudi.ID,
                mahasiswa.ID AS MhswID,
                detailkurikulum.ID AS DetailKurikulumID,
                tahun.Nama AS NamaTahun,
                mahasiswa.NPM,
                mahasiswa.KonsentrasiID,
                mahasiswa.JenjangID,
                mahasiswa.Nama,
                skripsi.ID as SkripsiID,
                skripsi.PembimbingSkripsi,
                skripsi.PembimbingProposal,
                skripsi.Judul,
                skripsi.DosenKBK,
                skripsi.ApprovalDosenKBK,
                skripsi.MengajukanSidang,
                program.Nama as NamaProgram,
                concat(jenjang.Nama,' ',programstudi.Nama) AS NamaProdi,
                rencanastudi.approval AS Approval,
                rencanastudi.ID AS rencanastudiID,
                concat(ifnull(dosen.Title,''),' ',dosen.Nama,' ',ifnull(dosen.Gelar,'')) AS Pembimbing,
                CONCAT(detailkurikulum.MKKode,' | ',detailkurikulum.Nama) AS NamaMK")
            ->join('rencanastudi', 'rencanastudi.MhswID', '=', 'mahasiswa.ID')
            ->join('program', 'program.ID', '=', 'mahasiswa.ProgramID')
            ->join('programstudi', 'programstudi.ID', '=', 'mahasiswa.ProdiID')
            ->join('jenjang', 'jenjang.ID', '=', 'mahasiswa.JenjangID')
            ->join('detailkurikulum', 'detailkurikulum.ID', '=', 'rencanastudi.DetailKurikulumID')
            ->join('tahun', 'rencanastudi.TahunID', '=', 'tahun.ID')
            ->leftJoin('setpembimbing', 'setpembimbing.MhswID', '=', 'mahasiswa.ID')
            ->leftJoin('dosen', 'setpembimbing.DosenID', '=', 'dosen.ID')
            ->leftJoin('skripsi', function ($join) {
                $join->on('skripsi.MhswID', '=', 'mahasiswa.ID')
                    ->on('skripsi.TahunID', '=', 'tahun.ID');
            })
            ->leftJoin('pengajuan_proposal', 'skripsi.ID', '=', 'pengajuan_proposal.SkripsiID')
            ->where('detailkurikulum.JenisMKID', '4')
            ->when($this->hasFilterValue($TahunMasuk), fn ($query) => $query->where('mahasiswa.TahunMasuk', $TahunMasuk))
            ->when($this->hasFilterValue($TahunID), fn ($query) => $query->where('tahun.ID', $TahunID))
            ->when($this->hasFilterValue($ProgramID), fn ($query) => $query->where('mahasiswa.ProgramID', $ProgramID))
            ->when($this->hasFilterValue($ProdiID), fn ($query) => $query->where('mahasiswa.ProdiID', $ProdiID))
            ->when($this->hasFilterValue($keyword), function ($query) use ($keyword) {
                $query->where(function ($builder) use ($keyword) {
                    $builder->where('mahasiswa.Nama', 'like', '%' . $keyword . '%')
                        ->orWhere('mahasiswa.NPM', 'like', '%' . $keyword . '%');
                });
            })
            ->when($this->hasFilterValue($PengajuanProposal), function ($query) use ($PengajuanProposal) {
                if ((string) $PengajuanProposal === '1') {
                    $query->whereNotNull('pengajuan_proposal.ID');
                } else {
                    $query->whereNull('pengajuan_proposal.ID');
                }
            })
            ->groupBy('mahasiswa.ID');
    }

    protected function baseCountQuery($TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword, $PengajuanProposal)
    {
        return DB::table('mahasiswa')
            ->join('rencanastudi', 'rencanastudi.MhswID', '=', 'mahasiswa.ID')
            ->join('program', 'program.ID', '=', 'mahasiswa.ProgramID')
            ->join('programstudi', 'programstudi.ID', '=', 'mahasiswa.ProdiID')
            ->join('jenjang', 'jenjang.ID', '=', 'mahasiswa.JenjangID')
            ->join('detailkurikulum', 'detailkurikulum.ID', '=', 'rencanastudi.DetailKurikulumID')
            ->join('tahun', 'rencanastudi.TahunID', '=', 'tahun.ID')
            ->leftJoin('setpembimbing', 'setpembimbing.MhswID', '=', 'mahasiswa.ID')
            ->leftJoin('dosen', 'setpembimbing.DosenID', '=', 'dosen.ID')
            ->leftJoin('skripsi', function ($join) {
                $join->on('skripsi.MhswID', '=', 'mahasiswa.ID')
                    ->on('skripsi.TahunID', '=', 'tahun.ID');
            })
            ->leftJoin('pengajuan_proposal', 'skripsi.ID', '=', 'pengajuan_proposal.SkripsiID')
            ->where('detailkurikulum.JenisMKID', '4')
            ->when($this->hasFilterValue($TahunMasuk), fn ($query) => $query->where('mahasiswa.TahunMasuk', $TahunMasuk))
            ->when($this->hasFilterValue($TahunID), fn ($query) => $query->where('tahun.ID', $TahunID))
            ->when($this->hasFilterValue($ProgramID), fn ($query) => $query->where('mahasiswa.ProgramID', $ProgramID))
            ->when($this->hasFilterValue($ProdiID), fn ($query) => $query->where('mahasiswa.ProdiID', $ProdiID))
            ->when($this->hasFilterValue($keyword), function ($query) use ($keyword) {
                $query->where(function ($builder) use ($keyword) {
                    $builder->where('mahasiswa.Nama', 'like', '%' . $keyword . '%')
                        ->orWhere('mahasiswa.NPM', 'like', '%' . $keyword . '%');
                });
            })
            ->when($this->hasFilterValue($PengajuanProposal), function ($query) use ($PengajuanProposal) {
                if ((string) $PengajuanProposal === '1') {
                    $query->whereNotNull('pengajuan_proposal.ID');
                } else {
                    $query->whereNull('pengajuan_proposal.ID');
                }
            })
            ->groupBy('mahasiswa.ID');
    }

    protected function mapPembimbingValues($csv): array
    {
        $items = array_values(array_filter(explode(',', (string) $csv), fn ($value) => $value !== ''));
        $result = [];

        foreach ($items as $index => $value) {
            $result[$index + 1] = $value;
        }

        return $result;
    }

    protected function hasFilterValue($value): bool
    {
        if ($value === null) {
            return false;
        }

        if (is_string($value)) {
            $value = trim($value);

            return $value !== ''
                && strtolower($value) !== 'null'
                && strtolower($value) !== 'undefined';
        }

        return true;
    }
}
