<?php
class D_Order_Model extends SENE_Model{
  public $table = 'd_order';
  public $table_alias = 'dor';

  public function __construct(){
    parent::__construct();
    $this->db->from($this->table,$this->table_alias);
  }

  public function getById($id){
    $this->db->where("id",$id,"AND","=",0,0);
    return $this->db->get_first();
  }
  public function getNotCancelled(){
    $this->db->where("order_status","order_cancel","AND","<>",0,0);
    return $this->db->get();
  }
  public function getCancelByUser($b_user_id){
    $this->db->where("order_status","order_cancel","AND","like",0,0);
    $this->db->where("b_user_id",$b_user_id,"AND","=",0,0);
    return $this->db->get();
  }
  public function getAllCancelRefund(){
    $this->db->where("order_status","order_cancel","AND","=",0,0);
    $this->db->where("is_refund", 1,"OR","=",1,0);
    $this->db->where("is_refund_closed", 1,"OR","=",0,1);
    return $this->db->get();
  }
}
