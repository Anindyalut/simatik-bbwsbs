<?php

namespace App\Controllers;

use App\Models\MasterDataModel;
use App\Models\DokumentasiModel;
use App\Models\KodeBarangModel;
use App\Models\KategoriModel;
use CodeIgniter\Controller;

class MasterData extends Controller
{
    protected $masterDataModel;
    protected $dokumentasiModel;
    public function __construct()
    {
        $this->masterDataModel = new MasterDataModel();
        $this->dokumentasiModel = new DokumentasiModel();
    }

    public function master_data_apbn()
    {
        $data['assets'] = $this->masterDataModel->getAssetsByCategory(1); // 1 = APBN
        $data['kode_barang_list'] = $this->masterDataModel->getKodeNamaListByKategori(1); // 1 = APBN

        return view('barang/master_data_apbn', $data);
    }

    public function master_data_non_apbn()
    {
        $data['assets'] = $this->masterDataModel->getAssetsByCategory(2); // 2 = Non-APBN
        $data['kode_barang_list'] = $this->masterDataModel->getKodeNamaListByKategori(2); // Hanya yang kategori Non-APBN

        return view('barang/master_data_non_apbn', $data);
    }


    public function index()
    {
        $data['assets'] = $this->masterDataModel->getAllBarang();
        $data['kode_barang_list'] = $this->masterDataModel->getKodeNamaList();

        return view('barang/master_data_apbn', $data);
    }
    public function detail_barang($id)
    {
        $model = new MasterDataModel();
        $asset = $model->select('barang.*, kode_nama.nama_barang, kode_nama.kode_barang, kategori.nama AS kategori_nama')
            ->join('kode_nama', 'barang.kode_nama_id = kode_nama.id')
            ->join('kategori', 'barang.kategori_id = kategori.id')
            ->where('barang.id', $id)
            ->first();

        if (!$asset) {
            return redirect()->to(base_url('barang/master_data_apbn'))->with('error', 'Data tidak ditemukan.');
        }

        // Ambil semua dokumentasi barang
        $dokumentasiModel = new DokumentasiModel();
        $dokumentasi = $dokumentasiModel->where('barang_id', $id)->findAll();

        // Ambil satu gambar pertama sebagai gambar utama
        $gambarUtama = !empty($dokumentasi) ? $dokumentasi[0] : null;

        return view('barang/detail_barang', [
            'asset' => $asset,
            'dokumentasi' => $dokumentasi,
            'gambarUtama' => $gambarUtama
        ]);
    }
    public function testLog()
    {
        log_message('error', '🔥 Ini log error test dari method testLog');
        log_message('info', 'ℹ️ Ini log info test dari method testLog');

        return $this->response->setJSON(['status' => 'ok']);
    }

