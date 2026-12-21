<?php
class Blog extends SENE_Controller {
  public function __construct(){
    parent::__construct();
  }
  public function index(){
    $this->setTitle('Blog home');
    $this->putThemeContent("blog/home",$data);
    $this->putJsContent('blog/home_bottom',$data);
    $this->loadLayout('col-1',$data);
    $this->render();
  }
}
