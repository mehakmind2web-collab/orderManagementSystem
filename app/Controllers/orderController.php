<?php
namespace App\Controllers;
use App\Models\productModel;
use App\Models\orderModel;




class orderController extends BaseController{

    public function orderdashboard(){
        return view('order');
    }
    public function addOrderForm(){


        $id=session()->get('id');
        $products=new productModel();
        $productsNameAndPrice= $products->productsNameAndPrice($id);
        return view('addOrderForm',['productsNameAndPrice'=>$productsNameAndPrice]);

    }
    public function insertOrderDetails(){
         
        $customer_name=htmlspecialchars($this->request->getPost('customer_name'));
        $address=htmlspecialchars($this->request->getPost('address'));
        $product_id=$this->request->getPost('product_id');
        $quantity=$this->request->getPost('quantity');

        // print_r($product_id);
        // print_r($quantity);
        // exit;


       $rules=[
            'customer_name'=>'required|max_length[255]',
            'address'=>'required|max_length[255]',
            // * to validate each input individually
            'product_id.*'=>'required|integer',
            'quantity.*'=>'required|integer|greater_than[0]'
        ];
            if (!$this->validate($rules)) {
                    return redirect()->back()
                    ->withInput()
                    ->with('errors', $this->validator->getErrors()); 
                }


        $orderDetails=[
            'customer_name'=> $customer_name,
            'address'=> $address,
            'product_id'=> $product_id,
            'quantity'=> $quantity,

        ];  
        
        $id=session()->get('id');
        $productPrice= new productModel();

        foreach($product_id as $p_id){
            // $p_id
            
            $priceData = $productPrice->getProductPrice($p_id, $id);
               if ($priceData === null) {
                return redirect()->back()
                            ->withInput()
                            ->with('errors', ['product_id' => 'Invalid product.']);                }
            $price[] = $priceData['price'];

        }
     
        print_r($price);
        exit;






        // $getPriceOfProduct = $productPrice->productsNameAndPrice($id);





        $obj= new orderModel();
        $obj->insertOrderDetails($orderDetails);












        


    }
}