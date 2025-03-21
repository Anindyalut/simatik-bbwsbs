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

    // Menampilkan data barang kategori APBN
    public function master_data_apbn()
    {
        $data['assets'] = $this->masterDataModel->getAssetsByCategory(1); // 1 = APBN
        $data['kode_barang_list'] = $this->masterDataModel->getKodeNamaList(); // Tambahkan ini!

        return view('barang/master_data_apbn', $data);
    }

    // Menampilkan data barang kategori NON APBN
    public function master_data_non_apbn()
    {
        $data['assets'] = $this->masterDataModel->getAssetsByCategory(2); // 2 = NON APBN
        $data['kode_barang_list'] = $this->masterDataModel->getKodeNamaList(); // Tambahkan ini!

        return view('barang/master_data_non_apbn', $data);
    }

    // Generate QR Code berdasarkan kode_barang dan NUP
    private function generateQRCode(&$barangList)
    {
        foreach ($barangList as &$asset) {
            $qrData = $asset['kode_barang'] . '-' . $asset['NUP'];

            // Konfigurasi QR Code
            $options = new QROptions([
                'eccLevel' => QRCode::ECC_L,
                'outputType' => QRCode::OUTPUT_IMAGE_PNG,
                'scale' => 10,
            ]);

            // Generate QR Code
            $qrCode = (new QRCode($options))->render($qrData);

            // Simpan QR Code ke file
            $qrPath = WRITEPATH . 'uploads/qrcode_' . $asset['kode_barang'] . '_' . $asset['NUP'] . '.png';
            file_put_contents($qrPath, base64_decode(explode(',', $qrCode)[1]));

            // Tambahkan path QR Code ke setiap aset
            $asset['qr_code'] = base_url('writable/uploads/qrcode_' . $asset['kode_barang'] . '_' . $asset['NUP'] . '.png');
        }
    }
    public function qr_code($kode_barang)
    {
        $path = WRITEPATH . 'uploads/qrcodes/' . $kode_barang . '.png';
        if (!file_exists($path)) {
            return $this->response->setStatusCode(404)->setBody('QR Code Not Found');
        }
        return $this->response->setHeader('Content-Type', 'image/png')->setBody(file_get_contents($path));
    }

    public function apbn()
    {
        $barangModel = new MasterDataModel();
        $barangAPBN = $barangModel->getBarangByKategori('APBN');

        $this->generateQRCode($barangAPBN);

        return view('barang/barang_apbn', ['barang' => $barangAPBN]);
    }

    public function nonApbn()
    {
        $barangModel = new MasterDataModel();
        $barangNonAPBN = $barangModel->getBarangByKategori('NON APBN');

        $this->generateQRCode($barangNonAPBN);

        return view('barang/barang_non_apbn', ['barang' => $barangNonAPBN]);
    }


    // Menampilkan daftar barang dengan kode_barang dari kode_nama
    public function index()
    {
        $data['assets'] = $this->masterDataModel->getAllBarang();
        $data['kode_barang_list'] = $this->masterDataModel->getKodeNamaList();
        
        return view('barang/master_data_apbn', $data);
    }

    // Menambahkan barang ke database
    public function tambahBarang()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'kode_nama_id' => 'required',
            'Kategori_id' => 'required',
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

        $data = [
            'kode_nama_id' => $this->request->getPost('kode_nama_id'),
            'kategori_id' => $this->request->getPost('kategori_id'),
            'NUP' => $this->request->getPost('NUP'),
            'merk' => $this->request->getPost('merk'),
            'kondisi' => $this->request->getPost('kondisi'),
            'detail' => $this->request->getPost('detail'),
            'tanggal_perolehan' => $this->request->getPost('tanggal_perolehan'),
            'nilai_perolehan' => $this->request->getPost('nilai_perolehan'),
        ];

        // **Tambahkan QR Code berdasarkan kode_nama_id dan NUP**
        $data['qr_code'] = $data['kode_nama_id'] . '-' . $data['NUP'];

        $barang_id = $this->masterDataModel->insert($data, true);
        if (!$barang_id) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menyimpan data barang.']);
        }

        return $this->tambahDokumentasi($barang_id);
    }

    public function tambahDokumentasi($barang_id = null)
    {
        if ($barang_id === null) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Barang ID tidak ditemukan.']);
        }

        $dokumentasiModel = new DokumentasiModel();
        $files = $this->request->getFiles();

        if (!isset($files['dokumentasi']) || empty($files['dokumentasi'])) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Barang berhasil disimpan tanpa dokumentasi.']);
        }

        foreach ($files['dokumentasi'] as $file) {
            if ($file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move('uploads/dokumentasi/', $newName);

                $dokumentasiModel->save([
                    'barang_id' => $barang_id,
                    'file_path' => 'uploads/dokumentasi/' . $newName,
                ]);
            }
        }

        return $this->response->setJSON(['status' => 'success', 'message' => 'Barang dan dokumentasi berhasil disimpan.']);
    }

}
