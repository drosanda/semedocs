class D_Blog_Model extends SENE_Model{
  public $table = 'blog';
  public $table_alias = 'b';

  public function __construct(){
    parent::__construct();
  }
  ...
  public function getSearch($keyword){
    $this->db->from($this->table,$this->table_alias);
    $this->db->where("title", ($keyword), "OR", "%like%", 1, 0);
    $this->db->where("content", ($keyword), "AND", "%like%", 0, 1);
    $this->db->where("is_published", $this->db->esc(1));
    return $this->db->get();
  }
  ...
}
