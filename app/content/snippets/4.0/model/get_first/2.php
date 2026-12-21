class D_Blog_Model extends SENE_Model{
  public $table = 'blog';
  public $table_alias = 'b';

  public function __construct(){
    parent::__construct();
  }
  public function getBySlug($slug){
    $this->db->from($this->table,$this->table_alias);
    $this->db->where("slug", $this->db->esc($slug));
    return $this->db->get_first();
  }
  ...
}
