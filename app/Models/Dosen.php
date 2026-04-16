<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'dosen';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'ProdiID',
        'AgamaID',
        'GolonganID',
        'JenjangID',
        'KeahlianID',
        'JabatanID',
        'JabatanStrukturalID',
        'NIP',
        'JenisIdentitas',
        'NoIdentitas',
        'NoSeriDosen',
        'NoRekening',
        'AtasNamaRekening',
        'Nama',
        'Title',
        'Gelar',
        'Kelamin',
        'TempatLahir',
        'TanggalLahir',
        'Telepon',
        'HP',
        'Email',
        'Alamat',
        'KodePos',
        'Negara',
        'PropinsiID',
        'KotaID',
        'Akta',
        'NIDN',
        'StatusPegawai',
        'Facebook',
        'Twitter',
        'BBM',
        'PunyaNPWP',
        'Inisial',
        'MulaiAktif',
        'ID_finger',
        'NoKK',
        'NamaPasangan',
        'JumlahAnak',
        'Goldar',
        'Berat',
        'TinggiBadan',
        'NoKontakDarurat',
        'PilihanSertifikasiDosen',
        'Study',
        'StatusAktif',
        'Foto',
        'FileKTP',
        'FileIjazah',
        'FileIjazah2',
        'FileIjazah3',
        'FileTranskrip',
        'FileTranskrip2',
        'FileTranskrip3',
        'Status',
        'NUPTK',
    ];
}
