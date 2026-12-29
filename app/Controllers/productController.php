<?php 
namespace App\Controllers;
use App\Models\productCategoryModel;
use App\Models\productModel;

class productController extends BaseController{
        public function productdashboard(){

        $product= new productModel();
            $id=session()->get('id');


        $allProducts=$product->allProducts($id);
            return view('product',['allProducts'=>$allProducts]);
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
        $category= new  productCategoryModel();
        $ProductCategoryData=$category->fetchCategories();


            if (!$this->validate($rules)) {

            return redirect()->to('products/addProduct')
            ->with('errors', $this->validator->getErrors())
            ->with('productDetails', $productDetails)
            ->with('ProductCategoryData',$ProductCategoryData);
                   
            }
//what if two clients upload images with the same name, unique filenames prevent conflicts. 
// to prevent overight    
        $imageName = $image->getRandomName();

        $id=session()->get('id');


        $product= new productModel();
        $productExists = $product->productExists($productDetails, $id);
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
            
      

        $product->insertProductDetails($productDetails,$id);


            return redirect()->to('products');




        
        


        }
}



