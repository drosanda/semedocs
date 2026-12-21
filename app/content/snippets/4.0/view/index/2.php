<?php
class Home extends SENE_Controller{
  public function __construct(){
    parent::__construct();
  }
  public function index(){
    $this->view('template'); //means loaded app/view/template.php file
    $this->render(); //this function allow to show view to browser
  }
}
