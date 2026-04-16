<?php

namespace App\Http\Controllers;

use App\Services\TahunService;
use Illuminate\Http\Request;

class TahunController extends Controller
{
    protected $service;

    public function __construct(TahunService $service)
    {
        $this->service = $service;
    }

    /**
     * Migrasi endpoint untuk kompatibilitas AJAX lama.
     */
    public function changetahun(Request $request)
    {
        $programID = $request->input('ProgramID', '');
        $tahunID = $request->input('TahunID', $request->input('tahun', ''));
        $statusMhswID = $request->input('StatusMhswID', '');

        $options = $this->service->changetahunOptions($programID, $tahunID, $statusMhswID);

        return response($options);
    }
}
