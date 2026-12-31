<?php 
namespace App\Models;
use CodeIgniter\Model;

class orderDetail extends Model{

    protected $table = 'order_details';
    protected $allowedFields=['order_id','quantity','product_id','price','created_at','updated_at','is_deleted'];

    public function insertOrderDetails($arr = []){

        $rows = [];

        foreach ($arr['productId'] as $index => $pId) {

        $rows[] = [
                'order_id' => $arr['orderId'],
                'product_id' => $pId,
                'quantity' => $arr['quantityOfProduct'][$index],
                'price' => $arr['price'][$index]
            ];
        }
        return $this->insertBatch($rows);

        }

        public function getOrderDetails($arr=[]){

            if (!isset($arr['orderId'])) {
                return [
                    'status' => false,
                    'message' => 'Order ID is required.'
                ];
            }

            if (!isset($arr['accountId'])) {
            return [
                'status' => false,
                'message' => 'Account ID is required.'
                ];
            }



            $getOrderDetails=$this
            ->select('orders.order_number,orders.amount,products.sku,products.productName,order_details.quantity,order_details.price,(order_details.quantity * order_details.price) AS subtotal')
            
            ->join('orders', 'orders.id = order_details.order_id')
            ->join('products', 'products.id = order_details.product_id')
            ->where('order_details.order_id', $arr['orderId'])
            ->where('orders.account_details_id', $arr['accountId'])
            ->where('orders.is_deleted', 0)
            ->where('order_details.is_deleted', 0)
            ->get()
            ->getResultArray();

            if (empty($getOrderDetails)) {
                    return [
                    'status' => false,
                    'message' => 'Order details not found or access denied.'
                    ];
                }

          return [
                'status' => true,
                'message' => 'Order details fetched successfully.',
                    'data' => $getOrderDetails
                    ];


            }
}


