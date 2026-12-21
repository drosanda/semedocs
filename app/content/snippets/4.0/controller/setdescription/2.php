<?php
class Blog extends SENE_Controller {
  public function __construct(){
    parent::__construct();
  }
  public function index(){
    ...
    $this->setDescription('This page explain about Seme Framework documentation');
    ...
  }
}
