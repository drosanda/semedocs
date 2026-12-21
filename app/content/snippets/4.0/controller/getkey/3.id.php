<?php
class Login extends SENE_Controller {
  public function __construct(){
    parent::__construct();
    $this->setTheme('front');
    $this->load('front/b_user_model','bum');
  }
  public function index(){
    //ambil data dari session yang ada sekarang
    //dengan memanggil metode getKey()
    $data = $this->getKey();
    //isi dari getkey() adalah object,
    //maka pengambilan datanya dengan -> (notasi panah)
    //di dalam getkey ini telah di tambahkan object user
    //dan object user ini berisikan id apabila sudah login
    //jadi untuk pengecekannya bisa menggunakan kode dibawah ini
    if(isset($data->user->id)){
      //sudah login
      $this->status = 303;
      $this->message = 'Sudah login, silakan refresh halaman';
      $this->__json_out($data);
      die();
    }
    .
    .
    .
  }
}
