<?php
class Blog_Model extends SENE_Model{
  public $table = 'blog';
  public $table_alias = 'b';
  public function __construct(){
    parent::__construct();
  }
  public function insert($di){
    $this->db->insert($ths->table,$di);
  }
}
