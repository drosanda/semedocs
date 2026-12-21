<?php
class Blog extends SENE_Controller {
  public function __construct(){
    parent::__construct();
    $this->lib('seme_email','eml');
  }
  public function index(){
    //executing the hello_model object
    $this->eml->from('daeng@example.com')
    ....
  }
}
