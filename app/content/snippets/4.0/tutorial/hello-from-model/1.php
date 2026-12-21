<?php
class Hello_Model extends SENE_Model
{
  public function __construct()
  {
    parent::__construct();
  }
  public function get()
  {
    return 'Hello World, from model';
  }
}
