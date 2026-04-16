<?php

namespace App\Services;

use App\Models\AlumniFormulirPerusahaan;
use Illuminate\Support\Facades\DB;

class AlumniFormulirPerusahaanService
{
    /**
     * Function for get data dan pagination 
     */
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = AlumniFormulirPerusahaan::query();

        if ($keyword) {
            $query->where('judulform', 'like', "%{$keyword}%");
        }

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get();
    }

    /**
     * Function for count all total row data
     */
    public function count_all($keyword = '')
    {
        $query = AlumniFormulirPerusahaan::query();

        if ($keyword) {
            $query->where('judulform', 'like', "%{$keyword}%");
        }

        return $query->count();
    }

    /**
     * Function for get data with id
     */
    public function get_id($id)
    {
        return AlumniFormulirPerusahaan::find($id);
    }

    /**
     * Function for add data
     */
    public function add($data)
    {
        if (isset($data['status']) && (int)$data['status'] === 1) {
            AlumniFormulirPerusahaan::where('id', '>', 0)->update(['status' => 0]);
        }
        return AlumniFormulirPerusahaan::create($data);
    }

    /**
     * Function for edit data
     */
    public function edit($id, $data)
    {
        if (isset($data['status']) && (int)$data['status'] === 1) {
            AlumniFormulirPerusahaan::where('id', '>', 0)->update(['status' => 0]);
        }

        $item = AlumniFormulirPerusahaan::find($id);
        if ($item) {
            return $item->update($data);
        }
        return false;
    }

    /**
     * Function for delete/remove data
     */
    public function delete($id)
    {
        return AlumniFormulirPerusahaan::where('id', $id)->delete();
    }

    /**
     * Get detail data for table fill
     */
    public function get_detail_data($id)
    {
        $getFormulir = AlumniFormulirPerusahaan::find($id);
        if (!$getFormulir) return null;

        $listfield = json_decode($getFormulir->listfield, true);
        $data_head = [];
        if (is_array($listfield)) {
            foreach ($listfield as $ix => $field) {
                $data_head[$ix] = ["judul_form" => $field['judulfield']];
            }
        }

        $getFormulirFill = DB::table('alumni_tbl_formulir_perusahaan_fill')
            ->where('idform', $id)
            ->orderBy('id', 'DESC')
            ->get();

        $data_formulir_perusahaan_field = [];
        $data_formulir_perusahaan_fill = [];
        $i = 1;
        $tanggal = '';

        foreach ($getFormulirFill as $row) {
            $idfield = $row->id;
            // Clean newline for JSON decode
            $isifield_json = preg_replace("/\r|\n/", "", str_replace("\n", "", $row->isifield));
            $isifield = json_decode($isifield_json, true);
            $cn = is_array($isifield) ? count($isifield) : 0;
            $tanggal = date("d/m/Y H:i:s", strtotime($row->tanggal));

            if (is_array($isifield)) {
                foreach ($isifield as $x => $fill) {
                    $data_formulir_perusahaan_fill[$idfield][] = [
                        "judulform" => $fill['isidata'] ?? '',
                        "tanggal" => $tanggal
                    ];
                }
            }
            $data_formulir_perusahaan_field[$idfield] = [
                "idfield" => $idfield,
                "jmlfieldfill" => $cn,
                "tanggal" => $tanggal,
                "nomor" => $i
            ];
            $i++;
        }

        return [
            'jml_field' => count($data_head) + 2,
            'judulform' => $getFormulir->judulform,
            'deskripsi' => $getFormulir->deskripsi,
            'data_head' => $data_head,
            'tanggal' => $tanggal,
            'data_formulir_perusahaan_field' => $data_formulir_perusahaan_field,
            'data_list_formulir_perusahaan' => $data_formulir_perusahaan_fill
        ];
    }
}
