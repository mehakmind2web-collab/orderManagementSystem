<?php
namespace App\Controllers;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderDetail;

class OrderController extends BaseController{

    public function orderdashboard(){
        $userId=session()->get('id');

        $orderModel= new Order();
        $getOrderListing = $orderModel->getOrders(['userId' => $userId]);        


        return view('order',['getOrderListing'=>$getOrderListing]);

    }
    public function addOrderForm(){


        $userId=session()->get('id');
        $productModel=new Product();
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
        
        $userId=session()->get('id');
        $productModel= new Product();
     

        foreach($productId as $pId){
            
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

    




        $orderModel= new Order();

        $orderId = $orderModel->saveOrderData($placedOrderData);
        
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

        $orderDetails = [
            'orderId' => $orderId,
            'productId' => $productId,
            'quantityOfProduct' => $quantityOfProduct,
            'price' => $price
        ];
        $orderDetailModel = new OrderDetail();

        $result = $orderDetailModel->insertOrderDetails($orderDetails);

        if ($result === false) {
            return redirect()->back()
            ->withInput()
            ->with('error', 'Unable to save order details.');
        }




        return redirect()->to('orders')
            ->with('success', 'Order placed successfully.');



    }

    public function fetchOrderDetails(){

        $orderId = $this->request->getPost('orderId');

        $rules = [
            'orderId' => [
                'rules' => 'required|integer|greater_than[0]',
                'errors' => [
                'required' => 'Order ID is required.',
                'integer' => 'Invalid order ID.',
                'greater_than' => 'Invalid order ID.'
                ]
            ]
        ];

        $accountId = session()->get('id');
        if (!$accountId) {
                return $this->response->setJSON([
                'status' => false,
                'message' => 'Session expired. Please log in again.'
                ]);
        }

        

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
            'status' => false,
            'message' => $this->validator->getError('orderId')
        ]);
        }
  

    $orderDetailsModel = new OrderDetail();
    $arr=[];
    $arr['orderId']=$orderId;
    $arr['accountId']=$accountId;



    $retrieveOrderDetails = $orderDetailsModel->getOrderDetails($arr);

    return $this->response->setJSON($retrieveOrderDetails);
}
}

