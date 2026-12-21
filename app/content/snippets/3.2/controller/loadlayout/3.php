<?php
class Blog extends SENE_Controller {
  public function __construct(){
    parent::__construct();
    $this->setTheme('front');
  }
  public function index(){
    $data = array();
    $data['example'] = 'this is example';
    $this->setTitle('Blog home');
    $this->putThemeContent("blog/home",$data);
    $this->putJsContent('blog/home_bottom',$data);
    $this->loadLayout('col-1',$data);
    $this->render();
  }
}
