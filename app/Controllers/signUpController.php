<?php 
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\stateModel;
use App\Models\accountDetailModel;

class signUpController extends BaseController{
    public function signUpControllerFunction(){

             $firstName=htmlspecialchars($this->request->getPost('firstName'));
             $lastName=htmlspecialchars($this->request->getPost('lastName'));
             $phone_number=htmlspecialchars($this->request->getPost('phone_number'));
             $user_type=htmlspecialchars($this->request->getPost('user_type'));
             
             $email=htmlspecialchars($this->request->getPost('email'));
            //   it can chnage the password that's why not using htmlspecialchars;
             $user_password=$this->request->getPost('user_password');
             $dob=htmlspecialchars($this->request->getPost('dob'));
             $houseNumber=htmlspecialchars($this->request->getPost('houseNumber'));
             $landmark=htmlspecialchars($this->request->getPost('landmark'));
             $city=htmlspecialchars($this->request->getPost('city'));
             $state=htmlspecialchars($this->request->getPost('state'));
             $pincode=htmlspecialchars($this->request->getPost('pincode'));
             $confirm_password=htmlspecialchars($this->request->getPost('confirm_password'));


            
            $rules=[
                    'firstName' =>'required|string|max_length[15]|min_length[2]',
                    'lastName' =>'required|string|max_length[15]|min_length[2]',
                    'phone_number' =>'required|max_length[10]|min_length[10]|regex_match[/^[6-9][0-9]{9}$/]',
                    'dob' =>'required|valid_date[Y-m-d]',
                    'houseNumber' =>'required',
                    'landmark' =>'required',
                    'city' =>'required',
                    'state' =>'required',
                    'pincode' =>'required|regex_match[/^[1-9][0-9]{5}$/]',
                    'email' => 'required|max_length[254]|valid_email|is_unique[account_details.email]',
                    'user_password' =>'required|max_length[25]',
                    'user_type'=>'required',
                    'confirm_password' => 'required|matches[user_password]',
            ];


    

         
            $arr=[
            'firstName'=>$firstName,
            'lastName'=>$lastName,
            'phone_number'=>$phone_number,
            'dob'=>$dob,
            'houseNumber'=>$houseNumber,
            'landmark'=>$landmark,
            'city'=>$city,
            'state'=>$state,
            'pincode'=>$pincode,
            'email'=>$email,
            'user_password'=>$user_password,
            'user_type'=>$user_type,
            'confirm_password'=>$confirm_password,



            ];

         $obj=new accountDetailModel();
        // $data=$obj->stateName();

            if (!$this->validate($rules)) {

            return redirect()->to('signUp')
            ->with('errors', $this->validator->getErrors())
            ->with('arr', $arr);
                   
                }


            $user_password = password_hash($user_password, PASSWORD_DEFAULT);
            $user_password = hash('sha256', $user_password);

            $userData=[
            'firstName'=>$firstName,
            'lastName'=>$lastName,
            'phone_number'=>$phone_number,
            'dob'=>$dob,
            'houseNumber'=>$houseNumber,
            'landmark'=>$landmark,
            'city'=>$city,
            'state'=>$state,
            'pincode'=>$pincode,
            'email'=>$email,
            'user_password'=>$user_password,
            'user_type'=>$user_type,
            ];
           
            
        $obj->signUpModelFunction($userData);
        $data= $obj->getDetails();

    
                return redirect()->to('logIn');


    }
    public function register(){


        // $obj=new accountDetailModel();
        // $data=$obj->stateName();
        $obj=new stateModel();
        $stateName=$obj->stateName();

        
        return view('signUp', [
            'stateName' => $stateName,
            'errors' => session()->getFlashdata('errors') ?? [],
            'arr' => session()->getFlashdata('arr') ?? []
        ]);


        }

}