<?php
class Blog_Model extends \SENE_Model{
  public $table = 'd_order';
  public $table_alias = 'dor';
  
  public function __construct(){
    parent::__construct();
    $this->db->from($this->table, $this->table_alias);
  }

  /**
  * Get blog post by creation date (not date time)
  * @param  string  $sdate      String date format YYYY-MM-DD
  * @param  string  $edate      String date format YYYY-MM-DD
  * @return array               Result array of object
  */
  public function getByDateRange($sdate,$edate){
    if (strlen($sdate)==10 && strlen($edate)==10) {
      $this->db->between("$this->table_alias.cdate", "'$sdate'", "'$edate 23:59:59'");
    }elseif(strlen($sdate)==10 && strlen($edate)!=10){
      $this->db->where_as("$this->table_alias.cdate", "'$sdate'", "AND", '<=');
    }elseif(strlen($sdate)!=10 && strlen($edate)==10){
      $this->db->where_as("$this->table_alias.cdate", "'$edate'", "AND", '>=');
    }
    return $this->db->get();
  }

  /**
  * Get blog post by publish date time
  * @param  string  $sdate      String date format YYYY-MM-DD
  * @param  string  $edate      String date format YYYY-MM-DD
  * @return array               Result array of object
  */
  public function getByDateTimeRange($sdate,$edate){
    if (strlen($sdate)==10 && strlen($edate)==10) {
      $this->db->between("$this->table_alias.pubdt", "('$sdate 00:00:00')", "('$edate 23:59:59')");
    }elseif(strlen($sdate)==10 && strlen($edate)!=10){
      $this->db->where_as("$this->table_alias.pubdt", "('$sdate 00:00:00')", "AND", '<=');
    }elseif(strlen($sdate)!=10 && strlen($edate)==10){
      $this->db->where_as("$this->table_alias.pubdt", "('$edate 23:59:59')", "AND", '>=');
    }
    return $this->db->get();
  }
}
