class D_Blog_Model extends SENE_Model{
  var $tbl = 'blog';
  var $tbl_as = 'b';

  public function __construct(){
    parent::__construct();
  }
  public function getBySlug($slug){
    $this->db->from($this->tbl,$this->tbl_as);
    $this->db->where("slug", $this->db->esc($slug));
    return $this->db->get_first();
  }
  ...
}
