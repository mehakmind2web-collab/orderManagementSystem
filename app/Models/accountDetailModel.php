<?php 
namespace App\Models;
use CodeIgniter\Model;


// signUpModel
class accountDetailModel extends Model{

    protected $table = 'account_details';
    protected $allowedFields=['firstName','lastName','email','phone_number','dob','houseNumber','landmark','city','state','pincode','user_type','user_password','deleted_at','created_at','updated_at','is_deleted'];

        public function signUpModelFunction($arr){

            $sql=$this->insert([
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
        $sql=$this
        ->select('id,firstName,lastName,email,phone_number,dob,houseNumber,landmark,city,state,pincode,user_type,user_password,deleted_at,created_at,updated_at,is_deleted')
        ->where('is_deleted',0)
        ->get()
        ->getResultArray();

        return $sql;


        }


          public function validateEmail($email){

                $data=$this
                ->select('id,firstName,lastName,email,phone_number,dob,houseNumber,landmark,city,state,pincode,user_type,user_password,deleted_at,created_at,updated_at,is_deleted')
                ->where('email', $email)
                ->where('is_deleted',0)
                ->get()
                ->getRowArray();
                return $data;

  


        }

}