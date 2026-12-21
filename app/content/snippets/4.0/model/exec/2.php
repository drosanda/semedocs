class C_Produk_Model extends SENE_Model {
  public $table = 'c_produk';
  public $table_alias = 'cp';

  public function __construct(){
    parent::__construct();
    $this->db->from($this->table,$this->table_alias);
  }
  ...
  public function unpublishOldProduct($id){
    $sql = 'UPDATE '.$this->table.' SET is_published = 0 WHERE DATE(date_created) < DATE("2019-01-01")';
    return $this->db->exec($sql);
  }
  ...
}
