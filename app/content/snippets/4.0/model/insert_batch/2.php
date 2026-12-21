class Blog_Model extends SENE_Model{
  public $table = 'blog';
  public $table_alias = 'b';

  public function __construct(){
    parent::__construct();
  }
  ...
  public function inserts($dis){
    $this->db->insert_batch($ths->table,$dis);
  }
  ...
}
