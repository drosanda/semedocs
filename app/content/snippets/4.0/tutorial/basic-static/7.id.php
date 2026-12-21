<?php
class Home extends SENE_Controller {
  public function __construct(){
    parent::__construct();
  }
  public function index(){
    echo 'Halaman Produk';
    echo '<br>';
    echo 'ke <a href="'.base_url().'produk/a/">Produk A</a><br>';
    echo 'ke <a href="'.base_url().'produk/b/">Produk B</a><br>';
    echo 'Kembali ke <a href="'.base_url().'">Halaman Utama</a>';
  }
}
