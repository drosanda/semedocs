<?php
class B extends SENE_Controller {
  public function __construct(){
    parent::__construct();
  }
  public function index(){
    echo '<h1>Product B</h1>';
    echo '<p>Product B is perfect for the summer season</p>';
    echo '<p>Price IDR 150.000</p>';
    echo '<br>';
    echo 'Back to <a href="'.base_url().'produk">Products</a>';
  }
}
