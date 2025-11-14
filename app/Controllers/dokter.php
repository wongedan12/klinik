<?php

namespace App\Controllers;
use App\Models\DokterModel;

class Dokter extends BaseController
{
    public function index()
    {
        $model = new DokterModel();
        $data['dokter'] = $model->findAll();

        return view('jadwal/index', $data);
    }
}
