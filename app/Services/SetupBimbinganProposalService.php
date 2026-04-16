<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class SetupBimbinganProposalService
{
    public function count_all($jenis = '', $fakultasID = '', $keyword = '')
    {
        return $this->baseQuery($fakultasID, $keyword)->count();
    }

    public function get_data($limit, $offset, $jenis = '', $fakultasID = '', $keyword = '')
    {
        $query = $this->baseQuery($fakultasID, $keyword)
            ->orderBy('programstudi.Nama', 'ASC');

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);

            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get();
    }

    public function getProdiSetup($prodiID)
    {
        return DB::table('programstudi')
            ->select(
                'programstudi.ID',
                'programstudi.Nama',
                'programstudi.JenjangID',
                'setup_bimbingan_proposal.MinBimbingan',
                'setup_bimbingan_proposal.JumlahPembimbing',
                'jenjang.Nama as NamaJenjang'
            )
            ->leftJoin('setup_bimbingan_proposal', 'setup_bimbingan_proposal.ProdiID', '=', 'programstudi.ID')
            ->leftJoin('jenjang', 'jenjang.ID', '=', 'programstudi.JenjangID')
            ->where('programstudi.ID', $prodiID)
            ->first();
    }

    public function setupExists($prodiID)
    {
        return DB::table('setup_bimbingan_proposal')->where('ProdiID', $prodiID)->exists();
    }

    public function insertSetup(array $data)
    {
        return DB::table('setup_bimbingan_proposal')->insert($data);
    }

    public function updateSetup($prodiID, array $data)
    {
        return DB::table('setup_bimbingan_proposal')->where('ProdiID', $prodiID)->update($data);
    }

    public function getFakultasOptions()
    {
        return DB::table('fakultas')->orderBy('Nama', 'ASC')->get();
    }

    protected function baseQuery($fakultasID = '', $keyword = '')
    {
        $user = get_id(Session::get('UserID'), 'user');
        $arrProdiID = [];

        if (!in_array('SPR', explode(',', (string) Session::get('LevelKode')), true)) {
            $arrProdiID = array_filter(explode(',', (string) ($user->ProdiID ?? '')));
        }

        $query = DB::table('programstudi')
            ->select(
                'programstudi.ID',
                'programstudi.Nama',
                'programstudi.JenjangID',
                'programstudi.FakultasID',
                'setup_bimbingan_proposal.JumlahPembimbing',
                'setup_bimbingan_proposal.MinBimbingan'
            )
            ->leftJoin('setup_bimbingan_proposal', 'setup_bimbingan_proposal.ProdiID', '=', 'programstudi.ID');

        if ($keyword !== '') {
            $query->where('programstudi.Nama', 'like', '%' . $keyword . '%');
        }

        if ($fakultasID !== '') {
            $query->where('programstudi.FakultasID', $fakultasID);
        }

        if (!empty($arrProdiID)) {
            $query->whereIn('programstudi.ID', $arrProdiID);
        }

        return $query;
    }
}
