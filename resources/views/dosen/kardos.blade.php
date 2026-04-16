<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 0;
            size: 85.6mm 54mm landscape;
        }
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            font-size: 7pt;
            margin: 0;
            padding: 0;
        }

        /* ===================== HALAMAN 1 - DEPAN KARTU ===================== */
        .card-front {
            width: 85.6mm;
            height: 54mm;
            position: relative;
            border: 1px solid #000;
            overflow: hidden;
            page-break-after: always;
        }

        /* Logo institusi - sudut kiri atas */
        .logo-institusi {
            position: absolute;
            top: 2mm;
            left: 4mm;
            width: 10mm;
        }
        .logo-institusi img {
            width: 10mm;
        }

        /* Info institusi - tengah atas */
        .info-institusi {
            position: absolute;
            top: 2mm;
            left: 18mm;
            width: 60mm;
            text-align: center;
        }
        .info-institusi .nama-pt {
            font-family: Times New Roman, serif;
            font-weight: bold;
            font-size: 7pt;
        }
        .info-institusi .nama-singkat {
            font-family: Times New Roman, serif;
            font-weight: bold;
            font-size: 5pt;
        }
        .info-institusi .alamat {
            font-family: Times New Roman, serif;
            font-weight: bold;
            font-size: 4pt;
        }

        /* Garis pemisah horizontal */
        .divider {
            position: absolute;
            top: 13mm;
            left: 2mm;
            width: 80mm;
            border-top: 0.5px solid #000;
        }

        /* Label KARTU TANDA DOSEN */
        .label-ktd {
            position: absolute;
            top: 15mm;
            left: 2mm;
            width: 55mm;
            text-align: center;
            font-family: Arial, sans-serif;
            font-weight: bold;
            font-size: 7pt;
        }

        /* Foto dosen - sudut kanan */
        .foto-dosen {
            position: absolute;
            top: 15mm;
            left: 66.8mm;
            width: 14mm;
            height: 18mm;
            border: 0.5px solid #000;
            overflow: hidden;
        }
        .foto-dosen img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Data dosen */
        .data-row {
            position: absolute;
            left: 2mm;
            width: 63mm;
            display: flex;
        }
        .data-row .label {
            width: 18mm;
            font-family: Times New Roman, serif;
        }
        .data-row .value {
            width: 45mm;
            font-family: Times New Roman, serif;
        }

        .row-nama    { top: 20mm; }
        .row-nidn    { top: 23mm; }
        .row-prodi   { top: 26mm; }
        .row-pend    { top: 29mm; }
        .row-status  { top: 32mm; }
        .row-jabfung { top: 35mm; }
        .row-serdos  { top: 38mm; }

        /* Barcode NIDN */
        .barcode-area {
            position: absolute;
            top: 43mm;
            left: 3mm;
            font-size: 6pt;
        }

        /* Teks masa berlaku */
        .berlaku {
            position: absolute;
            top: 47mm;
            left: 46mm;
            font-size: 5pt;
        }

        /* ===================== HALAMAN 2 - BELAKANG KARTU ===================== */
        .card-back {
            width: 85.6mm;
            height: 54mm;
            position: relative;
            border: 1px solid #000;
            overflow: hidden;
        }

        .logo-back {
            position: absolute;
            top: 8mm;
            left: 27mm;
            width: 33mm;
            text-align: center;
        }
        .logo-back img {
            max-width: 33mm;
            max-height: 25mm;
        }

        .footer-berlaku {
            position: absolute;
            top: 46mm;
            left: 2mm;
            width: 81mm;
            border: 0.5px solid #000;
            text-align: center;
            font-size: 6pt;
            padding: 1mm;
        }
    </style>
</head>
<body>

