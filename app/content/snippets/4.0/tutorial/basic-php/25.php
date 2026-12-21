// simple example
$members = array();
$members['first'] = 'Sandi';
$members['second'] = 'Ruli';
$members['third'] = 'Iqbal';

foreach($members as $m){
  echo $m;
  // will display all values of the members array
  // without having to know the array keys
}

//then $members grows
$members['fourth'] = 'Tia';
$members['fifth'] = 'Tami';

//when we foreach again
foreach($members as $m){
  echo $m;
  // will display all values of the members array
  // plus the new values
  // without having to change the foreach code
}

//then $members grows with automatic array keys
$members[] = 'Daeng';
$members[] = 'Vanny';

//when we foreach again
foreach($members as $m){
  echo $m;
  // will display all values of the members array
  // plus the new values with automatic array keys
  // without having to change the foreach code
}
