<?php 
namespace App\Models;
use CodeIgniter\Model;


// signUpModel
class accountDetailModel extends Model{
        public function signUpModelFunction($arr){

            $sql=$this->db->table("account_details")
                ->insert([
                            'firstName'    => $arr['firstName'],
                            'lastName'    => $arr['lastName'],
                            'phone_number'    => $arr['phone_number'],
                            'user_type'    => $arr['user_type'],
                            'dob'    => $arr['dob'],
                            'houseNumber'    => $arr['houseNumber'],
                            'landmark'    => $arr['landmark'],
                            'city'    => $arr['city'],
                            'state'    => $arr['state'],
                            'pincode'    => $arr['pincode'],
                            'email'    => $arr['email'],
                            'user_password'    => $arr['user_password'],
                            'user_type'    => $arr['user_type'],


                       


                ]);
                
                

        }
        public function getDetails():array{
        $sql=$this->db->table('account_details')
        ->select('*')
        ->where('is_deleted',0)
        ->get()
        ->getResultArray();

        return $sql;


        }

        public function stateName(){
                $sql=$this->db->table('state')
                ->select('*')
                ->get()
                ->getResultArray();
                

                return $sql;

        }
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