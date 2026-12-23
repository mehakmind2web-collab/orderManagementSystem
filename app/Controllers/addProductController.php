<?php
namespace App\Controllers;
use App\Models\fetchStoresModel;

class addProductController extends BaseController{
    public function addProductControllerFunction(){

        $id=session()->get('id');
        $obj=new fetchStoresModel();
        $data=$obj->fetchStoresModelFunction($id);



    return view('addProducts',['data'=>$data]);
    }


    public function saveProduct(){

            $productName=$this->request->getPost('productName');
            $description=$this->request->getPost('description');
            $category=$this->request->getPost('category');
            $price=$this->request->getPost('price');
            $countryOfOrganisation=$this->request->getPost('countryOfOrganisation');
            $storeName=$this->request->getPost('storeName');

    $rules = [
        'productName' => 'required|max_length[255]',
        'description' => 'required',
        'category' => 'required|in_list[Electronics,Clothing,Footwear,Grocery,Home & Kitchen,Beauty & Personal Care,Sports & Fitness,Books & Stationery]',
        'price' => 'required|decimal|greater_than[0]',
        'countryOfOrganisation' => 'required|max_length[255]',
        'storeName' => 'required'
    ];
       if (!$this->validate($rules)) {
                    return view('errorShow', [
                            'errors' => $this->validator->getErrors()
                                        ]);
                    // echo"invalid ";
                    // exit; 
                }



                
                

            
        $arr=[
            'productName'=>$productName,
            'description'=>$description,
            'category'=>$category,
            'price'=>$price,
            'countryOfOrganisation'=>$countryOfOrganisation,
            'storeName'=>$storeName,
        ];




            $obj=new fetchStoresModel();

                // to check whether the product alreadt exists in the product table as per store_id or not 
          if(  $obj->checkProductExists($productName,$storeName)){

                return view('errorShow', [
                    'errors' => [
                        'productName' => 'This product already exists in this store.'
                ]
            ]);


          }
            $id=session()->get('id');



            $data=$obj->addNewProductFunction($arr,$id);

                //  print_r($data);
                // exit;


            return view('productDetails',['data'=>$data]);

            
    } 
}


