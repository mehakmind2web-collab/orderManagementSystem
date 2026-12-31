<?php 
namespace App\Models;
use CodeIgniter\Model;
class order extends Model{
    protected $table = 'orders';
    protected $allowedFields=['order_number','customer_name','account_details_id','amount','address','status','is_deleted','created_at','updated_at','is_cancelled'];



    public function saveOrderData($arr=[]){

        if (!isset($arr['customerName']) || !isset($arr['userId'])  || !isset($arr['totalOrderAmount']) || !isset($arr['addressOfCustomer'])  ) {
       
            return false;
        }

        $insertOrderData=$this
                        ->insert([
                        'order_number' => null,

                        'customer_name'=>$arr['customerName'],
                        'account_details_id'=>$arr['userId'],
                        'amount'=>$arr['totalOrderAmount'],
                        'address'=>$arr['addressOfCustomer'],
                        
                        ]);
            return $insertOrderData;

    }
    public function updateOrderNumber($arr=[]){
        if (!isset($arr['generateOrderNumber']) ||!isset($arr['orderId'])) {
            return false;
        }

        return $this->update($arr['orderId'], [
            'order_number' => $arr['generateOrderNumber']
        ]);
        }

    public function getOrders($arr=[]){

        if (!isset($arr['userId']) ) {
                return ['error' => 'User ID not found'];
        }

        if(!filter_var($arr['userId'], FILTER_VALIDATE_INT) || $arr['userId'] <= 0){
            return ['error' => 'Invalid user ID.'];

        }
                

        $getordersData = $this
                        ->select('id,order_number,customer_name,account_details_id,amount,address,status,is_deleted,created_at,updated_at,is_cancelled')
                        ->where('is_deleted',0)
                        ->where('account_details_id',$arr['userId'])
                        ->orderBy('id', 'DESC')
                        ->get()
                        ->getResultArray();

                        return $getordersData;
        }

}

