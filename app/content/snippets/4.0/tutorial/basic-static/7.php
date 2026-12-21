<?php
class Home extends SENE_Controller {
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
}
