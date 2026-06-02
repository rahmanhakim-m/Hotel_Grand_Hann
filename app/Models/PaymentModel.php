<?php
namespace App\Models;
use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table = 'payments';
    protected $primaryKey = 'id';
    protected $allowedFields = ['guest_name', 'room_number', 'total_amount', 'payment_method', 'status', 'payment_date'];
}
