<?php 
namespace App\Controllers;
use App\Models\productCategoryModel;
class productController extends BaseController{
        public function productdashboard(){
            return view('product');
        }

        public function addProductForm(){



            $obj= new productCategoryModel();
            $ProductcategoryData=$obj->fetchCategories();

            // return view('addProductForm',['ProductcategoryData'=>$ProductcategoryData]);
            return view('addProductForm', [
    'ProductCategoryData' => $ProductcategoryData
]);
        }
        public function insertProductDetails(){

            $productName=htmlspecialchars($this->request->getpost($productName));
            $sku=htmlspecialchars($this->request->getPost($sku));
            $category_id=htmlspecialchars($this->request->getPost($category_id));
            $price=htmlspecialchars($this->request->getPost($price));
            $stock=htmlspecialchars($this->request->getPost($stock));
            $image=htmlspecialchars($this->request->getPost($image));
            $status=htmlspecialchars($this->request->getPost($status));

        $rules = [
            'productName' => 'required|max_length[255]',
            'sku' => 'required',
            'category_id' => 'required',
            'price' => 'required|decimal|greater_than[0]',
            'stock' => 'required',
            'image' => 'required',
            'status' => 'required',

        ];   
        

        $productDetails=[
            'productName'=>$productName,
            'sku'=>$sku,
            'category_id'=>$category_id,
            'price'=>$price,
            'stock'=>$stock,
            'image'=>$image,
            'status'=>$status,
        
        ];
        $category= new  productCategoryModel();
        $ProductCategoryData=$category->fetchCategories();


            if (!$this->validate($rules)) {

            return redirect()->to('products/addProduct')
            ->with('errors', $this->validator->getErrors())
            ->with('productDetails', $productDetails)
            ->with('ProductCategoryData',$ProductCategoryData);
                   
            }
            
            // $obj->insertProduct($productDetails);

        // $insertProduct= new productModel();
        // $insertProduct->insertProduct();


            return redirect()->to('products');




        
        


        }
}