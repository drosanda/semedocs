// simple example
$members = array();
$members[] = 'Sandi';
$members[] = 'Ruli';
$members[] = 'Iqbal';

foreach($members as $key=>$value){
  //how to echo it
  echo members[$key];
  // will display all values of the members array
  // without having to know the array keys
}

//then $members grows with manual array keys
$members['sixth'] = 'Daeng';
$members['seventh'] = 'Vanny';

//when we foreach again
foreach($members as $key=>$value){
  echo members[$key=>$value];
  // will display all values of the members array
  // without having to know the array keys
  // a non-integer array key will not cause an error either
  // so using foreach is easier
}
