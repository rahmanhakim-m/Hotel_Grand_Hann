<?php

namespace App\Controllers;
use App\Models\BookingModel;

class Home extends BaseController
{
    public function index()
    {
        $model = new BookingModel();
        $data['bookings'] = $model->findAll();
        return view('welcome_message', $data);
    }

    public function create()
    {
        $model = new BookingModel();
        $model->save([
            'room_name'   => $this->request->getPost('room_name'),
            'type'        => $this->request->getPost('type'),
            'status'      => $this->request->getPost('status'),
            'report_date' => $this->request->getPost('report_date'),
            'price'       => $this->request->getPost('price')
        ]);
        return redirect()->to('/');
    }

    public function update($id)
    {
        $model = new BookingModel();
        $model->update($id, [
            'room_name'   => $this->request->getPost('room_name'),
            'type'        => $this->request->getPost('type'),
            'status'      => $this->request->getPost('status'),
            'report_date' => $this->request->getPost('report_date'),
            'price'       => $this->request->getPost('price')
        ]);
        return redirect()->to('/');
    }

    public function delete($id)
    {
        $model = new BookingModel();
        $model->delete($id);
        return redirect()->to('/');
    }

    public function checkin()
    {
        $model = new BookingModel();
        $data['bookings'] = $model->where('status', 'Booking')->findAll();
        $data['page_title'] = 'Proses Check-In';
        return view('checkin', $data);
    }

    public function process_checkin($id)
    {
        $model = new BookingModel();
        $model->update($id, ['status' => 'Check-in']);
        return redirect()->to('/home/checkin');
    }

    public function checkout()
    {
        $model = new BookingModel();
        $data['bookings'] = $model->where('status', 'Check-in')->findAll();
        $data['page_title'] = 'Proses Check-Out';
        return view('checkout', $data);
    }

    public function process_checkout($id)
    {
        $model = new BookingModel();
        $model->update($id, ['status' => 'Check-out']);
        return redirect()->to('/home/checkout');
    }
}
