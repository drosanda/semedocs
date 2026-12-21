class Blog_Model extends SENE_Model{
  public $table = 'blog';
  public $table_alias = 'b';
  public function __construct(){
       parent::__construct();
  }
  public function update($id,$du){
    $this->db->where("id",$id);
    $this->db->update($ths->table,$du);
  }
}
