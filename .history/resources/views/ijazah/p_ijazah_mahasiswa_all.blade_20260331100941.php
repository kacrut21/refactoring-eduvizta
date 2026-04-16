@foreach ($data_mahasiswa as $mhswdata)
    @include('ijazah._pdf_ijazah', [
        'NoIjazah' => $mhswdata['NoIjazah'],
        'NoSeriIjazah' => $mhswdata['NoSeriIjazah'],
        'NoSK' => $mhswdata['NoSK'],
        'TanggalLulus' => $mhswdata['TanggalLulus'],
        'TanggalCetak' => $mhswdata['TanggalCetak'],
        'NPM' => $mhswdata['NPM'],
        'Nama' => $mhswdata['Nama'],
        'ProdiID' => $mhswdata['ProdiID'],
        'JenjangID' => $mhswdata['JenjangID'],
        'TempatLahir' => $mhswdata['TempatLahir'],
        'TanggalLahir' => $mhswdata['TanggalLahir'],
        'identitas' => $identitas,
        'ketua' => $mhswdata['ketua'] ?? null,
        'wakilKetua' => $mhswdata['wakilKetua'] ?? null,
        'showPageBreak' => !$loop->last,
    ])
@endforeach
