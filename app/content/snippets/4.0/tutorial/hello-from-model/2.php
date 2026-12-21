<?php
class Home extends SENE_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load("hello_model", "h");
  }
  public function index()
  {
    echo $this->h->get();
  }
}
