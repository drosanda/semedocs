<?php
class Penjualan extends SENE_Controller{
  public function __construct(){
    parent::__construct();
    $this->load('d_order_model','dom');
    $this->load('d_order_detail_model','dodm');
  }
  ...
  public function submit(){
    $di = array();
    $di['buyer_name'] = "Aldy Iqbal";
    $di['grand_total'] = "100";
    $di['date_create'] = "NOW()";
    $last_id = $this->dom->set($di);
    if($last_id){
      $dis = array();
      $di = array();
      $di['d_order_id'] = $last_id;
      $di['product_name'] = "Hand Sanitizer";
      $di['price'] = "25";
      $di['qty'] = "2";
      $dis[] = $di;
      $di = array();
      $di['d_order_id'] = $last_id;
      $di['product_name'] = "Candy";
      $di['price'] = "10";
      $di['qty'] = "5";
      $dis[] = $di;
      $res = $this->dodm->setMass($dis);
      if($res){
        echo 'Success';
      }else{
        echo 'failed, ideally we have to rollback the first insert, but in this example has no rollback method';
      }
    }else{
      echo 'failed';
    }
  }
  ...
}
