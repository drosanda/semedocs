<?php
class Home extends SENE_Controller {
  public function __construct(){
    parent::__construct();
  }
  public function index(){
    echo '<h1>Home page</h1>';
    echo '<p>Welcome to Your Shop</p>';
    echo '<br>';
    echo 'See <a href="'.base_url().'produk">Products</a>';
  }
}
