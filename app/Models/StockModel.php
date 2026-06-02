<?php
namespace App\Models;
use CodeIgniter\Model;

class StockModel extends Model
{
    protected $table = 'stock_items';
    protected $primaryKey = 'id';
    protected $allowedFields = ['item_name', 'category', 'quantity', 'unit', 'min_stock'];
}
