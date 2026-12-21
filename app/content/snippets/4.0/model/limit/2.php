<?php
class D_Blog_Model extends SENE_Model{
  public $table = 'd_blog';
  public $table_alias = 'b';
  public function __construct(){
    parent::__construct();
  }
  public function latest(){
    $this->db->select("*");
    $this->db->from($this->table,$this->table_alias);
    $this->db->order_by("date_create","desc");
    $this->db->limit(0,5);
    return $this->db->get();
  }
  public function latest3ExceptTheFirst(){
    $this->db->select("*");
    $this->db->from($this->table,$this->table_alias);
    $this->db->order_by("date_create","desc");
    $this->db->limit(1,4);
    return $this->db->get();
  }
}
