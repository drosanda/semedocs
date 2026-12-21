<?php
class Home extends SENE_Controller {
  public function __construct(){
    parent::__construct();
  }
  public function index(){
    echo 'Halaman utama';
    echo '<br>';
    echo 'Menuju ke halaman <a href="'.base_url().'produk">produk</a>';
  }
}
