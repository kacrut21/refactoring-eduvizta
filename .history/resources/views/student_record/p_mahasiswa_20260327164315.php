<style>
    .foto {
        width: 60px;
        height: 60px;
    }
</style>
<?php
$trans = static function ($key, $default = '') {
    $value = __('mahasiswa.' . $key);
    return $value === 'mahasiswa.' . $key ? $default : $value;
};
?>
<link rel="stylesheet" type="text/css" href="assets/theme/css/pdf.css" />

<page backtop="33mm" backbottom="0mm" backleft="0mm" backright="0mm">
    <page_header>
        <?= cetak_header() ?>
    </page_header>

    <table align="center">
        <thead>
            <tr>
                <th style="width:10px;" class="no">No.</th>
                <th style="width:98px;text-align:center"><?= $trans('NPM', 'NPM'); ?></th>
                <th style="width:260px;text-align:center"><?= $trans('Nama', 'Nama'); ?></th>
                <th style="width:68px;text-align:center"><?= $trans('StatusMhswID', 'Status Mahasiswa'); ?></th>
                <th class="width:48px;text-align:center">IPK</th>
                <th class="width:98px;text-align:center">FRS</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 0;
            $a = 0;
            foreach ($query as $row) {
                ++$a;
            ?>

                <tr class="mahasiswa_<?= $row->ID ?>">
                    <td style="width:10px;" class="no"><?= ++$no ?>.</td>
                    <td style="width:98px;text-align:center"><?= $row->NPM ?></td>
                    <td style="width:260px;"><?= $row->Nama ?></td>
                    <td style="width:68px;text-align:center"><?= get_field($row->StatusMhswID, 'statusmahasiswa') ?></td>
                    <td style="width:48px;text-align:center" class="text-center"><?= ($row->current_ipk ?? '-') ?: '-' ?></td>
                    <td style="width:98px;">
                        <?php
                        if (!empty($approval[$row->ID]) && count($approval[$row->ID]) > 0) {
                            if (!empty($approval[$row->ID][1])) { ?>
                                <label class="badge badge-secondary" style="cursor:pointer;">Belum disetujui : <?= $approval[$row->ID][1] ?> Matkul</label>
                                <br>
                            <?php }
                            if (!empty($approval[$row->ID][2])) { ?>
                               <label class="badge badge-success" style="cursor:pointer;">Disetujui : <?= $approval[$row->ID][2] ?> Matkul</label>
                                <br>
                            <?php    }
                            if (!empty($approval[$row->ID][3])) { ?>
                               <label class="badge badge-danger" style="cursor:pointer;">Tidak disetujui : <?= $approval[$row->ID][3] ?> Matkul</label>
                                <br>
                        <?php    }
                        } else {
                            echo '<label class="badge badge-secondary">Belum melakukan KRS</label><br>';
                        }
                        echo $row->frs_summary ?? '';
                        ?>
                    </td>

                </tr>
            <?php $a = 0;
            } ?>
            <?php if (count($query) == 0) { ?>
                <tr>
                    <th colspan="8" style="text-align:center">Belum ada data</th>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</page>
