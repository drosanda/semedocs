class C_Produk_Model extends SENE_Model {
  var $tbl = 'c_produk';
  var $tbl_as = 'cp';

  public function __construct(){
    parent::__construct();
    $this->db->from($this->tbl,$this->tbl_as);
  }
  ...
  public function unpublishOldProduct($id){
    $sql = 'UPDATE '.$this->tbl.' SET is_published = 0 WHERE DATE(date_created) < DATE("2019-01-01")';
    return $this->db->exec($sql);
  }
  ...
}
