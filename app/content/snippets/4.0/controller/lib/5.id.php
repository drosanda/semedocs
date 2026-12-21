<?php
class Blog extends SENE_Controller {
  public function __construct(){
    parent::__construct();
  }
  public function index(){
    ...
    // memanggil library Seme_Email
    $this->lib('seme_email');
    //cukup dengan 1 baris saja,
    // Seme Framework akan membuatkan properti baru
    // pada kelas ini yaitu $seme_email
    // untuk pemanggilanya bisa lihat kode dibawah ini
    $this->seme_email->from('daeng@example.com');
    ....
  }
  ...

  public function coba2(){
    ...
    // memanggil library Seme_Email
    $this->lib('seme_log');
    //cukup dengan 1 baris saja,
    // Seme Framework akan membuatkan properti baru
    // pada kelas ini yaitu $seme_log
    // untuk pemanggilanya bisa lihat kode dibawah ini
    $this->log->write('haloo');
    ....
  }
}
