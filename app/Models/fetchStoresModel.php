<?php
namespace App\Models;
use CodeIgniter\Model;
class fetchStoresModel extends Model{


public function fetchStoresModelFunction($id):array{
        $sql=$this->db->table('stores')
        ->select('id, storeName')
        ->where('user_id',$id)
        ->where('is_deleted',0)
        ->get()
        ->getResultArray();


        return $sql;
}

public function checkProductExists($productName,$storeName){
        $sql=$this->db->table('products')
        ->where('is_deleted',0)
        ->where('productName',$productName)
        ->where('store_id',$storeName)
        // ->get()
        ->countAllResults();
        //  if($sql>=1) return false;



    if($sql >= 1){
        return true;
    }

    return false;
}

public function addNewProductFunction($arr,$id){
    $sql=$this->db->table('products')
      ->insert([
         'productName'=>$arr['productName'],
            'description'=>$arr['description'],
            'category'=>$arr['category'],
            'price'=>$arr['price'],
            'countryOfOrganisation'=>$arr['countryOfOrganisation'],
            'store_id'=>$arr['storeName'],
      ]);


// exit;


$data=$this->db->table('products')
->select('productName,description,category,price,countryOfOrganisation,storeName')
->join('stores','products.store_id=stores.id')
// ->join('signUp','signUp.id=store.user_id')
->where('user_id',$id)
->where('products.is_deleted',0)
->get()
->getResultArray();

return $data;





}



}