{{-- ===================== HALAMAN 1: DEPAN KARTU ===================== --}}
<div class="card-front">

    {{-- Logo institusi --}}
    @if($identitas && $identitas->Gambar && is_file(public_path('images/' . $identitas->Gambar)))
    <div class="logo-institusi">
        <img src="{{ public_path('images/' . $identitas->Gambar) }}">
    </div>
    @endif

    {{-- Info institusi --}}
    <div class="info-institusi">
        <div class="nama-pt">{{ $identitas->NamaPT ?? '' }}</div>
        <div class="nama-singkat">{{ $identitas->SingkatanPT ?? '' }}</div>
        <div class="alamat">{{ $identitas->AlamatPT ?? '' }}</div>
        <div class="alamat">{{ $identitas->AlamatPT2 ?? '' }}</div>
        <div class="alamat">
            Telp. {{ $identitas->TeleponPT ?? '' }}
            Fax. {{ $identitas->FaxPT ?? '' }}
            Website: {{ $identitas->WebsitePT ?? '' }}
            Email: {{ $identitas->EmailPT ?? '' }}
        </div>
    </div>

    {{-- Garis pemisah --}}
    <div class="divider"></div>

    {{-- Label kartu --}}
    <div class="label-ktd">KARTU TANDA DOSEN</div>

    {{-- Foto dosen --}}
    <div class="foto-dosen">
        @php
            $fotoPath = public_path('dev/dosen/' . ($query->NIDN ?? '') . '/foto/' . ($query->Foto ?? ''));
            $defaultL = public_path('assets/images/default_dosen.png');
            $defaultP = public_path('assets/images/default_dosen_2.png');
            $defaultQ = public_path('assets/images/tanda_tanya.png');

            if ($query->Foto && is_file($fotoPath)) {
                $imgSrc = $fotoPath;
            } elseif (($query->Kelamin ?? '') === 'L' && is_file($defaultL)) {
                $imgSrc = $defaultL;
            } elseif (($query->Kelamin ?? '') === 'P' && is_file($defaultP)) {
                $imgSrc = $defaultP;
            } else {
                $imgSrc = is_file($defaultQ) ? $defaultQ : '';
            }
        @endphp
        @if($imgSrc)
        <img src="{{ $imgSrc }}">
        @endif
    </div>

    {{-- Data dosen --}}
    <div class="data-row row-nama">
        <span class="label">Nama</span>
        <span class="value">:&nbsp;&nbsp;{{ ucwords(strtolower($query->Nama ?? '')) }}</span>
    </div>

    <div class="data-row row-nidn">
        <span class="label">NIDN / NUPN</span>
        <span class="value">:&nbsp;&nbsp;{{ $query->NIDN ?? '' }}</span>
    </div>

    <div class="data-row row-prodi">
        <span class="label">Prodi</span>
        <span class="value">:&nbsp;&nbsp;{{ ucwords(get_field($query->ProdiID ?? '', 'programstudi', 'Nama')) }}</span>
    </div>

    <div class="data-row row-pend">
        <span class="label">Pendidikan</span>
        <span class="value">:&nbsp;&nbsp;{{ ucwords(get_field($query->JenjangID ?? '', 'jenjang', 'Nama')) }}</span>
    </div>

    <div class="data-row row-status">
        <span class="label">Status</span>
        <span class="value">:&nbsp;&nbsp;{{ ucwords($query->StatusPegawai ?? '') }}</span>
    </div>

    <div class="data-row row-jabfung">
        <span class="label">Jabfung</span>
        @php
            $jabfung = (!empty($query->JabatanID))
                ? get_field($query->JabatanID, 'jabatan', 'nama')
                : '-';
        @endphp
        <span class="value">:&nbsp;&nbsp;{{ ucwords($jabfung) }}</span>
    </div>

    <div class="data-row row-serdos">
        <span class="label">No. Serdos</span>
        <span class="value">:&nbsp;&nbsp;{{ $query->NoSeriDosen ?? '' }}</span>
    </div>

    {{-- Teks masa berlaku --}}
    <div class="berlaku">
        BERLAKU SELAMA MENJADI<br>
        DOSEN DI {{ $identitas->SingkatanPT ?? '' }}
    </div>

</div>

{{-- ===================== HALAMAN 2: BELAKANG KARTU ===================== --}}
<div class="card-back">

    {{-- Logo besar di tengah --}}
    @if($identitas && $identitas->Gambar && is_file(public_path('images/' . $identitas->Gambar)))
    <div class="logo-back">
        <img src="{{ public_path('images/' . $identitas->Gambar) }}">
    </div>
    @endif

    {{-- Footer berlaku sebagai kartu perpustakaan --}}
    <div class="footer-berlaku">
        KARTU INI JUGA BERLAKU SEBAGAI KARTU PERPUSTAKAAN
    </div>

</div>

</body>
</html>
