<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class ResetPasswordService
{
    public function save($id): void
    {
        if (!$id) {
            return;
        }

        $resetPassword = get_field($id, 'user', 'Nama');

        DB::table('user')
            ->where('ID', $id)
            ->update(['Password' => md5(trim((string) $resetPassword))]);
    }

    public function save_moodle($id, $jenis): array
    {
        $label = $jenis === 'dosen' ? 'NIP' : 'NPM';
        $setupMoodle = get_setup_app('integrasi_moodle');
        $metadata = json_decode($setupMoodle->metadata ?? '{}', true);

        if (empty($metadata['is_conected'])) {
            return ['status' => 'warning', 'message' => 'Moodle tidak terhubung'];
        }

        $moodleUrl = rtrim($metadata['url'] ?? '', '/');
        $moodleToken = $metadata['token'] ?? '';

        if ($moodleUrl === '' || $moodleToken === '') {
            return ['status' => 'warning', 'message' => 'Konfigurasi Moodle tidak lengkap'];
        }

        try {
            $username = get_field($id, 'user', 'Nama');

            $searchResponse = Http::get($moodleUrl . '/webservice/rest/server.php', [
                'wstoken' => $moodleToken,
                'wsfunction' => 'core_user_get_users_by_field',
                'moodlewsrestformat' => 'json',
                'field' => 'username',
                'values[0]' => $username,
            ]);

            $users = $searchResponse->json();
            if (empty($users) || !isset($users[0]['id'])) {
                return ['status' => 'warning', 'message' => 'Data user tidak ditemukan'];
            }

            Http::post($moodleUrl . '/webservice/rest/server.php', [
                'wstoken' => $moodleToken,
                'wsfunction' => 'core_user_update_users',
                'moodlewsrestformat' => 'json',
                'users[0][id]' => $users[0]['id'],
                'users[0][password]' => $username,
            ]);

            return ['status' => 'success', 'message' => 'Password Dikembalikan ke ' . $label];
        } catch (\Throwable $throwable) {
            return ['status' => 'warning', 'message' => $throwable->getMessage()];
        }
    }

    public function getTahun()
    {
        return DB::table('mahasiswa')
            ->select('TahunMasuk')
            ->distinct()
            ->orderBy('TahunMasuk')
            ->get();
    }
}
