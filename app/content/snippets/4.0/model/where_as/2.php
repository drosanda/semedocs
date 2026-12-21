class Blog_Model extends SENE_Model{
  public $table = 'd_order';
  public $table_alias = 'dor';
  public $table2 = 'b_user';
  public $table2_alias = 'bu';
  public function __construct(){
    parent::__construct();
    $this->db->from($this->table,$this->table_alias);
  }
  public function getNow($id){
    $this->db->select("$this->table2_alias.fname",'fname',0);
    $this->db->select("$this->table_alias.date_order",'date_order',0);
    $this->db->join($this->table2,$this->table2_alias,'id',$this->table_alias,'b_user_id','');
    $this->db->where_as("DATE($this->table_alias.date_order)","CURRENT_DATE()","AND","=",0,0);
    return $this->db->get();
  }
  public function getYesterday($b_user_id){
    $this->db->select("$this->table_alias.*, $this-table_alias.status_text",'status_text',0);
    $this->db->select("$this->table2_alias.fname",'fname',0);
    $this->db->select("$this->table2_alias.email",'email',0);
    $this->db->where_as("$this->table_alias.status_text",$this->db->esc("order_invoice"),"AND","=",0,0);
    $this->db->where_as("DATE(date_order)","DATE_SUB(CURRENT_DATE(), INTERVAL 1 DAY)","AND","=",0,0);
    return $this->db->get();
  }
}
