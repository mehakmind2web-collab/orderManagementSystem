<?php 
namespace App\Controllers;
use App\Models\productCategory;
use App\Models\product;

class productController extends BaseController{
        public function productdashboard(){

        $productModel= new product();
                $userId=session()->get('id');




        $getAllProductsData=$productModel->allProducts($userId);
            return view('product',['getAllProductsData'=>$getAllProductsData]);
        }

        public function addProductForm(){



            $productCategoryModel=new productCategory();
            $ProductcategoryData=$productCategoryModel->fetchCategories();

            return view('addProductForm', [
                'ProductCategoryData' => $ProductcategoryData
            ]);
        }
        public function insertProductDetails(){

            $productName=htmlspecialchars($this->request->getpost('productName'));
            $sku=htmlspecialchars($this->request->getPost('sku'));
            $category_id=htmlspecialchars($this->request->getPost('category_id'));
            $price=htmlspecialchars($this->request->getPost('price'));
            $stock=htmlspecialchars($this->request->getPost('stock'));
            $image=$this->request->getFile('image');
            $status=htmlspecialchars($this->request->getPost('status'));

        $rules = [
            'productName' => 'required|min_length[2]|max_length[255]',
            'sku' => 'required|max_length[100]',
            'category_id' => 'required',
            'price' => 'required|decimal|greater_than[0]',
            'stock' => 'required|integer|greater_than_equal_to[0]',
            // 'image' => 'required',
            'image' => 'uploaded[image]|is_image[image]|max_size[image,2048]',
            
            'status' => 'required',

        ];   
        

        $productDetails=[
            'productName'=>$productName,
            'sku'=>$sku,
            'category_id'=>$category_id,
            'price'=>$price,
            'stock'=>$stock,
            // 'image'=>$image,
            'status'=>$status,
        
        ];
        $productCategoryModel= new  productCategory();
        $ProductCategoryData=$productCategoryModel->fetchCategories();


            if (!$this->validate($rules)) {

            return redirect()->to('products/addProduct')
            ->with('errors', $this->validator->getErrors())
            ->with('productDetails', $productDetails)
            ->with('ProductCategoryData',$ProductCategoryData);
                   
            }
//what if two clients upload images with the same name, unique filenames prevent conflicts. 
// to prevent overight    
        $imageName = $image->getRandomName();

        $userId=session()->get('id');


        $productModel= new product();
        $productExists = $productModel->productExists($productDetails, $userId);
        if($productExists){
            // true ->product exists
            return redirect()->to('products/addProduct')
                ->with('errors', [
                'productName' => 'This product name already exists.'
                ])
                ->with('productDetails', $productDetails);

        }
        // storing the file in the local directory 
        $image->move(ROOTPATH . 'public/uploads/products', $imageName);
        $productDetails['image'] = $imageName;
            
      

        $productModel->insertProductDetails($productDetails,$userId);


            return redirect()->to('products');


        }
}


