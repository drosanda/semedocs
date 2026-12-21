<?php
class Blog extends \SENE_Controller {
  public function __construct(){
    parent::__construct();
    $this->load('api/hello_model','h');
  }
  public function index(){
    //menjalankan metode get dari hello_model
    print_r($this->h->get());
    die();
  }
}
