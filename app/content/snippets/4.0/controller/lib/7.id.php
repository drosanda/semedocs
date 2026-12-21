<?php
class Order extends SENE_Controller {
  public function __construct(){
    parent::__construct();
    $this->lib('conumtext');
  }
  ...
  public function submit(){
    //executing the seme_email object
    $this->lib('conumtext');
    $token = $this->conumtext->genRand($type = 'str', $min = 7, $max = 15);
    ....
  }
}
