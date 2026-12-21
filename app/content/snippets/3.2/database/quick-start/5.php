class Name_Table_Model extends SENE_Model{
  var $tbl = 'name_tabel';
  var $tbl_as = 'nt';
  public function __construct(){
    parent::__construct();
    $this->db->from($this->tbl,$this->tbl_as);
  }
  //execute your method below
  public function update($id){
    //data is array key value pair
    //which is key the fieldname of table
    //which is value the value of field
    $this->db->where('id',$id);
    return $this->db->delete($this->tbl);
  }
  public function updateRawSQL($id){
    $sql = 'DELETE table_name WHERE id = '.$this->db->esc($id);
    return $this->db->exec($sql);
  }
}
