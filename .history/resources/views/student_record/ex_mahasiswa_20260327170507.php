<?php
$trans = static function ($key, $default = '') {
    $value = __('mahasiswa.' . $key);
    return $value === 'mahasiswa.' . $key ? $default : $value;
};
?>

<h5><?= strtoupper($trans('slog', 'Student Record')); ?><br></h5>

<table align="center" border="1">
    <thead>
        <tr>
            <th style="width:10px;" class="no">No.</th>
            <th style="width:98px;text-align:center"><?= $trans('NPM', 'NPM'); ?></th>
            <th style="width:260px;text-align:center"><?= $trans('Nama', 'Nama'); ?></th>
            <th style="width:68px;text-align:center"><?= $trans('StatusMhswID', 'Status Mahasiswa'); ?></th>
            <th style="width:48px;text-align:center">IPK</th>
            <th style="width:220px;text-align:center">FRS</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 0; ?>
        <?php foreach ($query as $row) { ?>
            <tr class="mahasiswa_<?= $row->ID ?>">
                <td style="width:10px;" class="no"><?= ++$no ?>.</td>
                <td style="width:98px;text-align:center"><?= $row->NPM ?></td>
                <td style="width:260px;"><?= $row->Nama ?></td>
                <td style="width:68px;text-align:center"><?= get_field($row->StatusMhswID, 'statusmahasiswa') ?></td>
                <td style="width:48px;text-align:center"><?= ($row->current_ipk ?? '-') ?: '-' ?></td>
                <td style="width:220px;"><?= strip_tags($row->frs_summary ?? '') ?></td>
            </tr>
        <?php } ?>
        <?php if (count($query) == 0) { ?>
            <tr>
                <th colspan="6" style="text-align:center">Belum ada data</th>
            </tr>
        <?php } ?>
    </tbody>
</table>
