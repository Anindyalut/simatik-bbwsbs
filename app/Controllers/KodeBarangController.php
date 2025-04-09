<?php

namespace App\Controllers;

use App\Models\KodeBarangModel;
use App\Models\KategoriModel;
use CodeIgniter\RESTful\ResourceController;

class KodeBarangController extends ResourceController
{
    protected $kodeBarangModel;

    public function __construct()
    {
        $this->kodeBarangModel = new KodeBarangModel();
    }

    // **Menampilkan Halaman Master Kode Barang**
    public function halamanMasterKode()
    {
        $kategoriModel = new KategoriModel();
        $kategoriList = $kategoriModel->findAll();

        $db = \Config\Database::connect();
        $builder = $db->table('kode_nama'); // Ganti 'kode_barang' jika memang nama tabelnya 'kode_nama'
        $builder->select('kode_nama.*, kategori.nama as nama_kategori');
        $builder->join('kategori', 'kategori.id = kode_nama.kategori_id', 'left');
        $kodeBarang = $builder->get()->getResultArray();

        return view('kode/master_kode', [
            'kodeBarang' => $kodeBarang,
            'kategoriList' => $kategoriList
        ]);
    }

    // **API untuk mengambil data kode barang**
    public function index()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('kode_nama');
        $builder->select('kode_nama.*, kategori.nama as nama_kategori');
        $builder->join('kategori', 'kategori.id = kode_nama.kategori_id', 'left');

        $data = $builder->get()->getResultArray();

        return $this->response->setJSON($data);
    }

    // **Tambah kode barang**
    public function create()
    {
        $kodeBarang = $this->request->getPost('kode_barang');
        $namaBarang = $this->request->getPost('nama_barang');
        $kategoriId = $this->request->getPost('kategori_id'); // <-- gunakan nama field sesuai DB

        if (!$kodeBarang || !$namaBarang || !$kategoriId) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Semua field wajib diisi.'
            ]);
        }

        $data = [
            'kode_barang' => $kodeBarang,
            'nama_barang' => $namaBarang,
            'kategori_id' => $kategoriId // <-- pastikan pakai nama kolom DB
        ];

        if ($this->kodeBarangModel->insert($data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Data berhasil ditambahkan.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Gagal menambahkan data.'
            ]);
        }
    }

    public function update($id = null) 
    {
        if ($id === null) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'ID tidak valid'
            ]);
        }

        $kodeBarangModel = new KodeBarangModel();
        
        // Pastikan membaca JSON yang dikirim dari fetch
        $json = file_get_contents("php://input");
        $data = json_decode($json, true);

        if (
            !$data || 
            empty($data['kode_barang']) || 
            empty($data['nama_barang']) || 
            empty($data['kategori_id']) 
        ) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data tidak boleh kosong'
            ]);
        }

        $updateData = [
            'kode_barang' => $data['kode_barang'],
            'nama_barang' => $data['nama_barang'],
            'kategori_id' => $data['kategori_id']
        ];

        if ($kodeBarangModel->update($id, $updateData)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Data berhasil diperbarui'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Gagal memperbarui data'
            ]);
        }
    }

    // **Hapus kode barang**
    public function delete($id = null)
    {
        if ($id === null) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'ID tidak ditemukan']);
        }

        if ($this->kodeBarangModel->find($id)) {
            $this->kodeBarangModel->delete($id);
            return $this->response->setJSON(['status' => 'success', 'message' => 'Data berhasil dihapus']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan']);
        }
    }
    
}
