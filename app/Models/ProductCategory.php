<?php 
namespace App\Models;
use CodeIgniter\Model;


class ProductCategory extends Model{
           protected $table = 'product_category';
           protected $allowedFields=['categoryName','is_deleted','updated_at','created_at'];

            public function fetchCategories(){
                    $ProductCategoryData=$this->select('id,categoryName')
                                        ->where('is_deleted',0)
                                        ->get()
                                        ->getResultArray();


                return $ProductCategoryData;

            }
}

