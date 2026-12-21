class D_Sales_Model extends SENE_Model{
  public $table = 'd_sales';
  public $table_alias = 'dsl';
  public $table2 = 'b_seller';
  public $table2_alias = 'bs';

  public function __construct(){
    parent::__construct();
    $this->db->from($this->table,$this->table_alias);
  }
  private function __joinTable2(){
    $composites = array();
    $composites[] = $this->db->composite_create("$this->table_alias.nation_code","=","$this->table_alias.nation_code");
    $composites[] = $this->db->composite_create("$this->table_alias.b_seller_id","=","$this->table_alias.id");
    return $composites;
  }
  public function getByOrderId($id){
    $this->db->join_composite($this->table2,$this->table2_alias,$this->__joinTable2(),"inner");
    $this->db->where_as("$this->table_alias.id",$this->db->esc($id));
    return $this->db->get_first();
  }
}
