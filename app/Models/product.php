<?php
namespace App\Models;
use CodeIgniter\Model;

class product extends Model{
            protected $table = 'products';
            protected $allowedFields=['productName','sku', 'category_id','image','price', 'account_id','stock' ,'status','deleted_at','is_deleted','updated_at','created_at'];



    
        // $tableName='product';
        public function insertProductDetails($productDetails,$userId){


        // print($id);exit;
                $insertProductDetails=$this->insert([
                        'productName'=>$productDetails['productName'],
                        'sku'=>$productDetails['sku'],
                        'category_id'=>$productDetails['category_id'],
                        'image'=>$productDetails['image'],
                        'price'=>$productDetails['price'],
                         'account_id'=>$userId,
                        'stock'=>$productDetails['stock'] ,
                        'status'=>$productDetails['status'],
                     

                ]);
        }
        public function allProducts($userId){
                $allProducts=$this
                ->select('products.id,productName,sku,image,price,stock,status,categoryName')
                ->join('product_category','product_category.id=products.category_id')
                ->where('products.is_deleted',0)
                ->where('product_category.is_deleted',0)
                ->where('account_id',$userId)
                ->get()
                ->getResultArray();

                return $allProducts;

        }
        public function productExists($productDetails,$userId):bool{

                $productExists = $this
                ->where('account_id',$userId)
                ->where('is_deleted',0)
                ->where('productName',$productDetails['productName'])
                ->countAllResults();

                if($productExists>=1){
                        return true;
                }
                return false;

        }
        // here passing account_is
        public function productsNameAndPrice($userId){

                $productsNameAndPrice=$this
                        // ->select('id,productName')
                        ->select('id,productName,price')
                        ->where('account_id',$userId)
                        ->where('is_deleted',0)
                        ->get()
                        ->getResultArray();
                        
                        return $productsNameAndPrice;
        }
        // here passing product id 
        public function getProductPrice($p_id,$id){
                $getProductPrice=$this
                        // ->select('id,productName')
                        ->select('price')
                        ->where('account_id',$id)
                        ->where('id',$p_id)


                        ->where('is_deleted',0)
                        ->get()
                        ->getRowArray();
                        
                        return $getProductPrice;


        }
}
