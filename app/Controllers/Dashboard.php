<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\KodeBarangModel;
use App\Models\KategoriModel;
use App\Models\MasterDataModel;

class Dashboard extends Controller
{
    public function __construct()
    {
        helper(['url', 'form']); // Tambahkan form helper untuk CSRF
    }

    private function checkLogin()
    {
        $session = session();
        if (!$session->has('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.')->send();
            exit(); // Hentikan eksekusi setelah redirect
        }
    }

    public function superadmin()
    {
        $this->checkLogin();

        // Load model
        $barangModel = new MasterDataModel();
        $kategoriModel = new KategoriModel(); 
        $kategoriList = $kategoriModel->findAll(); // Ambil semua kategori

        // Hitung total aset
        $total_aset = $barangModel->countAll();

        // Hitung jumlah aset berdasarkan kategori
        $jumlah_apbn = $barangModel
            ->join('kategori', 'kategori.id = barang.kategori_id')
            ->where('kategori.nama', 'APBN')
            ->countAllResults();

        $jumlah_kpisda = $barangModel
            ->join('kategori', 'kategori.id = barang.kategori_id')
            ->where('kategori.nama', 'Internal KPISDA')
            ->countAllResults();

        // Hitung persentase
        $persen_apbn = $total_aset > 0 ? round(($jumlah_apbn / $total_aset) * 100) : 0;
        $persen_kpisda = $total_aset > 0 ? round(($jumlah_kpisda / $total_aset) * 100) : 0;

        // Kirim semua ke view, termasuk kategoriList
        return view('dashboard/superadmin', [
            'total_aset' => $total_aset,
            'jumlah_apbn' => $jumlah_apbn,
            'jumlah_kpisda' => $jumlah_kpisda,
            'persen_apbn' => $persen_apbn,
            'persen_kpisda' => $persen_kpisda,
            'kategoriList' => $kategoriList // untuk master kode    
        ]);
    }


    public function adminapbn()
    {
        $this->checkLogin();
        return view('dashboard/adminapbn');
    }

}
