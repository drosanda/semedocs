class Blog_Model extends SENE_Model{
  public $table = 'd_order';
  public $table_alias = 'dor';
  public $table2 = 'b_user';
  public $table2_alias = 'bu';
  public function __construct(){
    parent::__construct();
    $this->db->from($this->table,$this->table_alias);
  }
  public function Ids($ids){
    $this->db->select("$this->table_alias.*, $this-table_alias.status_text",'status_text',0);
    $this->db->select("$this->table2_alias.fname",'fname',0);
    $this->db->select("$this->table2_alias.email",'email',0);
    $this->db->where_in("$this->table_alias.id", $ids);
    return $this->db->get();
  }
}
