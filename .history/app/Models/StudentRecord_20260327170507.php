<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentRecord extends Model
{
    protected $table = 'mahasiswa';
    protected $primaryKey = 'ID';
    public $timestamps = false;
    protected $guarded = [];
}
								INNER JOIN mahasiswa c
								ON a.MhswID = c.ID
								INNER JOIN programstudi b
								ON b.ID = c.ProdiID
								INNER JOIN fakultas e
								ON b.fakultasID = e.ID
								inner join tahun t
								on t.ID=a.Periode
								LEFT JOIN
							    (SELECT
							      TanggalBayarBank,
							      TagihanMahasiswaID,
							      SUM(JUmlah) AS TotalJumlah
							    FROM
							      cicilan_tagihan_mahasiswa
							    GROUP BY TagihanMahasiswaID) AS d
								ON a.ID = d.TagihanMahasiswaID
								inner JOIN jenisbiaya g on g.ID=a.JenisBiayaID
								WHERE a.Periode IS NOT NULL AND c.ProdiID IS NOT NULL
								AND t.TahunID < '$tahun->TahunID' AND c.ID='$mhswID'
								")->row();
		//var_dump($this->db->last_query());

		return $query;
	}

	function getDataTagihan($userID, $tahunID)
	{
		$this->db->select('	tagihan_mahasiswa.JenisBiayaID,
							tagihan_mahasiswa.TotalTagihan as Jumlah,
							jenisbiaya.Nama as namaBiaya,
							SUM( cicilan_tagihan_mahasiswa.Jumlah ) AS TotalCicilan,
							IF( cicilan_tagihan_mahasiswa.Jumlah IS NULL, tagihan_mahasiswa.TotalTagihan, ( tagihan_mahasiswa.Jumlah - SUM( cicilan_tagihan_mahasiswa.Jumlah ) ) ) AS Sisa,
							SUM(tagihan_mahasiswa.JumlahDiskon) as Diskon,
							tagihan_mahasiswa.Lunas,
							tagihan_mahasiswa.Status,
							tagihan_mahasiswa.Update', false);
		$this->db->join('cicilan_tagihan_mahasiswa', 'tagihan_mahasiswa.ID = cicilan_tagihan_mahasiswa.TagihanMahasiswaID', 'left');
		$this->db->join('jenisbiaya', 'tagihan_mahasiswa.JenisBiayaID = jenisbiaya.ID ', 'left');

		$this->db->where('tagihan_mahasiswa.MhswID', $userID);
		$this->db->where('tagihan_mahasiswa.Periode', $tahunID);
		$this->db->where('tagihan_mahasiswa.JenisMahasiswa', 'mhsw');
		$this->db->group_by('tagihan_mahasiswa.ID');
		$this->db->order_by('tagihan_mahasiswa.Tanggal', 'ASC');
		$result			= $this->db->get('tagihan_mahasiswa')->result();

		return $result;
	}

	function getDataCicilan($mhswID,$tahunID)
	{
		$this->db->select('
							cicilan_tagihan_mahasiswa.ID,
							cicilan_tagihan_mahasiswa.TagihanMahasiswaID,
							cicilan_tagihan_mahasiswa.NoKwitansi,
							cicilan_tagihan_mahasiswa.TanggalBayarBank,
							cicilan_tagihan_mahasiswa.JenisBayar,
							cicilan_tagihan_mahasiswa.NamaBank,
							cicilan_tagihan_mahasiswa.JenisBiayaID,
							jenisbiaya.Nama as ItemTagihan,
							cicilan_tagihan_mahasiswa.Jumlah,
							tagihan_mahasiswa.Periode as TahunID,
							tahun.Nama as TahunBayar', false);

		if (!empty($mhswID)) {
			$this->db->where('tagihan_mahasiswa.MhswID', $mhswID);
		}
		if (!empty($mhswID)) {
			$this->db->where('tagihan_mahasiswa.Periode', $tahunID);
		}

		$this->db->join('cicilan_tagihan_mahasiswa', 'tagihan_mahasiswa.ID = cicilan_tagihan_mahasiswa.TagihanMahasiswaID', 'inner');
		$this->db->join('jenisbiaya', 'cicilan_tagihan_mahasiswa.JenisBiayaID = jenisbiaya.ID', 'inner');
		$this->db->join('tahun', 'tagihan_mahasiswa.Periode = tahun.ID', 'inner');

		$this->db->order_by('tagihan_mahasiswa.Periode', 'DESC');
		$query			= $this->db->get('tagihan_mahasiswa')->result();
		return $query;
	}
}
?>
