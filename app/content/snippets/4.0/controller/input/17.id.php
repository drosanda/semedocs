<?php
class Home extends SENE_Controller{
  public function __construct(){
    parent::__construct();
  }
  public function index(){
    $nama = $this->input->get('nama'); // disesuaikan dengan tag input untuk atribut name="nama"
    $gender = $this->input->get('gender'); // disesuaikan dengan tag select untuk atribut name="gender"
    ...
  }
}
