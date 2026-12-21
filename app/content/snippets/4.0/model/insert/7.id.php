<?php
class Blog_Model extends SENE_Model{
  public $table = 'blog';
  public $table_alias = 'b';
  
  public function __construct(){
       parent::__construct();
  }
  public function insert($di){
    $dis = array();
    $dis[] = array(
    'id' => 'null',
    'nama' => 'Daeng'
    );
    $dis[] = array(
    'id' => 'null',
    'nama' => 'Andi'
    );
    $dis[] = array(
    'id' => 'null',
    'nama' => 'Reza'
    );
    $dis[] = array(
    'id' => 'null',
    'nama' => 'Loan'
    );
    $this->db->insert($ths->table, $dis, 1);
  }
}
