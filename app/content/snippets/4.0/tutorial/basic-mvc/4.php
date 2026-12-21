<?php
class SENE_Controller {
  .
  .
  .
  public function load($model_file_name){
    if(file_exists(SEMEROOT.'app/model/'.$model_file_name.'.php')){
      require_once SEMEROOT.'app/model/'.$model_file_name.'.php';
    }else{
      trigger_error('could not find require_once library '.$item.'');
    }
  }
  .
  .
  .
}
