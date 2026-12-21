<?php
class Blog_Model extends SENE_Model{
  public $table = 'blog';
  public $table_alias = 'b';
  public function __construct(){
    parent::__construct();
  }
  public function showFirstPagePer5Rows(){
    $this->db->select("*");
    $this->db->from($this->table,$this->table_alias);
    $this->db->order_by("date_create","desc");
    $this->db->page(1,5);
    return $this->db->get();
  }
}
