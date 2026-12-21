<?php
class Blog extends SENE_Controller{
  public function __construct(){
    parent::__construct();
    $this->load('blog_model','bm'); #class scope model
  }
  public function index(){
    $di = array();
    $di['id'] = 1;
    $di['title'] = "Seme Blog!";
    $di['content'] = "Hello, welcome to Seme Blog";
    $di['date_publish'] = "NOW()";
    $res = $this->bm->insert($di); //call the method on the model
    if($res){
      echo 'Success';
    }else{
      echo 'failed';
    }
  }
}
