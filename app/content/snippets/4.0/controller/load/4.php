<?php
class Blog extends \SENE_Controller {
  public function __construct(){
    parent::__construct();
    $this->load('api/hello_model');
  }
  public function index(){
    //executing the hello_model object
    print_r($this->hello_model->get());
    die();
  }
}
