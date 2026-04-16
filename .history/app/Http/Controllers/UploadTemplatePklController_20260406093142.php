<?php

namespace App\Http\Controllers;

use App\Services\UploadTemplatePklService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class UploadTemplatePklController extends Controller
{
    protected UploadTemplatePklService $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(UploadTemplatePklService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_upload_template_pkl', 'Create');
            $this->Update = cek_level($levelUser, 'c_upload_template_pkl', 'Update');
            $this->Delete = cek_level($levelUser, 'c_upload_template_pkl', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        return view('upload_template_pkl.v_upload_template_pkl', [
            'Create' => $this->Create,
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword', '');
        $limit = 10;
        $jml = $this->service->count_all($keyword);

        return view('upload_template_pkl.s_upload_template_pkl', [
            'offset' => $offset,
            'query' => $this->service->get_data($limit, $offset, $keyword),
            'link' => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ]);
    }

    public function add()
    {
        return view('upload_template_pkl.f_upload_template_pkl', [
            'save' => 1,
            'row' => null,
        ]);
    }

    public function view($id)
    {
        return view('upload_template_pkl.f_upload_template_pkl', [
            'row' => $this->service->get_id($id),
            'save' => 2,
        ]);
    }

    public function save(Request $request, $save)
    {
        $id = $request->input('ID', '');
        $fileLama = $request->input('fileLama', '');
        $deskripsiFile = $request->input('DeskripsiFile', '');
        $fileName = $fileLama;

        $directory = CLIENT_PATH . DIRECTORY_SEPARATOR . 'upload_template_pkl';
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        if ($request->hasFile('File') && $request->file('File')->isValid()) {
            $extension = strtolower($request->file('File')->getClientOriginalExtension());
            if (!in_array($extension, ['pdf', 'doc', 'docx'], true)) {
                return response('The filetype you are attempting to upload is not allowed.');
            }

            $originalName = $request->file('File')->getClientOriginalName();
            $fileName = $this->resolveUploadFileName($directory, $originalName);
            $request->file('File')->move($directory, $fileName);
        }

        $input = [
            'File' => $fileName,
            'DeskripsiFile' => $deskripsiFile,
        ];

        $cek = $this->service->findDuplicate($deskripsiFile, $id);
        if (!empty($cek)) {
            return response('gagal');
        }

        if ((string) $save === '1') {
            $input['createdAt'] = date('Y-m-d H:i:s');
            $this->service->add($input);
            log_akses('Tambah', 'Menambah Data Upload Template PKL untuk industri Dengan Nama ' . $deskripsiFile);

            return response('');
        }

        if ((string) $save === '2') {
            $this->service->edit($id, $input);
        }

        return response('');
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $html = '';

        for ($x = 0; $x <= count($checkid) - 1; $x++) {
            log_akses('Hapus', 'Menghapus Data  Upload Template PKL untuk industri Dengan Nama File ' . get_field($checkid[$x], 'upload_template_pkl', 'File'));
            $this->service->delete($checkid[$x]);
            $html .= '<script>$(".upload_template_' . $checkid[$x] . '").remove();</script>';
        }

        return $html;
    }

    public function bukatutup(Request $request)
    {
        $this->service->updateStatus($request->input('id', ''), $request->input('status', ''));

        return response('');
    }

    protected function resolveUploadFileName($directory, $originalName)
    {
        $originalName = trim((string) $originalName);
        if ($originalName === '') {
            return uniqid('upload_template_pkl_', true);
        }

        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $filename = pathinfo($originalName, PATHINFO_FILENAME);
        $candidate = $originalName;
        $counter = 1;

        while (file_exists($directory . DIRECTORY_SEPARATOR . $candidate)) {
            $suffix = '_' . $counter;
            $candidate = $filename . $suffix . ($extension ? '.' . $extension : '');
            $counter++;
        }

        return $candidate;
    }
}
