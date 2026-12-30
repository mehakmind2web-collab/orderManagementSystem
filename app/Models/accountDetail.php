<?php 
namespace App\Models;
use CodeIgniter\Model;


// signUpModel
class accountDetail extends Model{

    protected $table = 'account_details';
    protected $allowedFields=['firstName','lastName','email','phone_number','dob','houseNumber','landmark','city','state','pincode','user_type','user_password','deleted_at','created_at','updated_at','is_deleted'];

        public function insertUserDetails($userAccountDetails){

            $inserUserDetails=$this->insert([
                            'firstName'    => $userAccountDetails['firstName'],
                            'lastName'    => $userAccountDetails['lastName'],
                            'phone_number'    => $userAccountDetails['phone_number'],
                            'user_type'    => $userAccountDetails['user_type'],
                            'dob'    => $userAccountDetails['dob'],
                            'houseNumber'    => $userAccountDetails['houseNumber'],
                            'landmark'    => $userAccountDetails['landmark'],
                            'city'    => $userAccountDetails['city'],
                            'state'    => $userAccountDetails['state'],
                            'pincode'    => $userAccountDetails['pincode'],
                            'email'    => $userAccountDetails['email'],
                            'user_password'    => $userAccountDetails['user_password'],
                            'user_type'    => $userAccountDetails['user_type'],


                       


                ]);
                
                

        }
     


          public function emailValidation($email){

                $userLoginDetails=$this
                ->select('id,firstName,lastName,email,phone_number,dob,houseNumber,landmark,city,state,pincode,user_type,user_password,deleted_at,created_at,updated_at,is_deleted')
                ->where('email', $email)
                ->where('is_deleted',0)
                ->get()
                ->getRowArray();
                return $userLoginDetails;

  


        }

}