<?php
class Blog_Model extends SENE_Model{
  public $table = 'd_blog';
  public $table_alias = 'dbl';
  public function __construct(){
    parent::__construct();
    $this->db->from($this->table,$this->table_alias);
  }
  public function getLatePublish($id){
    $sql = 'SELECT `title`, `pubdt` AS 'datePublished'
    FROM '.$this->table.' '.$this->table_alias.'
    WHERE is_published = 1
    ORDER BY cdate DESC
    LIMIT 0,1;';
    return $this->db->query($sql);
  }
}
