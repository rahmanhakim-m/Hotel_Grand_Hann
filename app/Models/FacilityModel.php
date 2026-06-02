<?php
namespace App\Models;
use CodeIgniter\Model;

class FacilityModel extends Model
{
    protected $table = 'facilities';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'description', 'icon'];
}
