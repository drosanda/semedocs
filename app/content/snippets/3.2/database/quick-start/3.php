class Name_Table_Model extends SENE_Model{
  var $tbl = 'name_tabel';
  var $tbl_as = 'nt';
  public function __construct(){
    parent::__construct();
    $this->db->from($this->tbl,$this->tbl_as);
  }
  //execute your method below
  public function set($data){
    //data is array key value pair
    //which is key the fieldname of table
    //which is value the value of field
    $res=$this->db->insert($this->tbl,$data);
    if($res){
      return $this->db->lastId();
    }else{
      return 0;
    }
  }
  public function setRawSQL($name,$birth_date){
    $sql = 'INSERT INTO table_name(id,name,birth_date)
    VALUES(NULL,'.$this->db->esc($name).','.$this->db->esc($birth_date).')';
    $res = $this->db->exec($sql);
    if($res){
      return $this->db->lastId();
    }else{
      return 0;
    }
  }
}
