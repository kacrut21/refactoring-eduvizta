<?php

namespace App\Services;

use App\Models\AlumniTestimonial;
use Illuminate\Support\Facades\DB;

class AlumniTestimonialService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = DB::table('alumni_tbl_testimonial')->select('*');

        if ($keyword) {
            $query->where('npm', 'like', "%{$keyword}%");
        }

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get()->map(fn($item) => (array) $item)->toArray();
    }

    public function count_all($keyword = '')
    {
        $query = DB::table('alumni_tbl_testimonial');

        if ($keyword) {
            $query->where('npm', 'like', "%{$keyword}%");
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return DB::table('alumni_tbl_testimonial')->where('id', $id)->first();
    }

    public function add($data)
    {
        return DB::table('alumni_tbl_testimonial')->insertGetId($data);
    }

    public function edit($id, $data)
    {
        return DB::table('alumni_tbl_testimonial')->where('id', $id)->update($data);
    }

    public function delete($id)
    {
        return DB::table('alumni_tbl_testimonial')->where('id', $id)->delete();
    }
}
