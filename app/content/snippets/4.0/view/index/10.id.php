<?php
class Home extends SENE_Controller{
  public function __construct(){
    parent::__construct();
  }
  public function index(){
    $data = array();
    $data['nama'] = 'James';
    $this->view('template2', $data);
  }
}
