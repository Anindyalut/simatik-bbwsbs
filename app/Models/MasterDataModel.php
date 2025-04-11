<?php

namespace App\Models;

use CodeIgniter\Model;

class MasterDataModel extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kode_nama_id', 'kategori_id', 'NUP', 'merk', 'kondisi', 'detail',
        'tanggal_perolehan', 'nilai_perolehan', 'qr_code'
    ];
    protected $useTimestamps = true; // Biar created_at & updated_at otomatis


    public function getAllBarang()
    {
        return $this->db->table('barang b')
            ->select('b.*, k.kode_barang, k.nama_barang')
            ->join('kode_nama k', 'b.kode_nama_id = k.id', 'left')
            ->get()
            ->getResultArray();
    }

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
    // Tambahkan fungsi untuk menghapus barang berdasarkan ID
    public function deleteBarangById($id)
    {
        return $this->where('id', $id)->delete();
    }
// Fungsi untuk mengambil data barang berdasarkan ID
    public function getBarangById($id)
    {
        return $this->db->table('barang')
            ->select('barang.*, kode_nama.kode_barang, kode_nama.nama_barang')
            ->join('kode_nama', 'barang.kode_nama_id = kode_nama.id', 'left')
            ->where('barang.id', $id)
            ->get()
            ->getRowArray();
    }

    // Fungsi untuk update data barang berdasarkan ID
    public function updateBarang($id, $data)
    {
        return $this->update($id, $data);
    }

    public function getKodeNamaListByKategori($kategoriId)
    {
        return $this->db->table('kode_nama')
            ->where('kategori_id', $kategoriId)
            ->get()
            ->getResultArray();
    }

    public function getJumlahKondisi($kategori, $kondisi)
    {
        return $this->join('kategori', 'kategori.id = barang.kategori_id')
                    ->where('kategori.nama', $kategori)
                    ->where('barang.kondisi', $kondisi)
                    ->countAllResults();
    }
    public function hitungKondisiByKategori($kategori, $kondisi)
    {
        return $this->join('kategori', 'kategori.id = barang.kategori_id')
                    ->where('kategori.nama', $kategori)
                    ->where('barang.kondisi', $kondisi)
                    ->countAllResults();
    }

}
