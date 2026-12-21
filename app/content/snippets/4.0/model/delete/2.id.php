<?php
class Blog_Model extends SENE_Model {
  public $table = 'd_order';
  public $table_alias = 'dor';
  public function __construct(){
  parent::__construct();
    $this->db->from($this->table,$this->table_alias);
  }
  public function delete($id){
    $this->db->where("id",$id);
    return $this->db->delete($this->table);
  }
}
