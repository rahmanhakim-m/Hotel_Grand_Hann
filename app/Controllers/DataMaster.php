<?php

namespace App\Controllers;

use App\Models\RoomModel;
use App\Models\RoomTypeModel;
use App\Models\GuestModel;
use App\Models\FacilityModel;
use App\Models\EmployeeModel;

class DataMaster extends BaseController
{
    // ==================== TIPE KAMAR ====================
    public function tipe_kamar()
    {
        $model = new RoomTypeModel();
        $data['items'] = $model->findAll();
        $data['page_title'] = 'Tipe Kamar';
        return view('master/tipe_kamar', $data);
    }

    public function tipe_kamar_create()
    {
        $model = new RoomTypeModel();
        $model->save([
            'name'            => $this->request->getPost('name'),
            'description'     => $this->request->getPost('description'),
            'price_per_night' => $this->request->getPost('price_per_night'),
            'capacity'        => $this->request->getPost('capacity'),
        ]);
        return redirect()->to('/master/tipe_kamar');
    }

    public function tipe_kamar_update($id)
    {
        $model = new RoomTypeModel();
        $model->update($id, [
            'name'            => $this->request->getPost('name'),
            'description'     => $this->request->getPost('description'),
            'price_per_night' => $this->request->getPost('price_per_night'),
            'capacity'        => $this->request->getPost('capacity'),
        ]);
        return redirect()->to('/master/tipe_kamar');
    }

    public function tipe_kamar_delete($id)
    {
        $model = new RoomTypeModel();
        $model->delete($id);
        return redirect()->to('/master/tipe_kamar');
    }

    // ==================== DATA KAMAR ====================
    public function data_kamar()
    {
        $roomModel = new RoomModel();
        $typeModel = new RoomTypeModel();
        $data['items'] = $roomModel->findAll();
        $data['room_types'] = $typeModel->findAll();
        $data['page_title'] = 'Data Kamar';
        return view('master/data_kamar', $data);
    }

    public function data_kamar_create()
    {
        $model = new RoomModel();
        $model->save([
            'room_number'  => $this->request->getPost('room_number'),
            'room_type_id' => $this->request->getPost('room_type_id'),
            'floor'        => $this->request->getPost('floor'),
            'status'       => $this->request->getPost('status'),
        ]);
        return redirect()->to('/master/data_kamar');
    }

    public function data_kamar_update($id)
    {
        $model = new RoomModel();
        $model->update($id, [
            'room_number'  => $this->request->getPost('room_number'),
            'room_type_id' => $this->request->getPost('room_type_id'),
            'floor'        => $this->request->getPost('floor'),
            'status'       => $this->request->getPost('status'),
        ]);
        return redirect()->to('/master/data_kamar');
    }

    public function data_kamar_delete($id)
    {
        $model = new RoomModel();
        $model->delete($id);
        return redirect()->to('/master/data_kamar');
    }

    // ==================== DATA TAMU ====================
    public function data_tamu()
    {
        $model = new GuestModel();
        $data['items'] = $model->findAll();
        $data['page_title'] = 'Data Tamu';
        return view('master/data_tamu', $data);
    }

    public function data_tamu_create()
    {
        $model = new GuestModel();
        $model->save([
            'name'            => $this->request->getPost('name'),
            'identity_number' => $this->request->getPost('identity_number'),
            'phone'           => $this->request->getPost('phone'),
            'email'           => $this->request->getPost('email'),
            'address'         => $this->request->getPost('address'),
        ]);
        return redirect()->to('/master/data_tamu');
    }

    public function data_tamu_update($id)
    {
        $model = new GuestModel();
        $model->update($id, [
            'name'            => $this->request->getPost('name'),
            'identity_number' => $this->request->getPost('identity_number'),
            'phone'           => $this->request->getPost('phone'),
            'email'           => $this->request->getPost('email'),
            'address'         => $this->request->getPost('address'),
        ]);
        return redirect()->to('/master/data_tamu');
    }

    public function data_tamu_delete($id)
    {
        $model = new GuestModel();
        $model->delete($id);
        return redirect()->to('/master/data_tamu');
    }

    // ==================== FASILITAS ====================
    public function fasilitas()
    {
        $model = new FacilityModel();
        $data['items'] = $model->findAll();
        $data['page_title'] = 'Fasilitas Kamar';
        return view('master/fasilitas', $data);
    }

    public function fasilitas_create()
    {
        $model = new FacilityModel();
        $model->save([
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'icon'        => $this->request->getPost('icon'),
        ]);
        return redirect()->to('/master/fasilitas');
    }

    public function fasilitas_update($id)
    {
        $model = new FacilityModel();
        $model->update($id, [
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'icon'        => $this->request->getPost('icon'),
        ]);
        return redirect()->to('/master/fasilitas');
    }

    public function fasilitas_delete($id)
    {
        $model = new FacilityModel();
        $model->delete($id);
        return redirect()->to('/master/fasilitas');
    }

    // ==================== KARYAWAN ====================
    public function karyawan()
    {
        $model = new EmployeeModel();
        $data['items'] = $model->findAll();
        $data['page_title'] = 'Karyawan';
        return view('master/karyawan', $data);
    }

    public function karyawan_create()
    {
        $model = new EmployeeModel();
        $model->save([
            'name'     => $this->request->getPost('name'),
            'position' => $this->request->getPost('position'),
            'phone'    => $this->request->getPost('phone'),
            'email'    => $this->request->getPost('email'),
            'shift'    => $this->request->getPost('shift'),
            'status'   => $this->request->getPost('status'),
        ]);
        return redirect()->to('/master/karyawan');
    }

    public function karyawan_update($id)
    {
        $model = new EmployeeModel();
        $model->update($id, [
            'name'     => $this->request->getPost('name'),
            'position' => $this->request->getPost('position'),
            'phone'    => $this->request->getPost('phone'),
            'email'    => $this->request->getPost('email'),
            'shift'    => $this->request->getPost('shift'),
            'status'   => $this->request->getPost('status'),
        ]);
        return redirect()->to('/master/karyawan');
    }

    public function karyawan_delete($id)
    {
        $model = new EmployeeModel();
        $model->delete($id);
        return redirect()->to('/master/karyawan');
    }
}
