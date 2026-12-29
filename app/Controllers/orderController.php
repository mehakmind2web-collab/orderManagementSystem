<?php
namespace App\Controllers;
// use App\Models\productCategoryModel;
use App\Models\productModel;



class orderController extends BaseController{

    public function orderdashboard(){
        return view('order');
    }
    public function addOrderForm(){


        $id=session()->get('id');
                    // $id=session()->get('id');



        $products=new productModel();
        $productsNameAndPrice= $products->productsNameAndPrice($id);
        return view('addOrderForm',['productsNameAndPrice'=>$productsNameAndPrice]);

    }
}