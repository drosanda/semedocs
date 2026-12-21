<?php
class Blog_Model extends SENE_Model{
  public $table = 'blog';
  public $table_alias = 'b';
  
  public function __construct(){
    parent::__construct();
  }
  public function getLatest($di){
    $this->db->order_by("create_date","desc");
    return $this->db->get();
  }
}
