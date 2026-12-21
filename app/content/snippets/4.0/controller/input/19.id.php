<?php
class Login extends SENE_Controller{
  public function __construct(){
    parent::__construct();
  }
  ...
  public function proses(){
    $username = $this->input->get('username'); // didapatkan dari parameter URL username
    $password = $this->input->get('password'); // didapatkan dari parameter URL password
    ...
  }
}
