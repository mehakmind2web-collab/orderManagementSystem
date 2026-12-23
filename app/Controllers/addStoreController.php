<?php 
namespace App\Controllers;
use App\Models\saveStoreModel;

class addStoreController extends BaseController{
        public function addStoreControllerFunction(){
                return view('addStore');
        }
        public function saveStore(){
                  $storeName=$this->request->getPost('storeName');
                  $country=$this->request->getPost('country');
                  $domain=$this->request->getPost('domain');


                 $rules = [
                         'storeName' => 'required|string|min_length[2]|max_length[255]',
                         'country'   => 'required|string|max_length[255]',
                        'domain'    => 'required|max_length[255]|valid_url'
                        ];

                  
                if (!$this->validate($rules)) {
                    return view('errorShow', [
                    'errors' => $this->validator->getErrors()
                    ]);
                    // echo"invalid ";
                    // exit; 
                }
                $id=session()->get('id');

                $arr=[
                
                           'storeName'=>$storeName,
                            'country'=>$country,
                            'domain'=>$domain,
                            'id'=>$id,


                ];



                $obj= new saveStoreModel();

                $obj->saveStoreModelFunction($arr);
                // echo"order stored";
                // echo $id;
                // exit;





               $data=$obj->userAllStores($id);
                // print_r($data);
                // exit;

                return view('stores',['data'=>$data]);



        }

}