<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\RoomModel;
use App\Models\GuestModel;
use App\Models\StockModel;

class Report extends BaseController
{
    public function kamar()
    {
        $model = new RoomModel();
        $data['items'] = $model->findAll();
        $data['page_title'] = 'Laporan Kamar';
        return view('report/kamar', $data);
    }

    public function keuangan()
    {
        $model = new BookingModel();
        $data['items'] = $model->findAll();
        $data['page_title'] = 'Laporan Keuangan';
        return view('report/keuangan', $data);
    }

    public function tagihan()
    {
        $model = new BookingModel();
        $data['items'] = $model->where('status', 'Check-in')->findAll();
        $data['page_title'] = 'Laporan Tagihan Tamu';
        return view('report/tagihan', $data);
    }

    public function kebersihan()
    {
        $model = new RoomModel();
        $data['items'] = $model->where('status', 'Kotor')->findAll();
        $data['page_title'] = 'Laporan Kebersihan Kamar';
        return view('report/kebersihan', $data);
    }

    public function stok()
    {
        $model = new StockModel();
        $data['items'] = $model->findAll();
        $data['page_title'] = 'Laporan Stok Barang';
        return view('report/placeholder', $data);
    }

    public function tamu()
    {
        $model = new GuestModel();
        $data['items'] = $model->findAll();
        $data['page_title'] = 'Laporan Data Tamu';
        return view('report/tamu', $data);
    }

    public function batal()
    {
        $model = new BookingModel();
        $data['items'] = $model->where('status', 'Check-out')->findAll();
        $data['page_title'] = 'Laporan Pesanan Selesai/Batal';
        return view('report/batal', $data);
    }
}
