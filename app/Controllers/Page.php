<?php

namespace App\Controllers;

class Page extends BaseController
{
    public function view($page = 'utama')
    {
        // Define titles for specific pages
        $titles = [
            'utama' => 'Utama / Dashboard',
            'data_kamar' => 'Data Kamar',
            'tipe_kamar' => 'Tipe Kamar',
            'data_tamu' => 'Data Tamu',
            'fasilitas' => 'Fasilitas Kamar',
            'karyawan' => 'Karyawan',
            'checkin' => 'Check-In',
            'checkout' => 'Check-Out',
            'layanan' => 'Layanan Kamar',
            'pembayaran' => 'Pembayaran',
            'housekeeping' => 'Housekeeping'
        ];

        $data['page_title'] = $titles[$page] ?? ucfirst($page);

        return view('placeholder_page', $data);
    }
}
