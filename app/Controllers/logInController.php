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
                    return redirect()->back()
                    ->withInput()
                    ->with('errors', $this->validator->getErrors()); 
                }
         



            $user_password = hash('sha256', $user_password);

            $obj= new accountDetailModel();
            $data=$obj->validateEmail($email);


    
        if (empty($data) || $data['user_password'] !== $user_password) {
                return redirect()->back()
                ->with('error', 'Invalid credentials');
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