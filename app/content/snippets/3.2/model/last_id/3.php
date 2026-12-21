<?php
class D_Order_Detail_Model extends SENE_Model{
  var $tbl = 'd_order_detail';
  var $tbl_as = 'dod';

  public function __construct(){
    parent::__construct();
  }
  ...
  public function set($dis){
    return $this->db->insert_multi($ths->tbl,$dis);
  }
  ...
}
