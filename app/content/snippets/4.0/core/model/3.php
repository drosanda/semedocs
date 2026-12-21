<?php
class A_ApiKey_Model extends JI_Model{
  public $table = 'a_apikey';
  public $table_alias = 'aak';
  public function __construct(){
    parent::__construct();
    $this->db->from($this->table,$this->table_alias);
  }
  ...
  public function get(){
    $this->db->select('nation_code')
      ->select('id')
      ->select_as($this->__decrypt("$this->table_alias.str"), "str", 0)
      ->select('is_active');
    $this->db->from($this->table,$this->table_alias);
    $this->db->where("is_active",1);
    return $this->db->get('',0);
  }
  ...
}
