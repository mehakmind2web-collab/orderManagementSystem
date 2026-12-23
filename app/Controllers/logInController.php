<?php 
namespace App\Controllers;
// use Model\AuthModel;
use App\Models\AuthModel;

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

            $obj= new AuthModel();
            $data=$obj->AuthModelFunction($email,$user_password);
           if( empty($data)){
                // return view('invalidCredentials');
                echo"invalid credentials";
                exit;
           }

      

        // session_start();
        // $_SESSION["user_type"]=$data["user_type"];
        // $_SESSION["id"]=$data["id"];
        // $_SESSION["email"]=$data["email"];
        // $_SESSION['is_logged_in'] = true;
        $session = session();

        $session->set([
            'user_type' => $data['user_type'],
            'id' => $data['id'],
            'email' => $data['email'],
            // 'is_logged_in' => true
        ]);


        // print_r($_SESSION);
        // exit;




        return view('dashboard');


        // echo "login succesfull";
        // exit;
            
    }
}