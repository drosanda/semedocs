<?php
class Blog_Model extends SENE_Model{
  var $tbl = 'blog';
  var $tbl_as = 'b';
  public function __construct(){
    parent::__construct();
  }
  public function insert($di){
    $this->db->insert($ths->tbl,$di);
  }
}
