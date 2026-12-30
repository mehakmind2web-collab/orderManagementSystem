<?php 
namespace App\Controllers;

use App\Models\accountDetail;

class logInController extends BaseController{
    public function loginDashboard(){
        return view('login');
    }
    public function loginVerification(){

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

            $accountDetailModel= new accountDetail();
            $userLoginDetails=$accountDetailModel->emailValidation($email);


    
        if (empty($userLoginDetails) || $userLoginDetails['user_password'] !== $user_password) {
                return redirect()->back()
                ->with('error', 'Invalid credentials');
            }
      

   
        $session = session();

        $session->set([
            'user_type' => $userLoginDetails['user_type'],
            'id' => $userLoginDetails['id'],
            'email' => $userLoginDetails['email'],
        ]);


      




        return view('dashboard');


        
            
    }
}
