<?php
class Home extends SENE_Controller {
  public function __construct(){
    parent::__construct();
  }
  public function index(){
    echo 'Home page';
    echo '<br>';
    echo 'Go to the <a href="'.base_url().'produk">products</a> page';
  }
}
