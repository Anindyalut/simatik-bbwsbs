<?php

namespace App\Models;

use CodeIgniter\Model;

class KodeBarangModel extends Model
{
    protected $table = 'kode_nama';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kode_barang', 'nama_barang', 'kategori_id'];

    
}
