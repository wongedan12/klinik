<?php

namespace App\Controllers;

class Tentang extends BaseController
{
    public function index()
    {
        echo view('layout/header');
        echo view('tentang/tentang');
        echo view('layout/footer');
    }
}
