<?php

namespace App\Controllers;

use App\Models\klinikmodel;

class order extends BaseController
{
    protected $klinikmodel;
    public function __construct()
    {
        $this-> klinikmodel = new klinikmodel();
    }

   

    public function index()
    {
        $model = new klinikmodel();

       
        $data['order'] = $model->findAll();

        
        return view('order/index', $data);
    }

      public function detail($id)
{
    $order = $this->klinikmodel->find($id);

    if (!$order) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException('Order tidak ditemukan dengan ID: ' . $id);
    }

    $data = [
        'order' => $order
    ];

    return view('order/detail', $data);
}

     public function hapus($id) {
        $this->klinikmodel->delete($id);
        session()->setFlashdata('pesan','Data Berhasil Dihapus');
        return redirect()->to('/order');
    }
       public function ubah($id)
    {
        $data = [
            'title' => 'Form Ubah Data order',
            'validation' => \Config\Services::validation(),
            'order' => $this->klinikmodel->getorder($id)
        ];

        return view('order/ubah', $data);
    }

    public function update($id)
    {
        if (!$this->validate([
            'pelanggan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} harus diisi.'
                ]
            ],   
        ])) {
            $validation = \Config\Services::validation();
            return redirect()->to('order/ubah/' . $id)->withInput()->with('validation', $validation);
        }
        

        $this->klinikmodel->save([
            'id' => $id,
            'pelanggan' => $this->request->getVar('pelanggan'),
            'date' => $this->request->getVar('date'),
            'approved_status' => $this->request->getVar('approved_status'),
            'order_status' => $this->request->getVar('order_status')
        ]);

        session()->setFlashdata('pesan', 'Data order berhasil diubah.');
        return redirect()->to('/order');
    }
    public function tambah()
    {
        $data = [
            'title' => 'Form Tambah Data order',
            'validation' => \Config\Services::validation()
        ];

        return view('order/tambah', $data);
    }
    

   public function simpan()
    {
      if (!$this->validate([
        'pelanggan' => [
          'rules' => 'required',
          'errors' => [
            'required' => '{field} harus diisi.'
          ]
        ],
      ])) {
        $validation = \Config\Services::validation();
        return redirect()->to('order/tambah')->withInput()->with('validation', $validation);
      }

      $this->klinikmodel->save([  
        'pelanggan' => $this->request->getVar('pelanggan'),
        'date' => $this->request->getVar('date'),
        'approved_status' => $this->request->getVar('approved_status'),
        'order_status' => $this->request->getVar('order_status'),
      ]);
      
      session()->setFlashdata('pesan', 'Data berhasil ditambahkan.');
      return redirect()->to('/order');
    }


}