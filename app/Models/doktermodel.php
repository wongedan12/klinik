<?php

namespace App\Models;

use CodeIgniter\Model;

class DokterModel extends Model
{
    protected $table = 'dokter';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama', 'spesialis', 'foto',
        'senin', 'selasa', 'rabu', 'kamis',
        'jumat', 'sabtu', 'minggu'
    ];
}
