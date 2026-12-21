<?php
class Produk extends SENE_Controller {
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
  public function a(){
    echo '<h1>Produk A</h1>';
    echo '<p>Produk A cocok untuk dipakai di musim hujan</p>';
    echo '<p style="text-decoration: line-through">Harga IDR 150.000</p>';
    echo '<p>Harga IDR 125.000</p>';
    echo '<br>';
    echo 'Kembali ke <a href="'.base_url().'produk">Produk</a>';
  }
  public function b(){
    echo '<h1>Produk B</h1>';
    echo '<p>Produk B cocok untuk dipakai di musim panas</p>';
    echo '<p>Harga IDR 150.000</p>';
    echo '<br>';
    echo 'Kembali ke <a href="'.base_url().'produk">Produk</a>';
  }
}
