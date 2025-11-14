<?php 

namespace App\Controllers;
use App\Models\LayananModel;

class Layanan extends BaseController
{
    public function index()
    {
        $model = new LayananModel();
        $data['layanan'] = $model->findAll(); // ambil semua data layanan

        echo view('layout/header');
        echo view('layanan/index', $data); // kirim data ke view
        echo view('layout/footer');
    }
}
