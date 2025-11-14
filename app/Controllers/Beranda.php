<?php

namespace App\Controllers;

class Beranda extends BaseController
{
    public function index()
    {
        echo view('layout/header');
        echo view('beranda/beranda');
        echo view('layout/footer');
    }
}
