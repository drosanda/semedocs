$global_variable = 'World';
function experiment(){
  $local_variable = 'Hello '.$global_variable;
  //$local_variable will contain 'Hello World'
  //because $global_variable is available globally
  //so it can be called inside the function
}
// meanwhile if we try to
// call the value of $local_variable
// like this
echo $local_variable;
// it will cause an error
// because $local_variable only exists inside the function body
