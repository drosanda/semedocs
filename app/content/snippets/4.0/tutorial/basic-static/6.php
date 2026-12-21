<?php
class Produk extends SENE_Controller {
  public function __construct(){
    parent::__construct();
  }
  public function index(){
    echo 'Product Page';
    echo '<br>';
    echo 'go to <a href="'.base_url().'produk/a/">Product A</a><br>';
    echo 'go to <a href="'.base_url().'produk/b/">Product B</a><br>';
    echo 'Back to <a href="'.base_url().'">Home Page</a>';
  }
  public function a(){
    echo '<h1>Product A</h1>';
    echo '<p>Product A is perfect for the rainy season</p>';
    echo '<p style="text-decoration: line-through">Price IDR 150.000</p>';
    echo '<p>Price IDR 125.000</p>';
    echo '<br>';
    echo 'Back to <a href="'.base_url().'produk">Products</a>';
  }
  public function b(){
    echo '<h1>Product B</h1>';
    echo '<p>Product B is perfect for the summer season</p>';
    echo '<p>Price IDR 150.000</p>';
    echo '<br>';
    echo 'Back to <a href="'.base_url().'produk">Products</a>';
  }
}
