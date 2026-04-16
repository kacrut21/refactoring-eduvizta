<?php

namespace App\Services;

use App\Models\UploadTemplatePkl;
use Illuminate\Support\Facades\DB;

class UploadTemplatePklService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = $this->baseQuery($keyword);

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);

            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get();
    }

    public function count_all($keyword = '')
    {
        return $this->baseQuery($keyword)->count();
    }

    public function get_id($id)
    {
        return UploadTemplatePkl::where('ID', $id)->first();
    }

    public function add(array $data)
    {
        return UploadTemplatePkl::create($data);
    }

    public function edit($id, array $data)
    {
        return UploadTemplatePkl::where('ID', $id)->update($data);
    }

    public function delete($id)
    {
        return UploadTemplatePkl::where('ID', $id)->delete();
    }

    public function findDuplicate($deskripsiFile, $id = '')
    {
        return DB::table('upload_template_pkl')
            ->select('ID')
            ->where('DeskripsiFile', $deskripsiFile)
            ->where('ID', '!=', $id)
            ->limit(1)
            ->first();
    }

    public function updateStatus($id, $status)
    {
        return DB::table('upload_template_pkl')->where('ID', $id)->update(['status' => $status]);
    }

    protected function baseQuery($keyword = '')
    {
        $query = UploadTemplatePkl::query();

        if ($keyword) {
            $query->where(function ($builder) use ($keyword) {
                $builder->orWhere('DeskripsiFile', 'like', '%' . $keyword . '%')
                    ->orWhere('File', 'like', '%' . $keyword . '%');
            });
        }

        return $query;
    }
}
