<?php
namespace App\Models;
use CodeIgniter\Model;

class HousekeepingModel extends Model
{
    protected $table = 'housekeeping';
    protected $primaryKey = 'id';
    protected $allowedFields = ['room_number', 'floor', 'task', 'assigned_to', 'status'];
}
