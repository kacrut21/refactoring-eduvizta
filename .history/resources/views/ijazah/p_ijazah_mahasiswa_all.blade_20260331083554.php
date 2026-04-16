@foreach($data_mahasiswa as $mhswdata)
    @include('ijazah._pdf_ijazah', [
        'NoIjazah' => $mhswdata['NoIjazah'],
        'TanggalLulus' => $mhswdata['TanggalLulus'],
        'TanggalCetak' => $mhswdata['TanggalCetak'],
        'NPM' => $mhswdata['NPM'],
        'Nama' => $mhswdata['Nama'],
        'ProdiID' => $mhswdata['ProdiID'],
        'JenjangID' => $mhswdata['JenjangID'],
        'TempatLahir' => $mhswdata['TempatLahir'],
        'TanggalLahir' => $mhswdata['TanggalLahir'],
        'identitas' => $identitas,
    ])
@endforeach