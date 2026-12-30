<?php
namespace App\Controllers;
use App\Models\product;
use App\Models\order;




class orderController extends BaseController{

    public function orderdashboard(){
        return view('order');
    }
    public function addOrderForm(){


        $userId=session()->get('id');
        $productModel=new product();
        $productsNameAndPrice= $productModel->productsNameAndPrice($userId);
        return view('addOrderForm',['productsNameAndPrice'=>$productsNameAndPrice]);

    }
    public function insertPlacedOrderData(){
         
        $customerName=htmlspecialchars($this->request->getPost('customerName'));
        $addressOfCustomer=htmlspecialchars($this->request->getPost('addressOfCustomer'));
        $productId=$this->request->getPost('productId');
        $quantityOfProduct=$this->request->getPost('quantityOfProduct');

 


       $rules=[
            'customerName'=>'required|max_length[255]|min_length[2]',
            'addressOfCustomer'=>'required|max_length[255]|min_length[2]',
            // * to validate each input individually
            'productId.*'=>'required|integer',
            'quantityOfProduct.*'=>'required|integer|greater_than[0]'
        ];



        


        $placedOrderData=[
            'customerName'=> $customerName,
            'addressOfCustomer'=> $addressOfCustomer,
            'productId'=> $productId,
            'quantityOfProduct'=> $quantityOfProduct,

        ];  
         if (!$this->validate($rules)) {
                    return redirect()->back()
                    ->withInput()
                    ->with('errors', $this->validator->getErrors())
                    ->with('placedOrderData',$placedOrderData);

                }
                //  print_r($errors);
        
        $userId=session()->get('id');
        $productModel= new product();
        //   print_r($placedOrderData);
        // exit;

        foreach($productId as $pId){
            // $p_id
            
            $priceOfProduct = $productModel->getProductPrice($pId, $userId);
               if ($priceOfProduct === null) {
                return redirect()->back()
                            ->withInput()
                            ->with('errors', ['productId' => 'Invalid product.']);                }
            $price[] = $priceOfProduct['price'];

        }
     
       

        $totalOrderAmount = 0;
        for($i=0;$i<count($price);$i++){
            $totalOrderAmount+=$quantityOfProduct[$i]*$price[$i];
        }
       

        $placedOrderData['totalOrderAmount']=$totalOrderAmount;
        $placedOrderData['userId']=$userId;

    




        $orderModel= new order();

        $orderId = $orderModel->saveOrderData($placedOrderData);
        
        echo $orderId;

        if ($orderId === false) {
                return redirect()->back()
                ->withInput()
                ->with('error', 'Unable to place order.');
            }

        $generateOrderNumber=10000+$orderId;
        $placedOrderData['generateOrderNumber']=$generateOrderNumber;
        $placedOrderData['orderId']=$orderId;


        $orderNumberUpdation=$orderModel->updateOrderNumber($placedOrderData);

        if (!$orderNumberUpdation) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Unable to update order number.');
            }















        


    }
}

