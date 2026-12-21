<?php
class Blog extends SENE_Controller {
  public function __construct(){
    parent::__construct();
    $this->lib('seme_email','eml','inc');
  }
  public function index(){
    //executing the hello_model object
    $eml = new Seme_Email();
    $eml->from('daeng@example.com');
    ....
  }
}
