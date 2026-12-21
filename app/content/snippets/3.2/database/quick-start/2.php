class Name_Table_Model extends SENE_Model{
  var $tbl = 'name_tabel';
  var $tbl_as = 'nt';
  public function __construct(){
    parent::__construct();
    $this->db->from($this->tbl,$this->tbl_as);
  }
  //execute your method below
  public function get(){
    //because from and select automatically executed on constructor
    return $this->db->get();
  }
  public function getRawSQL(){
    $sql = 'SELECT * FROM table_name WHERE 1';
    return $this->db->query($sql);
  }
}
