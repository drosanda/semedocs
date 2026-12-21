<?php
class Home extends SENE_Controller{
  public $public_variable = 'Yi-Ha!'
  public $__underWear = 'My Private Things'

  public function __construct(){
    parent::__construct();
  }
  private function __processFile(){
    return true;
  }
  public function index(){
    echo 'not found'
  }
}
