<?php

namespace App\Services;

use App\Models\MUser;
use Illuminate\Support\Facades\DB;

class UserService
{
    #Function for get data dan pagination
    public function get_data($limit, $offset, $TabelUserID = '', $keyword = '')
    {
        $query = MUser::query();

        if ($TabelUserID) {
            $query->where('TabelUserID', $TabelUserID);
        }
        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('Nama', 'like', "%{$keyword}%")
                  ->orWhere('NamaEntity', 'like', "%{$keyword}%");
            });
        }

        $query->orderBy('Nama', 'ASC');
        $query->where('Nama', '!=', 'adminedu');

        if ($limit !== null && $limit !== '') {
            $query->take($limit);
            if ($offset !== null && $offset !== '') {
                $query->skip($offset);
            }
        }

        return $query->get();
    }

    #Function for count all total row data
    public function count_all($TabelUserID = '', $keyword = '')
    {
        $query = MUser::query();

        if ($TabelUserID) {
            $query->where('TabelUserID', $TabelUserID);
        }
        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('Nama', 'like', "%{$keyword}%")
                  ->orWhere('NamaEntity', 'like', "%{$keyword}%");
            });
        }

        $query->where('Nama', '!=', 'adminedu');

        return $query->count();
    }

    #Function for get data with id
    public function get_id($id)
    {
        return MUser::where('ID', $id)->first();
    }

    #Function for add data
    public function add($data)
    {
        return MUser::create($data);
    }

    #Function for edit data
    public function edit($id, $data)
    {
        return MUser::where('ID', $id)->update($data);
    }

    #Function for delete/remove data
    public function delete($id)
    {
        return MUser::where('ID', $id)->delete();
    }

    #Function for changeid (AJAX dropdown populate)
    public function changeid($TabelUserID, $EntityID = '')
    {
        $q = collect();
        if ($TabelUserID == 1) {
            $q = DB::table('karyawan')
                ->selectRaw("CONCAT(NIP,' || ',Nama) as Nama, ID")
                ->get();
        } elseif ($TabelUserID == 2) {
            $q = DB::table('dosen')
                ->selectRaw("CONCAT(NIP,' || ',Nama) as Nama, ID")
                ->get();
        } elseif ($TabelUserID == 4) {
            $q = DB::table('mahasiswa')
                ->selectRaw("CONCAT(NPM,' || ',Nama) as Nama, ID")
                ->get();
        }

        $html = '';
        foreach ($q as $r) {
            $s = ($r->ID == $EntityID) ? 'selected' : '';
            $html .= "<option {$s} value='" . e($r->ID) . "'>" . e($r->Nama) . "</option>";
        }
        return $html;
    }

    #Function for save (create/update)
    public function save($save, $inputData)
    {
        $TabelUserID = $inputData['TabelUserID'] ?? '';
        $EntityID = $inputData['EntityID'] ?? '';
        $Username = $inputData['Username'] ?? '';
        $Password = $inputData['Password'] ?? '';
        $LevelID = $inputData['LevelID'] ?? [];
        $ID = $inputData['ID'] ?? null;

        $input = [];
        $input['TabelUserID'] = $TabelUserID;

        $NamaEntity = '';
        if ($EntityID) {
            if ($TabelUserID == 1) {
                $NamaEntity = get_field($EntityID, 'karyawan', 'Nama');
            } elseif ($TabelUserID == 2) {
                $NamaEntity = get_field($EntityID, 'dosen', 'Nama');
            } elseif ($TabelUserID == 4) {
                $NamaEntity = get_field($EntityID, 'mahasiswa', 'Nama');
            }
        } else {
            //
        }

        $input['EntityID'] = $EntityID;
        $input['Nama'] = $Username;
        $input['NamaEntity'] = $NamaEntity;
        if ($Password) {
            $input['Password'] = md5($Password);
        }

        if (is_array($LevelID) && count($LevelID) > 0) {
            $input['akses_crp'] = 1;
        } else {
            $input['akses_crp'] = 0;
        }

        if ($save == 1) {
            $input['createdAt'] = date('Y-m-d H:i:s');
            $this->add($input);

            if ($TabelUserID == 1) {
                $upd_karyawan['isUser'] = 1;
                DB::table('karyawan')->where('ID', $EntityID)->update($upd_karyawan);
            }
        }

        if ($save == 2) {
            if ($this->edit($ID, $input)) {

                $uid = DB::table('user')
                    ->where('ID', $ID)
                    ->where('TabelUserID', 1)
                    ->first();

                if ($uid) {
                    DB::table('leveluser')->where('UserID', $uid->ID)->delete();

                    foreach ($LevelID as $lvl) {
                        if ($lvl) {
                            $input3 = [];
                            $input3['LevelID'] = $lvl;
                            $input3['UserID'] = $uid->ID;
                            DB::table('leveluser')->insert($input3);
                        }
                    }
                }
            }
        }
    }

    #Function for generate_user
    public function generate_user($tabel)
    {
        $output = 'Anda berhasil sudah generate user ' . $tabel;
        $output .= '<br><br><br>';

        if ($tabel == 'mahasiswa') {
            $sqldelete = "DELETE FROM user WHERE TabelUserID = '4'";
            $select = "SELECT 4,ID,Nama,NPM,MD5(NPM) FROM mahasiswa";
            DB::statement($sqldelete);
            $output .= $sqldelete;
        } elseif ($tabel == 'dosen') {
            $sqldelete = "DELETE FROM user WHERE TabelUserID = '2'";
            $select = "SELECT 2,ID,Nama,NIP,MD5(NIP) FROM dosen";
            DB::statement($sqldelete);
            $output .= $sqldelete;
        } elseif ($tabel == 'karyawan') {
            $sqldelete = "DELETE FROM user WHERE TabelUserID = '1' AND Nama != 'admin'";
            $select = "SELECT 1,ID,Nama,NIP,MD5(NIP) FROM karyawan";
            // Tidak ada eksekusi di CI3 asli untuk karyawan delete, hanya assign saja
        }

        $sql = "INSERT INTO user (TabelUserID,EntityID,NamaEntity,Nama,Password) " . $select;
        $output .= '<br>';

        DB::statement($sql);
        $output .= $sql;

        return $output;
    }

    #Function for generate_all_user
    public function generate_all_user()
    {
        $output = '<p>';
        $sqldelete = "DELETE FROM user WHERE Nama != 'admin'";
        DB::statement($sqldelete);
        $output .= $sqldelete;
        $output .= '<br>';
        $output .= 'drop all user in table user success';
        $output .= '</p>';

        $output .= '<p>';
        $sqlalter = "ALTER TABLE `user` AUTO_INCREMENT = 2";
        DB::statement($sqlalter);
        $output .= $sqlalter;
        $output .= '<br>';
        $output .= 'set ID start from 2 in table user success';
        $output .= '</p>';

        $output .= '<p>';
        $sqlinsert1 = "INSERT INTO user (TabelUserID,EntityID,NamaEntity,Nama,Password) SELECT 1,ID,Nama,NIP,MD5(NIP) FROM karyawan";
        $sqlinsert2 = "INSERT INTO user (TabelUserID,EntityID,NamaEntity,Nama,Password) SELECT 2,ID,Nama,NIP,MD5(NIP) FROM dosen";
        $sqlinsert3 = "INSERT INTO user (TabelUserID,EntityID,NamaEntity,Nama,Password) SELECT 4,ID,Nama,NPM,MD5(NPM) FROM mahasiswa";
        DB::statement($sqlinsert1);
        DB::statement($sqlinsert2);
        DB::statement($sqlinsert3);
        $output .= $sqlinsert1 . '<br>' . $sqlinsert2 . '<br>' . $sqlinsert3;
        $output .= '<br>';
        $output .= 'insert all user into table user success';
        $output .= '</p>';

        return $output;
    }

    #Function for get_data_mahasiswa
    public function get_data_mahasiswa($limit, $offset, $ProgramID = '', $ProdiID = '', $StatusMhswID = '', $TahunMasuk = '', $keyword = '')
    {
        $user = get_id(session('UserID'), 'user');

        $arrProgram = null;
        $arrProdi = null;
        if ($user && $user->ProgramID) {
            $arrProgram = explode(",", $user->ProgramID);
        }
        if ($user && $user->ProdiID) {
            $arrProdi = explode(",", $user->ProdiID);
        }

        $query = DB::table('mahasiswa')
            ->selectRaw("mahasiswa.*, user.ID as UserID")
            ->join('user', function ($join) {
                $join->on('user.EntityID', '=', 'mahasiswa.ID')
                     ->where('user.TabelUserID', '=', '4');
            });

        if ($ProgramID) {
            $ProgramID = explode(',', $ProgramID);
            $query->whereIn('mahasiswa.ProgramID', $ProgramID);
        } else {
            if (!in_array('SPR', explode(',', session('LevelKode', '')))) {
                if ($arrProgram) {
                    $query->whereIn('mahasiswa.ProgramID', $arrProgram);
                }
            }
        }

        if ($ProdiID) {
            $ProdiID = explode(',', $ProdiID);
            $query->whereIn('mahasiswa.ProdiID', $ProdiID);
        } else {
            if (!in_array('SPR', explode(',', session('LevelKode', '')))) {
                if ($arrProdi) {
                    $query->whereIn('mahasiswa.ProdiID', $arrProdi);
                }
            }
        }

        if ($StatusMhswID) {
            $query->where('mahasiswa.StatusMhswID', $StatusMhswID);
        }
        if ($TahunMasuk) {
            $query->where('mahasiswa.TahunMasuk', $TahunMasuk);
        }
        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('mahasiswa.Nama', 'like', "%{$keyword}%")
                  ->orWhere('mahasiswa.NPM', 'like', "%{$keyword}%");
            });
        }

        if ($limit !== null && $limit !== '') {
            $query->take($limit);
            if ($offset !== null && $offset !== '') {
                $query->skip($offset);
            }
        }

        return $query->get();
    }

    #Function for count_data_mahasiswa
    public function count_data_mahasiswa($ProgramID = '', $ProdiID = '', $StatusMhswID = '', $TahunMasuk = '', $keyword = '')
    {
        $user = get_id(session('UserID'), 'user');

        $arrProgram = null;
        $arrProdi = null;
        if ($user && $user->ProgramID) {
            $arrProgram = explode(",", $user->ProgramID);
        }
        if ($user && $user->ProdiID) {
            $arrProdi = explode(",", $user->ProdiID);
        }

        $query = DB::table('mahasiswa')
            ->selectRaw("mahasiswa.*, user.ID as UserID")
            ->join('user', function ($join) {
                $join->on('user.EntityID', '=', 'mahasiswa.ID')
                     ->where('user.TabelUserID', '=', '4');
            });

        if ($ProgramID) {
            $ProgramID = explode(',', $ProgramID);
            $query->whereIn('mahasiswa.ProgramID', $ProgramID);
        } else {
            if (!in_array('SPR', explode(',', session('LevelKode', '')))) {
                if ($arrProgram) {
                    $query->whereIn('mahasiswa.ProgramID', $arrProgram);
                }
            }
        }

        if ($ProdiID) {
            $ProdiID = explode(',', $ProdiID);
            $query->whereIn('mahasiswa.ProdiID', $ProdiID);
        } else {
            if (!in_array('SPR', explode(',', session('LevelKode', '')))) {
                if ($arrProdi) {
                    $query->whereIn('mahasiswa.ProdiID', $arrProdi);
                }
            }
        }

        if ($StatusMhswID) {
            $query->where('mahasiswa.StatusMhswID', $StatusMhswID);
        }
        if ($TahunMasuk) {
            $query->where('mahasiswa.TahunMasuk', $TahunMasuk);
        }
        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('mahasiswa.Nama', 'like', "%{$keyword}%")
                  ->orWhere('mahasiswa.NPM', 'like', "%{$keyword}%");
            });
        }

        return $query->count();
    }

    #Function for get_data_dosen
    public function get_data_dosen($limit, $offset, $ProdiID = '', $Jabatan = '', $Status = '', $keyword = '')
    {
        $user = get_id(session('UserID'), 'user');

        $dosenUsers = DB::table('user')
            ->selectRaw('MAX(ID) as ID, Nama')
            ->whereIn('TabelUserID', [1, 2])
            ->groupBy('Nama');

        $arrProdi = null;
        if ($user && $user->ProdiID) {
            $arrProdi = explode(",", $user->ProdiID);
        }

        $query = DB::table('dosen')
            ->selectRaw('dosen.*, dosen_user.ID as UserID')
            ->joinSub($dosenUsers, 'dosen_user', function ($join) {
                $join->on('dosen_user.Nama', '=', 'dosen.NIP')
                    ->orOn('dosen_user.Nama', '=', 'dosen.NIDN');
            });

        if ($ProdiID) {
            $ProdiID = explode(',', $ProdiID);
            $query->whereIn('dosen.ProdiID', $ProdiID);
        } else {
            if (!in_array('SPR', explode(',', session('LevelKode', '')))) {
                if ($arrProdi) {
                    $query->where(function ($q) use ($arrProdi) {
                        $q->whereIn('dosen.ProdiID', $arrProdi)
                          ->orWhereNull('dosen.ProdiID')
                          ->orWhere('dosen.ProdiID', '')
                          ->orWhere('dosen.ProdiID', 0)
                          ->orWhere('dosen.ProdiID', '0');
                    });
                }
            }
        }
        if ($Jabatan) {
            $query->where('dosen.JabatanID', $Jabatan);
        }
        // Logika asli CI3: $Status && false → kondisi ini tidak pernah aktif
        if ($Status && false) {
            $query->where('dosen.StatusPegawai', $Status);
        }
        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('dosen.Nama', 'like', "%{$keyword}%")
                  ->orWhere('dosen.NIP', 'like', "%{$keyword}%");
            });
        }

        if ($limit !== null && $limit !== '') {
            $query->take($limit);
            if ($offset !== null && $offset !== '') {
                $query->skip($offset);
            }
        }

        return $query
            ->groupBy(
                'dosen.ID',
                'dosen.NIP',
                'dosen.NIDN',
                'dosen.Nama',
                'dosen.Title',
                'dosen.Gelar',
                'dosen.ProdiID',
                'dosen.StatusPegawai',
                'dosen.JabatanID',
                'dosen.Foto',
                'dosen.Kelamin',
                'dosen_user.ID'
            )
            ->get();
    }

    #Function for count_data_dosen
    public function count_data_dosen($ProdiID = '', $Jabatan = '', $Status = '', $keyword = '')
    {
        $user = get_id(session('UserID'), 'user');

        $dosenUsers = DB::table('user')
            ->selectRaw('MAX(ID) as ID, Nama')
            ->whereIn('TabelUserID', [1, 2])
            ->groupBy('Nama');

        $arrProdi = null;
        if ($user && $user->ProdiID) {
            $arrProdi = explode(",", $user->ProdiID);
        }

        $query = DB::table('dosen')
            ->select('dosen.ID')
            ->joinSub($dosenUsers, 'dosen_user', function ($join) {
                $join->on('dosen_user.Nama', '=', 'dosen.NIP')
                    ->orOn('dosen_user.Nama', '=', 'dosen.NIDN');
            });

        if ($ProdiID) {
            $ProdiID = explode(',', $ProdiID);
            $query->whereIn('dosen.ProdiID', $ProdiID);
        } else {
            if (!in_array('SPR', explode(',', session('LevelKode', '')))) {
                if ($arrProdi) {
                    $query->where(function ($q) use ($arrProdi) {
                        $q->whereIn('dosen.ProdiID', $arrProdi)
                          ->orWhereNull('dosen.ProdiID')
                          ->orWhere('dosen.ProdiID', '')
                          ->orWhere('dosen.ProdiID', 0)
                          ->orWhere('dosen.ProdiID', '0');
                    });
                }
            }
        }
        if ($Jabatan) {
            $query->where('dosen.JabatanID', $Jabatan);
        }
        // Logika asli CI3: $Status && false → kondisi ini tidak pernah aktif
        if ($Status && false) {
            $query->where('dosen.StatusPegawai', $Status);
        }
        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('dosen.Nama', 'like', "%{$keyword}%")
                  ->orWhere('dosen.NIP', 'like', "%{$keyword}%");
            });
        }

        return $query->distinct('dosen.ID')->count('dosen.ID');
    }

    #Function for get_data_karyawan
    public function get_data_karyawan($limit, $offset, $Jabatan1 = '', $keyword = '')
    {
        $query = DB::table('karyawan')
            ->selectRaw("karyawan.*, user.ID as UserID")
            ->join('user', function ($join) {
                $join->on('user.EntityID', '=', 'karyawan.ID')
                     ->where('user.TabelUserID', '=', '1');
            });

        if ($Jabatan1) {
            $query->where('karyawan.Jabatan1', $Jabatan1);
        }
        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('karyawan.Nama', 'like', "%{$keyword}%")
                  ->orWhere('karyawan.NIP', 'like', "%{$keyword}%");
            });
        }

        if ($limit !== null && $limit !== '') {
            $query->take($limit);
            if ($offset !== null && $offset !== '') {
                $query->skip($offset);
            }
        }

        return $query->get();
    }

    #Function for count_data_karyawan
    public function count_data_karyawan($Jabatan1 = '', $keyword = '')
    {
        $query = DB::table('karyawan')
            ->select('karyawan.ID')
            ->join('user', function ($join) {
                $join->on('user.EntityID', '=', 'karyawan.ID')
                     ->where('user.TabelUserID', '=', '1');
            });

        if ($Jabatan1) {
            $query->where('karyawan.Jabatan1', $Jabatan1);
        }
        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('karyawan.Nama', 'like', "%{$keyword}%")
                  ->orWhere('karyawan.NIP', 'like', "%{$keyword}%");
            });
        }

        return $query->count();
    }
}
