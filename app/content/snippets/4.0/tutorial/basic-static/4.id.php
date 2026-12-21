<?php
class Produk extends SENE_Controller {
  public function __construct(){
    parent::__construct();
  }
  public function index(){
    echo 'Halaman Produk';
    echo '<br>';
    echo 'Produk A <br>';
    echo 'Produk B <br>';
    echo 'Kembali ke <a href="'.base_url().'">Halaman Utama</a>';
  }
}
