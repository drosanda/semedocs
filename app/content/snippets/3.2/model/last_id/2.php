<?php
class D_Order_Model extends SENE_Model{
  var $tbl = 'd_order';
  var $tbl_as = 'dor';

  public function __construct(){
       parent::__construct();
  }
  ...
  public function set($di){
    $this->db->insert($ths->tbl,$di);
    return $this->db->lastId();
  }
  ...
}
