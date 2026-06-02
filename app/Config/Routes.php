<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Auth routes
$routes->get('auth/login', 'Auth::login');
$routes->get('auth/register', 'Auth::register');
$routes->post('auth/process_login', 'Auth::process_login');
$routes->post('auth/process_register', 'Auth::process_register');
$routes->get('auth/logout', 'Auth::logout');

// Dashboard & Booking
$routes->get('/', 'Home::index');
$routes->get('home/reservasi', 'Home::index');
$routes->post('home/create', 'Home::create');
$routes->post('home/update/(:num)', 'Home::update/$1');
$routes->get('home/delete/(:num)', 'Home::delete/$1');

// Check-in & Check-out
$routes->get('home/checkin', 'Home::checkin');
$routes->get('home/process_checkin/(:num)', 'Home::process_checkin/$1');
$routes->get('home/checkout', 'Home::checkout');
$routes->get('home/process_checkout/(:num)', 'Home::process_checkout/$1');

// Data Master - Tipe Kamar
$routes->get('master/tipe_kamar', 'DataMaster::tipe_kamar');
$routes->post('master/tipe_kamar_create', 'DataMaster::tipe_kamar_create');
$routes->post('master/tipe_kamar_update/(:num)', 'DataMaster::tipe_kamar_update/$1');
$routes->get('master/tipe_kamar_delete/(:num)', 'DataMaster::tipe_kamar_delete/$1');

// Data Master - Data Kamar
$routes->get('master/data_kamar', 'DataMaster::data_kamar');
$routes->post('master/data_kamar_create', 'DataMaster::data_kamar_create');
$routes->post('master/data_kamar_update/(:num)', 'DataMaster::data_kamar_update/$1');
$routes->get('master/data_kamar_delete/(:num)', 'DataMaster::data_kamar_delete/$1');

// Data Master - Data Tamu
$routes->get('master/data_tamu', 'DataMaster::data_tamu');
$routes->post('master/data_tamu_create', 'DataMaster::data_tamu_create');
$routes->post('master/data_tamu_update/(:num)', 'DataMaster::data_tamu_update/$1');
$routes->get('master/data_tamu_delete/(:num)', 'DataMaster::data_tamu_delete/$1');

// Data Master - Fasilitas
$routes->get('master/fasilitas', 'DataMaster::fasilitas');
$routes->post('master/fasilitas_create', 'DataMaster::fasilitas_create');
$routes->post('master/fasilitas_update/(:num)', 'DataMaster::fasilitas_update/$1');
$routes->get('master/fasilitas_delete/(:num)', 'DataMaster::fasilitas_delete/$1');

// Data Master - Karyawan
$routes->get('master/karyawan', 'DataMaster::karyawan');
$routes->post('master/karyawan_create', 'DataMaster::karyawan_create');
$routes->post('master/karyawan_update/(:num)', 'DataMaster::karyawan_update/$1');
$routes->get('master/karyawan_delete/(:num)', 'DataMaster::karyawan_delete/$1');

// Transaksi - Layanan Kamar
$routes->get('transaksi/layanan', 'Transaksi::layanan');
$routes->post('transaksi/layanan_create', 'Transaksi::layanan_create');
$routes->post('transaksi/layanan_update/(:num)', 'Transaksi::layanan_update/$1');
$routes->get('transaksi/layanan_delete/(:num)', 'Transaksi::layanan_delete/$1');

// Transaksi - Pembayaran
$routes->get('transaksi/pembayaran', 'Transaksi::pembayaran');
$routes->post('transaksi/pembayaran_create', 'Transaksi::pembayaran_create');
$routes->post('transaksi/pembayaran_update/(:num)', 'Transaksi::pembayaran_update/$1');
$routes->get('transaksi/pembayaran_delete/(:num)', 'Transaksi::pembayaran_delete/$1');

// Transaksi - Housekeeping
$routes->get('transaksi/housekeeping', 'Transaksi::housekeeping');
$routes->post('transaksi/housekeeping_create', 'Transaksi::housekeeping_create');
$routes->post('transaksi/housekeeping_update/(:num)', 'Transaksi::housekeeping_update/$1');
$routes->get('transaksi/housekeeping_delete/(:num)', 'Transaksi::housekeeping_delete/$1');

// Report / Laporan
$routes->get('report/kamar', 'Report::kamar');
$routes->get('report/keuangan', 'Report::keuangan');
$routes->get('report/tagihan', 'Report::tagihan');
$routes->get('report/kebersihan', 'Report::kebersihan');
$routes->get('report/stok', 'Report::stok');
$routes->get('report/tamu', 'Report::tamu');
$routes->get('report/batal', 'Report::batal');

// Generic pages
$routes->get('page/(:any)', 'Page::view/$1');
