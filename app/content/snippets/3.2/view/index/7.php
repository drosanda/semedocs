<?php
class Home extends SENE_Controller{
  public function __construct(){
  parent::__construct();
    $this->setTheme('front'); //means load default for view app/view/front
  }
  private function __getMembers(){
    $members = array();
    $members[] = 'Daeng';
    $members[] = 'Andi';
    $members[] = 'Reza';
    return $members;
  }
  public function index(){
    $data = array();
    $data['title'] = 'EyeShield21 Yi Ha!';
    $data['content'] = 'This content are from controller, our member is:';
    $data['members'] = $this->__getMembers(); //obtained data from private function
    $this->putThemeContent('home/home',$data); //pass $data to view
    $this->loadLayout('col-1',$data); //must executed before render
    $this->render(); //this function allow to show view to browser
  }
}
