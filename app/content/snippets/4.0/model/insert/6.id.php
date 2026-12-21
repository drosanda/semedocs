<?php
class Blog extends SENE_Controller{
  public function __construct(){
    parent::__construct();
    $this->load('blog_model','bm'); #class scope model
  }
  public function index(){
    $di = array();
    $di['id'] = 1;
    $di['title'] = "This is new title of this blog!";
    $di['content'] = "This is new title of this blog!";
    $res = $this->bm->insert($di); //call the method on the model
    if($res){
      echo 'Success';
    }else{
      echo 'failed';
    }
  }
}