    public function tambahBarangApbn()
    {
        $masterDataModel = new MasterDataModel();
        $dokumentasiModel = new DokumentasiModel();

        // Ambil data dari form
        $kodeNamaId = $this->request->getPost('kode_barang'); 
        $merk = $this->request->getPost('merk');
        $nup = $this->request->getPost('nup');
        $tanggalPerolehan = $this->request->getPost('tanggal_perolehan');
        $nilaiPerolehan = $this->request->getPost('nilai_perolehan');
        $detail = $this->request->getPost('detail');
        $kondisi = $this->request->getPost('kondisi');

        // Kategori ID APBN (misal: 1)
        $kategoriId = 1;

        // Validasi minimal
        if (!$kodeNamaId || !$merk || !$nup) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data tidak lengkap. Pastikan Kode Barang, Merk, dan NUP terisi.'
            ]);
        }

        // Cek apakah kodeNamaId valid dan milik kategori APBN
        $db = \Config\Database::connect();
        $cekKode = $db->table('kode_nama')->getWhere(['id' => $kodeNamaId])->getRow();

        if (!$cekKode || $cekKode->kategori_id != $kategoriId) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Kode Barang tidak valid untuk kategori APBN.'
            ]);
        }

        // Simpan ke tabel barang
        $barangId = $masterDataModel->insert([
            'kode_nama_id' => $kodeNamaId,
            'merk' => $merk,
            'NUP' => $nup,
            'tanggal_perolehan' => $tanggalPerolehan,
            'nilai_perolehan' => $nilaiPerolehan,
            'detail' => $detail,
            'kategori_id' => $kategoriId,
            'kondisi' => $kondisi,
        ]);

        // Simpan dokumentasi jika ada
        $files = $this->request->getFileMultiple('dokumentasi');

        if ($files && count($files)) {
            foreach ($files as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move('uploads/dokumentasi/', $newName);

                    $dokumentasiModel->save([
                        'barang_id' => $barangId,
                        'file_path' => 'uploads/dokumentasi/' . $newName,
                    ]);
                }
            }
        }

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Barang berhasil ditambahkan.'
        ]);
    }

    public function tambahBarangKPISDA()
    {
        $masterDataModel = new MasterDataModel();
        $dokumentasiModel = new DokumentasiModel();

        $kodeNamaId = $this->request->getPost('kode_barang');
        $merk = $this->request->getPost('merk');
        $nup = $this->request->getPost('nup');
        $tanggalPerolehan = $this->request->getPost('tanggal_perolehan');
        $nilaiPerolehan = $this->request->getPost('nilai_perolehan');
        $detail = $this->request->getPost('detail');
        $kondisi = $this->request->getPost('kondisi');

        $kategoriId = 2; // Non-APBN / Internal KPISDA

        if (!$kodeNamaId || !$merk || !$nup) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data tidak lengkap. Pastikan Kode Barang, Merk, dan NUP terisi.'
            ]);
        }

        $db = \Config\Database::connect();
        $cekKode = $db->table('kode_nama')->getWhere(['id' => $kodeNamaId])->getRow();

        if (!$cekKode || $cekKode->kategori_id != $kategoriId) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Kode Barang tidak valid untuk kategori Non-APBN.'
            ]);
        }

        $barangId = $masterDataModel->insert([
            'kode_nama_id' => $kodeNamaId,
            'merk' => $merk,
            'NUP' => $nup,
            'tanggal_perolehan' => $tanggalPerolehan,
            'nilai_perolehan' => $nilaiPerolehan,
            'detail' => $detail,
            'kategori_id' => $kategoriId,
            'kondisi' => $kondisi,
        ]);

        $files = $this->request->getFileMultiple('dokumentasi');

        if ($files && count($files)) {
            foreach ($files as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move('uploads/dokumentasi/', $newName);

                    $dokumentasiModel->save([
                        'barang_id' => $barangId,
                        'file_path' => 'uploads/dokumentasi/' . $newName,
                    ]);
                }
            }
        }

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Barang berhasil ditambahkan.'
        ]);
    }

    public function hapusBarang($id)
    {
        $this->masterDataModel->delete($id);
        return $this->response->setJSON(['status' => 'success', 'message' => 'Barang berhasil dihapus']);
    }

    // API untuk mendapatkan data barang berdasarkan ID
    public function getBarang($id)
    {
        $barang = $this->masterDataModel->getBarangById($id);
        return $this->response->setJSON($barang);
    }

    public function getKodeBarangApbn()
    {
        $db = \Config\Database::connect();
        $query = $db->table('kode_barang')
                    ->select('id, kode_barang, nama_barang')
                    ->where('id_kategori', 1) // 1 adalah kategori APBN
                    ->get();
        
        return $this->response->setJSON($query->getResult());
    }

    public function updateBarang($id)
    {
        $data = [
            'nama_barang' => $this->request->getPost('nama_barang'),
            'kode_barang' => $this->request->getPost('kode_barang'),
            'merk' => $this->request->getPost('merk'),
            'NUP' => $this->request->getPost('NUP'),
            'tanggal_perolehan' => $this->request->getPost('tanggal_perolehan'),
            'nilai_perolehan' => $this->request->getPost('nilai_perolehan'),
            'detail' => $this->request->getPost('detail'),
            'kategori_id' => $this->request->getPost('kategori_id'),
            'kondisi' => $this->request->getPost('kondisi'),
        ];

        $this->masterDataModel->update($id, $data);

        // Upload dokumentasi baru (jika ada)
        $files = $this->request->getFileMultiple('dokumentasi');
        if ($files && count($files)) {
            foreach ($files as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move('uploads/dokumentasi/', $newName);

                    $this->dokumentasiModel->save([
                        'barang_id' => $id,
                        'nama_file' => $newName, // tambahkan ini agar bisa dibaca nanti
                        'file_path' => 'uploads/dokumentasi/' . $newName,
                    ]);
                }
            }
        }

        return $this->response->setJSON(['status' => 'success', 'message' => 'Data berhasil diperbarui']);
    }
    public function edit($id)
    {
        $asset = $this->masterDataModel->find($id);
        $foto_dokumentasi = $this->dokumentasiModel->where('barang_id', $id)->findAll();

        $dokumentasi_lama = [];

        foreach ($foto_dokumentasi as $foto) {
            $path = FCPATH . $foto['file_path'];
            $dokumentasi_lama = [
                [
                    'name' => 'foto1.jpg',
                    'size' => 123456, // ukuran dalam byte
                    'url' => base_url('uploads/foto1.jpg')
                ],
                [
                    'name' => 'foto2.jpg',
                    'size' => 234567,
                    'url' => base_url('uploads/foto2.jpg')
                ]
            ];
            
        }

        return view('barang/edit', compact('asset', 'dokumentasi_lama'));
    }

}
