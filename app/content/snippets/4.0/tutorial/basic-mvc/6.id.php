<?php
class Home extends SENE_Controller {
  public function index(){
    $this->load('d_blog_model');
    // ini memanggil metode load dari SENE_Controller
    // tanpa harus ngoding lagi
  }
}
