class Blog_Model extends SENE_Model{
  public $table = 'blog';
  public $table_alias = 'b';
  
  public function __construct(){
       parent::__construct();
  }
  public function getList($id){
    $this->db->select("id");
    $this->db->select("title");
    $this->db->select("content");
    $this->db->from($this->table,$this->table_alias);
    return $this->db->get();
  }
  public function getListArray(){
    $this->db->select("id");
    $this->db->select("title");
    $this->db->select("content");
    $this->db->from($this->table,$this->table_alias);
    return $this->db->get('array');
  }
  public function getListDebugQuery($id){
    $this->db->select("id");
    $this->db->select("title");
    $this->db->select("content");
    $this->db->from($this->table,$this->table_alias);
    return $this->db->get('array',1);
  }
}
