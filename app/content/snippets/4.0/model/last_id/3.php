<?php
class D_Order_Detail_Model extends SENE_Model{
  public $table = 'd_order_detail';
  public $table_alias = 'dod';

  public function __construct(){
    parent::__construct();
  }
  ...
  public function set($dis){
    return $this->db->insert_multi($ths->table,$dis);
  }
  ...
}
