<?php
class Apikey extends JI_Controller {
  public function __construct(){
    parent::__construct();
    $this->load("api_mobile/a_apikey_model","aakm");
  }
  public function index(){
    $this->status = 200;
    $this->message = 'Success';
    $data = array();
    $this->__json_out($data);
  }
}
