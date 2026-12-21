<?php
class D_Order_Model extends SENE_Model{
  public $table = 'd_order';
  public $table_alias = 'dor';
  public $table2 = 'd_order_detail';
  public $table2_alias = 'dod';

  public function __construct(){
    parent::__construct();
    $this->db->from($this->table,$this->table_alias);
  }
  public function getByKode($kode){
    $this->db->from($this->table,$this->table_alias);
    $this->db->join($this->table2, $this->table2_alias, 'id', $this->table_alias, 'd_order_id', '');
    $this->db->where_as("$this->table_alias.kode", $this->db->esc($kode));
    return $this->db->get();
  }
  ...
}
