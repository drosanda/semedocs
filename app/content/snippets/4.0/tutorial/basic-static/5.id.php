<?php
class Home extends SENE_Controller {
  public function __construct(){
    parent::__construct();
  }
  public function index(){
    echo '<h1>Halaman utama</h1>';
    echo '<p>Selamat datang di Toko Kamu</p>';
    echo '<br>';
    echo 'Lihat <a href="'.base_url().'produk">Produk</a>';
  }
}
