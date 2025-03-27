<?php

namespace App\Controllers;

use App\Models\KodeBarangModel;
use CodeIgniter\RESTful\ResourceController;

class KodeBarangController extends ResourceController
{
    protected $kodeBarangModel;

    public function __construct()
    {
        $this->kodeBarangModel = new KodeBarangModel();
    }

    // **Menampilkan Halaman Master Kode Barang**
    public function masterKode()
    {
        return view('kode/master_kode'); // Sesuai dengan lokasi view kamu
    }

    // **API untuk mengambil data kode barang**
    public function index()
    {
        $data = $this->kodeBarangModel->findAll();
        return $this->response->setStatusCode(200)->setJSON($data);
    }

    // **Tambah kode barang**
    public function create()
    {
        $kodeBarang = $this->request->getPost('kode_barang');
        $namaBarang = $this->request->getPost('nama_barang');

        if (!$kodeBarang || !$namaBarang) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Kode Barang dan Nama Barang wajib diisi.'
            ]);
        }

        $data = [
            'kode_barang' => $kodeBarang,
            'nama_barang' => $namaBarang
        ];

        $model = new \App\Models\KodeBarangModel();
        $insert = $model->insert($data);

        if ($insert) {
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

        if (!$data || empty($data['kode_barang']) || empty($data['nama_barang'])) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data tidak boleh kosong'
            ]);
        }

        $updateData = [
            'kode_barang' => $data['kode_barang'],
            'nama_barang' => $data['nama_barang'],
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
