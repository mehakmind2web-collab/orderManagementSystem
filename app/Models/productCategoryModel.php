<?php 
namespace App\Models;
use CodeIgniter\Model;


class productCategoryModel extends Model{
       public function fetchCategories(){
        $ProductCategoryData=$this->db->table('product_category')
                    ->select('*')
                    ->where('is_deleted',0)
                    ->get()
                    ->getResultArray();


                    return $ProductCategoryData;

       }
}