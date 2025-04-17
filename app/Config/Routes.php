<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// 🔹 Rute Autentikasi (Login & Logout)
$routes->get('/', 'Auth::login');
$routes->get('/login', 'Auth::login');
$routes->post('/auth/processLogin', 'Auth::processLogin'); 
$routes->get('/logout', 'Auth::logout');

// 🔹 Rute Dashboard sesuai Role
$routes->get('/dashboard/superadmin', 'Dashboard::superadmin');
$routes->get('/dashboard/adminapbn', 'Dashboard::adminapbn');

// 🔹 Master Data User
$routes->get('/master-user', 'AdminController::masterUser');
$routes->get('/master-user-view', 'AdminController::masterUser');

$routes->get('api/admins', 'AdminController::getAdmins'); // Ambil data admin
$routes->post('admin/add', 'AdminController::addAdmin'); // Tambah admin
$routes->post('admin/delete/(:num)', 'AdminController::deleteAdmin/$1'); // Hapus admin
$routes->post('admin/save', 'AdminController::save'); // Simpan user

// Master Data Barang
$routes->get('barang/master_data_apbn', 'MasterData::master_data_apbn');
$routes->get('barang/master_data_non_apbn', 'MasterData::master_data_non_apbn');

$routes->post('masterdata/tambahBarangApbn', 'MasterData::tambahBarangApbn');
$routes->post('masterdata/tambahBarangKPISDA', 'MasterData::tambahBarangKPISDA');
$routes->post('/hapus_barang/(:num)', 'MasterData::hapusBarang/$1');

$routes->get('masterdata/(:segment)', 'MasterData::qr_code/$1');
$routes->get('barang/detail_barang/(:num)', 'MasterData::detail_barang/$1');

$routes->get('masterdata/getBarang/(:num)', 'MasterData::getBarang/$1');
$routes->post('masterdata/updateBarang', 'MasterData::updateBarang');
$routes->post('barang/update/(:num)', 'MasterData::updateBarang/$1');

$routes->get('api/kode-barang/apbn', 'MasterData::getKodeBarangApbn');



// 🔹 Master Data Kode Barang
$routes->get('master-kode', 'KodeBarangController::halamanMasterKode');

$routes->get('api/kode-barang', 'KodeBarangController::index'); // API get data
$routes->post('api/kode-barang/add', 'KodeBarangController::create'); // API tambah data
$routes->post('api/kode-barang/delete/(:num)', 'KodeBarangController::delete/$1');
$routes->post('barang/hapus_dokumentasi', 'MasterData::hapusDokumentasi');

$routes->delete('api/kode-barang/(:num)', 'KodeBarangController::delete/$1'); // API hapus data
$routes->put('api/kode-barang/update/(:num)', 'KodeBarangController::update/$1'); // edit data

// Test Log
$routes->get('masterdata/testlog', 'MasterData::testLog');

// QR code
$routes->get('MasterData/generateQRCode/(:segment)/(:segment)', 'MasterData::generateQRCode/$1/$2');





