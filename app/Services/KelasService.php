<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class KelasService
{
	public function get_data($limit, $offset, $keyword = '', $ProdiID = '')
	{
		$query = DB::table('kelas');

		if ($keyword) {
			$query->where(function ($q) use ($keyword) {
				$q->where('kelas.Nama', 'LIKE', "%{$keyword}%")
				  ->orWhere('kelas.KodeDikti', 'LIKE', "%{$keyword}%");
			});
		}

		if ($ProdiID) {
			$query->where('kelas.ProdiID', $ProdiID);
		}

		$query->orderBy('kelas.Nama', 'ASC');

		if ($limit !== null && $limit !== '') {
			$query->take($limit);
			if ($offset !== null && $offset !== '') {
				$query->skip($offset);
			}
		}

		return $query->get();
	}

	public function count_all($keyword = '', $ProdiID = '')
	{
		$query = DB::table('kelas');

		if ($keyword) {
			$query->where(function ($q) use ($keyword) {
				$q->where('kelas.Nama', 'LIKE', "%{$keyword}%")
				  ->orWhere('kelas.KodeDikti', 'LIKE', "%{$keyword}%");
			});
		}

		if ($ProdiID) {
			$query->where('kelas.ProdiID', $ProdiID);
		}

		return $query->count();
	}

	public function get_id($id)
	{
		return DB::table('kelas')->where('ID', $id)->first();
	}

	public function add($data)
	{
		return DB::table('kelas')->insertGetId($data);
	}

	public function edit($id, $data)
	{
		return DB::table('kelas')->where('ID', $id)->update($data);
	}

	public function delete($id)
	{
		return DB::table('kelas')->where('ID', $id)->delete();
	}

	public function changekelas($ProgramID = '', $ProdiID = '', $KelasID = '', $KelasID2 = '')
	{
		$query = DB::table('kelas')->orderBy('Nama', 'ASC');

		if ($ProgramID) {
			$query->where(function ($q) use ($ProgramID) {
				$q->where('ProgramID', $ProgramID)->orWhere('ProgramID', '0');
			});
		}

		if ($ProdiID) {
			$query->where(function ($q) use ($ProdiID) {
				$q->where('ProdiID', $ProdiID)->orWhere('ProdiID', '0');
			});
		}

		$rows = $query->get();

		$html = '<option value="">-- ' . __('kelas.select') . ' ' . __('kelas.KelasID') . ' --</option>';
		$prodiCache = [];
		$jenjangCache = [];

		foreach ($rows as $row) {
			if (!isset($prodiCache[$row->ProdiID])) {
				$prodi = DB::table('programstudi')
					->select('ID', 'Nama', 'ProdiID', 'JenjangID')
					->where('ID', $row->ProdiID)
					->first();
				if (!$prodi) continue;
				$prodiCache[$row->ProdiID] = $prodi;
				$jenjangCache[$row->ProdiID] = DB::table('jenjang')
					->select('Nama')
					->where('ID', $prodi->JenjangID)
					->first();
			}

			$NamaProdi = $prodiCache[$row->ProdiID]->Nama;
			$NamaJenjang = $jenjangCache[$row->ProdiID]->Nama ?? '';

			$selected = '';
			if ($KelasID2) {
				$selected = in_array($row->ID, explode(',', $KelasID2)) ? 'selected' : '';
			} elseif ($KelasID == $row->ID) {
				$selected = 'selected';
			}

			$html .= '<option ' . $selected . ' value="' . e($row->ID) . '">' . e($NamaJenjang) . '-' . e($NamaProdi) . ' | Kelas ' . e($row->Nama) . '</option>';
		}

		return $html;
	}
}
