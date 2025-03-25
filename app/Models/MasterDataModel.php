<?php

namespace App\Models;

use CodeIgniter\Model;

class MasterDataModel extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kode_nama_id', 'kategori_id', 'NUP', 'merk', 'kondisi', 
        'detail', 'tanggal_perolehan', 'nilai_perolehan', 'qr_code'
    ];

    // Mengambil semua barang dengan informasi kode_barang dan nama_barang
    public function getAllBarang()
    {
        return $this->db->table('barang b')
            ->select('b.*, k.kode_barang, k.nama_barang')
            ->join('kode_nama k', 'b.kode_nama_id = k.id', 'left')
            ->get()
            ->getResultArray();
    }

    // Mengambil barang berdasarkan kategori APBN atau NON APBN
    public function getAssetsByCategory($category)
    {
        return $this->db->table('barang b')
            ->select('b.*, k.kode_barang, k.nama_barang')
            ->join('kode_nama k', 'b.kode_nama_id = k.id', 'left')
            ->where('b.Kategori_id', $category)
            ->get()
            ->getResultArray();
    }

    public function getBarangByKategori($kategori)
    {
        return $this->where('kategori', $kategori)->findAll();
    }
    // Mengambil daftar kode_barang dan nama_barang dari tabel kode_nama
    public function getKodeNamaById($id)
    {
        return $this->db->table('kode_nama')
            ->select('kode_barang, nama_barang')
            ->where('id', $id)
            ->get()
            ->getRowArray();
    }
    public function getKodeNamaList()
    {
        return $this->db->table('kode_nama')
            ->select('id, kode_barang, nama_barang')
            ->get()
            ->getResultArray();
    }

}
