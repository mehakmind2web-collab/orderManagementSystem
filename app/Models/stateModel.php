<?php 
namespace App\Models;
use CodeIgniter\Model;

class stateModel extends Model{
    protected $table = 'state';
    protected $allowedFields=['state_name'];

     public function stateName(){
                $sql=$this
                ->select('id,state_name')
                ->get()
                ->getResultArray();
                

                return $sql;

        }




}