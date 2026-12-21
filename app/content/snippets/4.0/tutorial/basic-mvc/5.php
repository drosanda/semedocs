<?php
class Home extends SENE_Controller {
  public function index(){
    $this->load('d_blog_model');
    // this calls the load method of SENE_Controller
    // without having to code it again
  }
}
