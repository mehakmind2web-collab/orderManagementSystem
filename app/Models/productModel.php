<?php
namespace App\Models;
use CodeIgniter\Model;

class productModel extends Model{
   protected $allowedFeilds=[
        'id','productName','sku','category_id','image','price','account_id','stock','status','is_deleted','deleted_at','updated_at','created_at'];

    
        // $tableName='product';

}
