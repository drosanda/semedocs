class Blog_Model extends SENE_Model{
  public $table = 'blog';
  public $table_alias = 'b';
  
  public function __construct(){
       parent::__construct();
  }
  public function countByCategory(){
    $this->db->select_as("COUNT(*)",'total',0);
    $this->db->select_as("category",'category',0);
    $this->db->from($this->table,$this->table_alias);
    $this->db->group_by("category");
    return $this->db->get();
  }
}
