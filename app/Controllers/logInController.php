<?php 
namespace App\Controllers;

use App\Models\accountDetailModel;

class logInController extends BaseController{
    public function LogInControllerFunction(){
        return view('login');
    }
    public function LogInControllerFunctionSave(){

            $email=htmlspecialchars($this->request->getPost('email'));

            $user_password=htmlspecialchars($this->request->getPost('user_password'));
                   $rules=[
                    'email' =>'required|max_length[254]|valid_email',
                    'user_password' =>'required|max_length[25]',
            ];


            if (!$this->validate($rules)) {
                    return view('errorShow', [
                            'errors' => $this->validator->getErrors()
                                        ]);
                    // echo"invalid ";
                    // exit; 
                }
            



            $user_password = hash('sha256', $user_password);

            $obj= new accountDetailModel();
            $data=$obj->AuthModelFunction($email,$user_password);
           if( empty($data)){
                // return view('invalidCredentials');
                echo"invalid credentials";
                exit;
           }

      

   
        $session = session();

        $session->set([
            'user_type' => $data['user_type'],
            'id' => $data['id'],
            'email' => $data['email'],
        ]);


      




        return view('dashboard');


        
            
    }
}