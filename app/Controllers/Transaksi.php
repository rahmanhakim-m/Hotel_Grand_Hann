<?php

namespace App\Controllers;

use App\Models\RoomServiceModel;
use App\Models\PaymentModel;
use App\Models\HousekeepingModel;

class Transaksi extends BaseController
{
    // ==================== LAYANAN KAMAR ====================
    public function layanan()
    {
        $model = new RoomServiceModel();
        $data['items'] = $model->orderBy('order_date', 'DESC')->findAll();
        $data['page_title'] = 'Layanan Kamar';
        return view('transaksi/layanan', $data);
    }

    public function layanan_create()
    {
        $model = new RoomServiceModel();
        $model->save([
            'room_number'  => $this->request->getPost('room_number'),
            'service_name' => $this->request->getPost('service_name'),
            'quantity'     => $this->request->getPost('quantity'),
            'price'        => $this->request->getPost('price'),
            'status'       => $this->request->getPost('status'),
        ]);
        return redirect()->to('/transaksi/layanan');
    }

    public function layanan_update($id)
    {
        $model = new RoomServiceModel();
        $model->update($id, [
            'room_number'  => $this->request->getPost('room_number'),
            'service_name' => $this->request->getPost('service_name'),
            'quantity'     => $this->request->getPost('quantity'),
            'price'        => $this->request->getPost('price'),
            'status'       => $this->request->getPost('status'),
        ]);
        return redirect()->to('/transaksi/layanan');
    }

    public function layanan_delete($id)
    {
        $model = new RoomServiceModel();
        $model->delete($id);
        return redirect()->to('/transaksi/layanan');
    }

    // ==================== PEMBAYARAN ====================
    public function pembayaran()
    {
        $model = new PaymentModel();
        $data['items'] = $model->orderBy('payment_date', 'DESC')->findAll();
        $data['page_title'] = 'Pembayaran';
        return view('transaksi/pembayaran', $data);
    }

    public function pembayaran_create()
    {
        $model = new PaymentModel();
        $model->save([
            'guest_name'     => $this->request->getPost('guest_name'),
            'room_number'    => $this->request->getPost('room_number'),
            'total_amount'   => $this->request->getPost('total_amount'),
            'payment_method' => $this->request->getPost('payment_method'),
            'status'         => $this->request->getPost('status'),
        ]);
        return redirect()->to('/transaksi/pembayaran');
    }

    public function pembayaran_update($id)
    {
        $model = new PaymentModel();
        $model->update($id, [
            'guest_name'     => $this->request->getPost('guest_name'),
            'room_number'    => $this->request->getPost('room_number'),
            'total_amount'   => $this->request->getPost('total_amount'),
            'payment_method' => $this->request->getPost('payment_method'),
            'status'         => $this->request->getPost('status'),
        ]);
        return redirect()->to('/transaksi/pembayaran');
    }

    public function pembayaran_delete($id)
    {
        $model = new PaymentModel();
        $model->delete($id);
        return redirect()->to('/transaksi/pembayaran');
    }

    // ==================== HOUSEKEEPING ====================
    public function housekeeping()
    {
        $model = new HousekeepingModel();
        $data['items'] = $model->orderBy('created_at', 'DESC')->findAll();
        $data['page_title'] = 'Housekeeping';
        return view('transaksi/housekeeping', $data);
    }

    public function housekeeping_create()
    {
        $model = new HousekeepingModel();
        $model->save([
            'room_number' => $this->request->getPost('room_number'),
            'floor'       => $this->request->getPost('floor'),
            'task'        => $this->request->getPost('task'),
            'assigned_to' => $this->request->getPost('assigned_to'),
            'status'      => $this->request->getPost('status'),
        ]);
        return redirect()->to('/transaksi/housekeeping');
    }

    public function housekeeping_update($id)
    {
        $model = new HousekeepingModel();
        $model->update($id, [
            'room_number' => $this->request->getPost('room_number'),
            'floor'       => $this->request->getPost('floor'),
            'task'        => $this->request->getPost('task'),
            'assigned_to' => $this->request->getPost('assigned_to'),
            'status'      => $this->request->getPost('status'),
        ]);
        return redirect()->to('/transaksi/housekeeping');
    }

    public function housekeeping_delete($id)
    {
        $model = new HousekeepingModel();
        $model->delete($id);
        return redirect()->to('/transaksi/housekeeping');
    }
}
