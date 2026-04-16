<?php

namespace App\Services;

use App\Models\PesertaWisuda;
use Illuminate\Support\Facades\DB;

class PesertaWisudaService
{
    public function count_all($periodeWisuda = '', $keyword = '')
    {
        $query = PesertaWisuda::query()
            ->leftJoin('mahasiswa', 'mahasiswa.ID', '=', 'wisudawan.MhswID');

        if ($periodeWisuda !== null && $periodeWisuda !== '') {
            $query->where('wisudawan.PeriodeWisuda', $periodeWisuda);
        }

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->orWhere('mahasiswa.NPM', 'like', '%' . $keyword . '%')
                    ->orWhere('mahasiswa.Nama', 'like', '%' . $keyword . '%');
            });
        }

        return $query->count('wisudawan.ID');
    }

    public function get_data($limit, $offset, $periodeWisuda = '', $keyword = '')
    {
        $query = PesertaWisuda::query()
            ->select('wisudawan.*', 'mahasiswa.NPM', 'mahasiswa.Nama')
            ->leftJoin('mahasiswa', 'mahasiswa.ID', '=', 'wisudawan.MhswID');

        if ($periodeWisuda !== null && $periodeWisuda !== '') {
            $query->where('wisudawan.PeriodeWisuda', $periodeWisuda);
        }

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->orWhere('mahasiswa.NPM', 'like', '%' . $keyword . '%')
                    ->orWhere('mahasiswa.Nama', 'like', '%' . $keyword . '%');
            });
        }

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
        }

        if ($offset !== null && $offset !== '') {
            $query->skip((int) $offset);
        }

        return $query->get();
    }

    public function getWisudaPeriods()
    {
        return DB::table('wisuda')->orderBy('ID', 'DESC')->get();
    }

    public function getProgramStudiList()
    {
        return DB::table('programstudi')->get();
    }

    public function getWisudawanById($id)
    {
        return DB::table('wisudawan')->where('ID', $id)->first();
    }

    public function getMahasiswaById($id)
    {
        return DB::table('mahasiswa')->where('ID', $id)->first();
    }

    public function updateMahasiswa($id, array $data)
    {
        return DB::table('mahasiswa')->where('ID', $id)->update($data);
    }

    public function updateWisudawan($id, array $data)
    {
        return DB::table('wisudawan')->where('ID', $id)->update($data);
    }

    public function getWisudawanByMhswId($mhswId)
    {
        return DB::table('wisudawan')->where('MhswID', $mhswId)->first();
    }

    public function getBuktiBayarWisuda($mhswId)
    {
        return DB::table('file_bukti_bayar')
            ->select('file_bukti_bayar.*', 'mahasiswa.Nama', 'mahasiswa.NPM')
            ->join('mahasiswa', 'mahasiswa.ID', '=', 'file_bukti_bayar.UserID')
            ->where('mahasiswa.ID', $mhswId)
            ->where('file_bukti_bayar.Wisuda', '1')
            ->orderBy('mahasiswa.Nama', 'asc')
            ->get();
    }

    public function setStatusBayar($id, $bayar)
    {
        return DB::table('wisudawan')->where('ID', $id)->update([
            'StatusBayar' => $bayar,
        ]);
    }

    public function approveBuktiBayar($id)
    {
        return DB::table('file_bukti_bayar')->where('ID', $id)->update([
            'Approve' => '1',
        ]);
    }

    public function getMahasiswaForForm($prodiId = null, $keyword = null)
    {
        $query = DB::table('mahasiswa as a')
            ->select('a.ID', 'a.NPM', 'a.Nama', 'b.Nama as Prodi')
            ->join('programstudi as b', 'a.ProdiID', '=', 'b.ID')
            ->leftJoin('tagihan_mahasiswa as d', function ($join) {
                $join->on('d.UserID', '=', 'a.ID')
                    ->where('d.Lunas', '=', '0');
            })
            ->leftJoin('wisudawan as e', 'e.MhswID', '=', 'a.ID')
            ->where('a.StatusMhswID', '1')
            ->whereNull('e.ID')
            ->whereNull('d.ID')
            ->groupBy('a.ID', 'a.NPM', 'a.Nama', 'b.Nama');

        if ($prodiId !== null && $prodiId !== '') {
            $query->where('a.ProdiID', $prodiId);
        }

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('a.NPM', 'like', '%' . $keyword . '%')
                    ->orWhere('a.Nama', 'like', '%' . $keyword . '%');
            });
        }

        return $query->get();
    }

    public function getBlankoData($mhswId)
    {
        return [
            'mhs' => DB::table('mahasiswa')->where('ID', $mhswId)->first(),
            'wisuda' => DB::table('wisudawan')->where('MhswID', $mhswId)->first(),
            'identitas' => DB::table('identitas')->limit(1)->first(),
        ];
    }

    public function getBukuQuery($prodi, $periode)
    {
        $query = DB::table('wisudawan')
            ->select(
                'wisudawan.*',
                'mahasiswa.Nama',
                'mahasiswa.NPM',
                'mahasiswa.ProdiID',
                'mahasiswa.TempatLahir',
                'mahasiswa.TanggalLahir',
                'mahasiswa.TahunMasuk',
                'mahasiswa.Foto',
                'mahasiswa.Alamat',
                'mahasiswa.Telepon',
                'mahasiswa.HP'
            )
            ->join('mahasiswa', 'wisudawan.MhswID', '=', 'mahasiswa.ID')
            ->where('wisudawan.StatusBayar', '1')
            ->orderBy('wisudawan.NoSK', 'ASC')
            ->orderBy('mahasiswa.TahunMasuk', 'ASC')
            ->orderBy('mahasiswa.NPM', 'ASC');

        if ($prodi) {
            $query->where('wisudawan.ProdiID', $prodi);
        }

        if ($periode) {
            $query->where('PeriodeWisuda', $periode);
        }

        return $query->get();
    }

    public function getDaftarHadirQuery($prodi, $periode)
    {
        $query = DB::table('wisudawan')
            ->select(
                'wisudawan.*',
                'mahasiswa.Nama',
                'mahasiswa.NPM',
                'mahasiswa.ProdiID',
                'mahasiswa.TempatLahir',
                'mahasiswa.TanggalLahir',
                'mahasiswa.TahunMasuk',
                'mahasiswa.Foto',
                'mahasiswa.Alamat',
                'mahasiswa.Telepon',
                'mahasiswa.HP'
            )
            ->join('mahasiswa', 'wisudawan.MhswID', '=', 'mahasiswa.ID')
            ->where('wisudawan.StatusBayar', '1')
            ->orderBy('mahasiswa.TahunMasuk', 'ASC')
            ->orderBy('mahasiswa.NPM', 'ASC');

        if ($prodi) {
            $query->where('mahasiswa.ProdiID', $prodi);
        }

        if ($periode) {
            $query->where('wisudawan.PeriodeWisuda', $periode);
        }

        return $query->get();
    }

    public function getZipQuery($prodi, $periode)
    {
        $query = DB::table('wisudawan')
            ->select(
                'wisudawan.*',
                'mahasiswa.Nama',
                'mahasiswa.NPM',
                'mahasiswa.ProdiID',
                'mahasiswa.TempatLahir',
                'mahasiswa.TanggalLahir',
                'mahasiswa.TahunMasuk',
                'mahasiswa.Foto',
                'mahasiswa.Alamat',
                'mahasiswa.Telepon',
                'mahasiswa.HP',
                'skripsi.BulanAwalBimbingan',
                'skripsi.BulanAkhirBimbingan',
                'skripsi.TanggalYudisium',
                'dosen.NIDN as NIDN_Pem',
                'dosen.Nama as Nama_Pem',
                'dosen.Title as Title_Pem',
                'dosen.Gelar as Gelar_Pem'
            )
            ->join('mahasiswa', 'wisudawan.MhswID', '=', 'mahasiswa.ID')
            ->leftJoin('skripsi', function ($join) {
                $join->on('skripsi.MhswID', '=', 'mahasiswa.ID')
                    ->where('skripsi.LulusSidang', '=', 1);
            })
            ->leftJoin('dosen', 'skripsi.PembimbingSkripsi', '=', 'dosen.ID')
            ->where('wisudawan.StatusBayar', '1')
            ->orderBy('mahasiswa.TahunMasuk', 'ASC')
            ->orderBy('mahasiswa.NPM', 'ASC');

        if ($prodi) {
            $query->where('mahasiswa.ProdiID', $prodi);
        }

        if ($periode) {
            $query->where('wisudawan.PeriodeWisuda', $periode);
        }

        return $query->get();
    }
}