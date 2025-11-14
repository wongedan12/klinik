<?php

namespace App\Models;

use CodeIgniter\Model;

class klinikmodel extends Model
{
    protected $table = 'order';
    protected $primaryKey = 'id';
    protected $allowedFields = ['pelanggan', 'date', 'approved_status', 'order_status'];
    
    public function getorder($idorder = false)
    {
        if ($idorder == false) {
            return $this->findAll();
        }

        return $this->where(['id' => $idorder])->first();
    }
}
?>