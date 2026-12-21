<?php
class Very_Long_Class_Name {
  public $this_property;

  public function method1(){
    $this_variable = 'Hello';
    $this->this_property = $this_variable;
  }

  public function method2(){
    $this->this_property = $this_variable;
    //will cause an error,
    //because $this_variable only exists in
    //the scope of method1
  }
}

//can also be written as

public class Very_Long_Class_Name {
  public $property_1;
  public $property_2;

  public function method_name(){
    //php code here
  }
}
