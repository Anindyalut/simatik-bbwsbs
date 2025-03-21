<?php

namespace App\Models;

use CodeIgniter\Model;

class DokumentasiModel extends Model
{
    protected $table = 'dokumentasi_barang';
    protected $primaryKey = 'id';
    protected $allowedFields = ['barang_id', 'file_path', 'created_at'];
}
