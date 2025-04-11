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

            // Instansiasi model
    $barangModel = new MasterDataModel();
    $kategoriModel = new KategoriModel(); 
    $kategoriList = $kategoriModel->findAll();

    // Hitung total aset
    $total_aset = $barangModel->countAll();

    // Reset model sebelum query baru
    $barangModel = new MasterDataModel();
    $jumlah_apbn = $barangModel
        ->join('kategori', 'kategori.id = barang.kategori_id')
        ->where('kategori.nama', 'APBN')
        ->countAllResults();

    $barangModel = new MasterDataModel();
    $jumlah_kpisda = $barangModel
        ->join('kategori', 'kategori.id = barang.kategori_id')
        ->where('kategori.nama', 'Internal KPISDA')
        ->countAllResults();

    // Persentase
    $persen_apbn = $total_aset > 0 ? round(($jumlah_apbn / $total_aset) * 100) : 0;
    $persen_kpisda = $total_aset > 0 ? round(($jumlah_kpisda / $total_aset) * 100) : 0;

    // Kondisi aset APBN
    $barangModel = new MasterDataModel();
    $apbn_baik = $barangModel->hitungKondisiByKategori('APBN', 'Baik');

    $barangModel = new MasterDataModel();
    $apbn_ringan = $barangModel->hitungKondisiByKategori('APBN', 'Rusak Ringan');

    $barangModel = new MasterDataModel();
    $apbn_berat = $barangModel->hitungKondisiByKategori('APBN', 'Rusak Berat');

    // Kondisi aset KPISDA
    $barangModel = new MasterDataModel();
    $kpisda_baik = $barangModel->hitungKondisiByKategori('Internal KPISDA', 'Baik');

    $barangModel = new MasterDataModel();
    $kpisda_ringan = $barangModel->hitungKondisiByKategori('Internal KPISDA', 'Rusak Ringan');

    $barangModel = new MasterDataModel();
    $kpisda_berat = $barangModel->hitungKondisiByKategori('Internal KPISDA', 'Rusak Berat');

    // Kirim ke view
    return view('dashboard/superadmin', [
        'total_aset' => $total_aset,
        'jumlah_apbn' => $jumlah_apbn,
        'jumlah_kpisda' => $jumlah_kpisda,
        'persen_apbn' => $persen_apbn,
        'persen_kpisda' => $persen_kpisda,
        'kategoriList' => $kategoriList,
        'apbn_baik' => $apbn_baik,
        'apbn_ringan' => $apbn_ringan,
        'apbn_berat' => $apbn_berat,
        'kpisda_baik' => $kpisda_baik,
        'kpisda_ringan' => $kpisda_ringan,
        'kpisda_berat' => $kpisda_berat,
    ]);
    }

    public function adminapbn()
    {
        $this->checkLogin();

        $barangModel = new MasterDataModel();

        // Hitung total aset APBN
        $total_apbn = $barangModel
            ->join('kategori', 'kategori.id = barang.kategori_id')
            ->where('kategori.nama', 'APBN')
            ->countAllResults();

        // Hitung kondisi
        $apbn_baik = $barangModel->hitungKondisiByKategori('APBN', 'Baik');
        $apbn_ringan = $barangModel->hitungKondisiByKategori('APBN', 'Rusak Ringan');
        $apbn_berat = $barangModel->hitungKondisiByKategori('APBN', 'Rusak Berat');

        // Variabel tambahan untuk view
        $baik = $apbn_baik;
        $rusak_ringan = $apbn_ringan;
        $rusak_berat = $apbn_berat;

        $persen_baik = round(($apbn_baik / $total_apbn) * 100);
        $persen_ringan = round(($apbn_ringan / $total_apbn) * 100);
        $persen_berat = round(($apbn_berat / $total_apbn) * 100);


        return view('dashboard/adminapbn', [
            'total_apbn' => $total_apbn,
            'apbn_baik' => $apbn_baik,
            'apbn_ringan' => $apbn_ringan,
            'apbn_berat' => $apbn_berat,
            'baik' => $baik,
            'rusak_ringan' => $rusak_ringan,
            'rusak_berat' => $rusak_berat,
            'persen_baik' => $persen_baik,
            'persen_ringan' => $persen_ringan,
            'persen_berat' => $persen_berat
        ]);
    }

}





