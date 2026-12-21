<?php
class A extends SENE_Controller {
  public function __construct(){
    parent::__construct();
  }
  public function index(){
    echo '<h1>Product A</h1>';
    echo '<p>Product A is perfect for the rainy season</p>';
    echo '<p style="text-decoration: line-through">Price IDR 150.000</p>';
    echo '<p>Price IDR 125.000</p>';
    echo '<br>';
    echo 'Back to <a href="'.base_url().'produk">Products</a>';
  }
}
