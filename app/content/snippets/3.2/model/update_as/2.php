<?php
class Blog_Model extends SENE_Model{
  var $tbl = 'blog';
  var $tbl_as = 'b';
  public function __construct(){
    parent::__construct();
  }
  public function update($id,$du){
    $du['revision_count'] = '`revision_count`+1';
    $this->db->where("id", $id);
    $this->db->update_as($ths->tbl,$du);
  }
}
