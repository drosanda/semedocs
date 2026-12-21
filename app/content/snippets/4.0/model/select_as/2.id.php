<?php
class Blog_Model extends SENE_Model{
  public $table = 'blog';
  public $table_alias = 'b';
  
  public function __construct(){
    parent::__construct();
  }
  public function countList(){
    $this->db->select_as("COUNT(*)","total",0);
    $this->db->from($this->table,$this->table_alias);
    return $this->db->get_first();
  }
}
