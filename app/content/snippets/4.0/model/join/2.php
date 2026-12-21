<?php
class D_Order_Model extends SENE_Model{
  public $table = 'd_order';
  public $table_alias = 'dor';
  public $table2 = 'd_order_detail';
  public $table2_alias = 'dod';
  public $table3 = 'c_produk';
  public $table3_alias = 'cp';

  public function __construct(){
    parent::__construct();
    $this->db->from($this->table,$this->table_alias);
  }
  public function getByOrderId($d_order_id){
    $this->db->from($this->table,$this->table_alias);
    $this->db->join($this->table2, $this->table2_alias, 'id', $this->table_alias, 'd_order_id', 'left');
    $this->db->where_as("$this->table_alias.d_order_id", $this->db->esc($d_order_id));
    return $this->db->get();
  }
  public function getDetailJasaForDrDashboard(){
    $this->db->from($this->table, $this->table_alias);
    $this->db->join($this->table2, $this->table2_alias, 'id', $this->table_alias, 'd_order_id', '');
    $this->db->join($this->table3, $this->table3_alias, 'id', $this->table_alias, 'c_produk_id', 'left');
    $this->db->where_as("$this->table2_alias.utype",$this->db->esc('order_selesai'));
    $this->db->where_as("$this->table3_alias.jenis_paket", 'IS NULL');
    $this->db->where_as("$this->table_alias.sdate", 'IS NOT NULL');
    return $this->db->get('',0);
  }
}
