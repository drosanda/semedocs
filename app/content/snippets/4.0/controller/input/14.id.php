<?php
class Home extends SENE_Controller{
  public function __construct(){
    parent::__construct();
  }
  public function index(){
    $nama = $this->input->post('nama'); // disesuaikan dengan tag input untuk atribut name="nama"
    $gender = $this->input->post('gender'); // disesuaikan dengan tag select untuk atribut name="gender"
    ...
  }
}
