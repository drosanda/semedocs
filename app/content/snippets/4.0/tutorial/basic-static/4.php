<?php
class Produk extends SENE_Controller {
  public function __construct(){
    parent::__construct();
  }
  public function index(){
    echo 'Product Page';
    echo '<br>';
    echo 'Product A <br>';
    echo 'Product B <br>';
    echo 'Back to <a href="'.base_url().'">Home Page</a>';
  }
}
