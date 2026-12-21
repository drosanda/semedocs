<?php
class Blog extends SENE_Controller {
  public function __construct(){
    parent::__construct();
  }
  public function index(){
    ...
    $this->setTitle('Blog home');
    ...
  }
  public function detail($id){
    ...
    $this->setTitle('Blog Detail...');
    ...
  }
}
