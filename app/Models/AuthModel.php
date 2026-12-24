<?php
namespace App\Models;
use CodeIgniter\Model;
class AuthModel extends Model{
        public function AuthModelFunction($email,$user_password):array{

                $data=$this->db->table('account_details')
                ->where('email',$email)
                ->where('is_deleted',0)
                ->get()
                ->getRowArray();

            if(!empty($data)){
             
                if($data['user_password']===$user_password){
                    return $data;

                }
                else {
                    return [];
                }
              

            }
            // return $data;
                return [];


        }
}