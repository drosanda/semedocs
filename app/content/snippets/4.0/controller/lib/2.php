<?php
class Blog extends SENE_Controller {
  public function __construct(){
    parent::__construct();
    $this->lib('seme_email');
  }
  public function index(){
    //executing the seme_email object
    $this->seme_email->from('daeng@example.com')
    ....
  }
}
