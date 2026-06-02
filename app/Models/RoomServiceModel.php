<?php
namespace App\Models;
use CodeIgniter\Model;

class RoomServiceModel extends Model
{
    protected $table = 'room_services';
    protected $primaryKey = 'id';
    protected $allowedFields = ['room_number', 'service_name', 'quantity', 'price', 'status', 'order_date'];
}
