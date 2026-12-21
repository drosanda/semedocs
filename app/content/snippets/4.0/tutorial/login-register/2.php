<?php
class B_User_Model extends SENE_Model{
  public $table = 'b_user';
  public $table_alias = 'bu';

  public function __construct(){
    parent::__construct();
    $this->db->from($this->table,$this->table_alias);
  }
  public function getAll(){
    $this->db->from($this->table,$this->table_alias);
    return $this->db->get();
  }
  public function countAll(){
    $this->db->select_as('COUNT(*)','total',0);
    $this->db->from($this->table,$this->table_alias);
    $d = $this->db->get_first();
    if(isset($d->total)) return $d->total;
    return 0;
  }
  public function getById($id){
    $this->db->where('id',$id);
    $this->db->from($this->table,$this->table_alias);
    return $this->db->get_first();
  }
  public function set($di=array()){
    $this->db->insert($this->table,$di);
    return $this->db->last_id;
  }
  public function update($id,$du=array()){
    $this->db->where('id',$id);
    return $this->db->update($this->table,$du);
  }
  public function del($id){
    $this->db->where("id",$id);
    return $this->db->delete($this->table);
  }
  public function getByEmail($email){
    $this->db->where('email',$email);
    return $this->db->get_first();
  }
}
