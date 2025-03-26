<?php

namespace App\Controllers;

use App\Models\MasterDataModel;
use App\Models\DokumentasiModel;
use CodeIgniter\Controller;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class MasterData extends Controller
{
    protected $masterDataModel;

    public function __construct()
    {
        $this->masterDataModel = new MasterDataModel();
    }

    public function master_data_apbn()
    {
        $data['assets'] = $this->masterDataModel->getAssetsByCategory(1); // 1 = APBN
        $data['kode_barang_list'] = $this->masterDataModel->getKodeNamaList();

        return view('barang/master_data_apbn', $data);
    }

    public function master_data_non_apbn()
    {
        $data['assets'] = $this->masterDataModel->getAssetsByCategory(2); // 2 = NON APBN
        $data['kode_barang_list'] = $this->masterDataModel->getKodeNamaList();

        return view('barang/master_data_non_apbn', $data);
    }

    // Generate QR Code berdasarkan kode_barang dan NUP
    private function generateQRCode($kode_barang, $NUP)
    {
        $qrData = $kode_barang . '-' . $NUP;

        $options = new QROptions([
            'eccLevel' => QRCode::ECC_L,
            'outputType' => QRCode::OUTPUT_IMAGE_PNG,
            'scale' => 10,
        ]);

        $qrCode = (new QRCode($options))->render($qrData);

        // Simpan QR Code ke file
        $qrPath = WRITEPATH . 'uploads/qrcode_' . $kode_barang . '_' . $NUP . '.png';
        file_put_contents($qrPath, $qrCode); // Perbaikan: tidak perlu base64_decode

        return base_url('writable/uploads/qrcode_' . $kode_barang . '_' . $NUP . '.png');
    }

    public function qr_code($kode_barang, $NUP)
    {
        $qrPath = FCPATH . 'uploads/qrcode_' . $kode_barang . '_' . $NUP . '.png';
    file_put_contents($qrPath, $qrCode);
    return base_url('uploads/qrcode_' . $kode_barang . '_' . $NUP . '.png');
    }

    public function index()
    {
        $data['assets'] = $this->masterDataModel->getAllBarang();
        $data['kode_barang_list'] = $this->masterDataModel->getKodeNamaList();

        return view('barang/master_data_apbn', $data);
    }
    public function detail_barang_apbn($id)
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

        return view('barang/detail_barang_apbn', [
            'asset' => $asset,
            'dokumentasi' => $dokumentasi,
            'gambarUtama' => $gambarUtama
        ]);
    }

    public function tambahBarangApbn()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'kode_nama_id' => 'required',
            'NUP' => 'required',
            'merk' => 'required',
            'kondisi' => 'required',
            'detail' => 'required',
            'tanggal_perolehan' => 'required|valid_date',
            'nilai_perolehan' => 'required|numeric',
        ]);
    
        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $validation->getErrors()
            ]);
        }
    
        // Cek apakah kode_nama_id valid
        $kodeNama = $this->masterDataModel->getKodeNamaById($this->request->getPost('kode_nama_id'));
        if (!$kodeNama) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Kode barang tidak ditemukan.'
            ]);
        }
    
        // Data yang akan disimpan ke tabel barang
        $data = [
            'kode_nama_id' => $this->request->getPost('kode_nama_id'),
            'kategori_id' => 1, // APBN
            'NUP' => $this->request->getPost('NUP'),
            'merk' => $this->request->getPost('merk'),
            'kondisi' => $this->request->getPost('kondisi'),
            'detail' => $this->request->getPost('detail'),
            'tanggal_perolehan' => $this->request->getPost('tanggal_perolehan'),
            'nilai_perolehan' => $this->request->getPost('nilai_perolehan'),
            'qr_code' => $this->generateQRCode($kodeNama['kode_barang'], $this->request->getPost('NUP')),
        ];
    
        // Insert ke tabel barang
        $this->masterDataModel->insert($data);
        if (!$this->masterDataModel->insert($data)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menyimpan data barang.', 'errors' => $this->masterDataModel->errors()]);
        }
        $barang_id = $this->masterDataModel->getInsertID();
        
    
        if (!$barang_id) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Gagal menyimpan data barang.',
                'errors' => $this->masterDataModel->errors()
            ]);
        }
    
        // Tambahkan Dokumentasi
        return $this->tambahDokumentasiApbn($barang_id);
    }
    
    public function tambahDokumentasiApbn($barang_id)
    {
        $dokumentasiModel = new DokumentasiModel();
        $files = $this->request->getFiles();
    
        if (!isset($files['dokumentasi']) || empty($files['dokumentasi'])) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Barang berhasil disimpan tanpa dokumentasi.'
            ]);
        }
    
        // Pastikan folder upload tersedia
        $uploadPath = FCPATH . 'uploads/dokumentasi/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }
    
        $errorFiles = [];
        $uploadedFiles = is_array($files['dokumentasi']) ? $files['dokumentasi'] : [$files['dokumentasi']];
    
        foreach ($uploadedFiles as $file) {
            if ($file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName();
                try {
                    // Simpan file ke folder public/uploads/dokumentasi/
                    $file->move($uploadPath, $newName);
    
                    // Simpan path file ke database
                    $dokumentasiModel->save([
                        'barang_id' => $barang_id,
                        'file_path' => 'uploads/dokumentasi/' . $newName, // Path relatif untuk akses di browser
                    ]);
                } catch (\Exception $e) {
                    $errorFiles[] = $file->getClientName();
                }
            }
        }
    
        if (!empty($errorFiles)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Beberapa file gagal diunggah: ' . implode(', ', $errorFiles)
            ]);
        }
    
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Barang dan dokumentasi berhasil disimpan.'
        ]);
    }
    
    public function tambahBarangNonApbn()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'kode_nama_id' => 'required',
            'NUP' => 'required',
            'merk' => 'required',
            'kondisi' => 'required',
            'detail' => 'required',
            'tanggal_perolehan' => 'required|valid_date',
            'nilai_perolehan' => 'required|numeric',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON(['status' => 'error', 'message' => $validation->getErrors()]);
        }

        $kodeNama = $this->masterDataModel->getKodeNamaById($this->request->getPost('kode_nama_id'));

        if (!$kodeNama) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Kode barang tidak ditemukan.']);
        }

        $data = [
            'kode_nama_id' => $this->request->getPost('kode_nama_id'),
            'kategori_id' => 2, // Internal KPISDA
            'NUP' => $this->request->getPost('NUP'),
            'merk' => $this->request->getPost('merk'),
            'kondisi' => $this->request->getPost('kondisi'),
            'detail' => $this->request->getPost('detail'),
            'tanggal_perolehan' => $this->request->getPost('tanggal_perolehan'),
            'nilai_perolehan' => $this->request->getPost('nilai_perolehan'),
            'qr_code' => $this->generateQRCode($kodeNama['kode_barang'], $this->request->getPost('NUP')),
        ];

        $barang_id = $this->masterDataModel->insert($data, true);
        if (!$barang_id) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menyimpan data barang.']);
        }

        return $this->tambahDokumentasiNonApbn($barang_id);
    }

    public function tambahDokumentasiNonApbn($barang_id)
    {
        $dokumentasiModel = new DokumentasiModel();
        $files = $this->request->getFiles();

        if (!isset($files['dokumentasi']) || empty($files['dokumentasi'])) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Barang berhasil disimpan tanpa dokumentasi.']);
        }

        foreach ($files['dokumentasi'] as $file) {
            if ($file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move(WRITEPATH . 'uploads/dokumentasi/', $newName);

                $dokumentasiModel->save([
                    'barang_id' => $barang_id,
                    'file_path' => 'uploads/dokumentasi/' . $newName,
                ]);
            }
        }

        return $this->response->setJSON(['status' => 'success', 'message' => 'Barang dan dokumentasi berhasil disimpan.']);
    }


    public function hapusBarangApbn($id)
    {
        $this->masterDataModel->delete($id);
        return $this->response->setJSON(['status' => 'success', 'message' => 'Barang berhasil dihapus']);
    }

    public function tambahBarang()
    {
        $barangModel = new MasterDataModel();

        // Ambil data dari request
        $data = [
            'kode_barang'      => $this->request->getPost('kode_barang'),
            'nama_barang'      => $this->request->getPost('nama_barang'),
            'nup'              => $this->request->getPost('nup'),
            'merk'             => $this->request->getPost('merk'),
            'kategori'         => $this->request->getPost('kategori'),
            'nilai_perolehan'  => $this->request->getPost('nilai_perolehan'),
            'tanggal_perolehan'=> $this->request->getPost('tanggal_perolehan'),
            'kondisi'          => $this->request->getPost('kondisi'),
            'detail'           => $this->request->getPost('detail'),
        ];

        // Handle upload file dokumentasi
        $files = $this->request->getFiles();
        if ($files && isset($files['dokumentasi'])) {
            $uploadedFiles = [];
            foreach ($files['dokumentasi'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move('uploads/dokumentasi/', $newName);
                    $uploadedFiles[] = $newName;
                }
            }
            // Simpan nama file dalam bentuk JSON jika lebih dari satu
            $data['dokumentasi'] = json_encode($uploadedFiles);
        }

        // Insert ke database
        $barangModel->insert($data);

        return redirect()->to('/masterdata')->with('success', 'Barang berhasil ditambahkan!');
    }


// API untuk mendapatkan data barang berdasarkan ID
public function getBarang($id)
{
    $barang = $this->masterDataModel->getBarangById($id);
    return $this->response->setJSON($barang);
}

// API untuk update data barang
public function updateBarang()
{
    $id = $this->request->getPost('id');
    $data = [
        'merk' => $this->request->getPost('merk'),
        'kondisi' => $this->request->getPost('kondisi'),
        'detail' => $this->request->getPost('detail')
    ];

    $this->masterDataModel->updateBarang($id, $data);
    return $this->response->setJSON(['status' => 'success', 'message' => 'Data berhasil diperbarui']);
}

}
