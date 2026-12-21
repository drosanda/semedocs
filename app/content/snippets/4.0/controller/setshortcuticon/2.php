<?php
class Blog extends SENE_Controller {
  public function __construct(){
    parent::__construct();
  }
  public function index(){
    ...
    $this->setShortcutIcon('favicon.png');
    ...
  }
}
