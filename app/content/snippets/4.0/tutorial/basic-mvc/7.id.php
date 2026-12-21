<?php
class B_User_Model extends SENE_Model {
  public $nama_tabel = 'b_user';

  public function tambah_data(){
    $data_baru = array('nama'=>'Sandi','Kelas'=>'2c');
    return $this->db->insert(
    $this->nama_tabel,
    $data_baru
    );
  }
}
