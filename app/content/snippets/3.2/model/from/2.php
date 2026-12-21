class Blog_Model extends SENE_Model{
  var $tbl = 'blog';
  var $tbl_as = 'b';
  public function __construct(){
    parent::__construct();
  }
  public function countList(){
    $this->db->from($this->tbl,$this->tbl_as);
    return $this->db->get();
  }
}
