class C_Produk_Model extends SENE_Model {
  public $table = 'c_produk';
  public $table_alias = 'cp';

  public function __construct(){
    parent::__construct();
    $this->db->from($this->table,$this->table_alias);
  }
  ...
  public function getLatePublish($id){
    $sql = 'SELECT `title`, `pubdt` AS 'datePublished'
    FROM '.$this->table.' '.$this->table_alias.'
    WHERE is_published = 1
    ORDER BY cdate DESC
    LIMIT 0,1;';
    return $this->db->query($sql);
  }
  ...
}
