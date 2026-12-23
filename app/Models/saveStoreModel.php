<?php 
namespace App\Models;
use CodeIgniter\Model;

class saveStoreModel extends Model{
                public function saveStoreModelFunction($arr){
                    $sql=$this->db->table('stores')
                    ->insert([
                            'storeName'=>$arr['storeName'],
                            'country'=>$arr['country'],
                            'domain'=>$arr['domain'],
                            'user_id'=>$arr['id']


                    ]);
                }



                public function userAllStores($id):array{
                    $sql=$this->db->table('stores')
                    ->select('id,storeName,country,domain')
                    ->where('is_deleted',0)
                    ->where('user_id',$id)
                    ->get()
                    ->getResultArray();
                    // print_r($sql);
                    // exit;


                    return $sql;
                }



}