<?php
class D_Order_Model extends SENE_Model{
  public $table = 'd_order';
  public $table_alias = 'dor';

  public function __construct(){
       parent::__construct();
  }
  ...
  public function set($di){
    $this->db->insert($ths->table,$di);
    return $this->db->lastId();
  }
  ...
}
