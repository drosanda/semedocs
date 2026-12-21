<?php
class D_Order_Model extends SENE_Model{
  var $tbl = 'd_order';
  var $tbl_as = 'dor';
  var $tbl2 = 'd_order_detail';
  var $tbl2_as = 'dod';
  var $tbl3 = 'c_produk';
  var $tbl3_as = 'cp';

  public function __construct(){
    parent::__construct();
    $this->db->from($this->tbl,$this->tbl_as);
  }
  public function getByOrderId($d_order_id){
    $this->db->from($this->tbl,$this->tbl_as);
    $this->db->join($this->tbl2, $this->tbl2_as, 'id', $this->tbl_as, 'd_order_id', 'left');
    $this->db->where_as("$this->tbl_as.d_order_id", $this->db->esc($d_order_id));
    return $this->db->get();
  }
  public function getDetailJasaForDrDashboard(){
    $this->db->from($this->tbl, $this->tbl_as);
    $this->db->join($this->tbl2, $this->tbl2_as, 'id', $this->tbl_as, 'd_order_id', '');
    $this->db->join($this->tbl3, $this->tbl3_as, 'id', $this->tbl_as, 'c_produk_id', 'left');
    $this->db->where_as("$this->tbl2_as.utype",$this->db->esc('order_selesai'));
    $this->db->where_as("$this->tbl3_as.jenis_paket", 'IS NULL');
    $this->db->where_as("$this->tbl_as.sdate", 'IS NOT NULL');
    return $this->db->get('',0);
  }
}
