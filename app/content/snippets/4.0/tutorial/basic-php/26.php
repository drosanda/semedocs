// simple example
$members = array();
$members[] = 'Sandi';
$members[] = 'Ruli';
$members[] = 'Iqbal';

//because there are 3 members, the for loop goes up to 3.
for($i=0;$i<3;$i++){
  echo $members[$i];
  // will display all array contents
  // which are accessed through their array keys
}

//then $members grows
$members[] = 'Tia';
$members[] = 'Tami';

//when we use for again,
// we must count the number of array keys
for($i=0;$i<5;$i++){
  echo $members[$i];
  // will display all array contents
  // which are accessed through their array keys
}

//then $members grows with manual array keys
$members['sixth'] = 'Daeng';
$members['seventh'] = 'Vanny';

//when we use for again
// we must count the number of array keys
for($i=0;$i<5;$i++){
  echo $members[$i];
  // will display all array contents
  // which are accessed through their array keys
  // but it will fail, because the 6th and 7th
  // members have non-integer indexes
}
//so foreach is easier, right
