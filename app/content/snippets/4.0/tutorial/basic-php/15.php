//example of reading a value from an object
$members = new stdClass();
$members->first = 'Sandi';
$members->second = 'Ruli';
$members->third = 'Iqbal';

// we will try to display the value 'Iqbal'
// the value 'Iqbal' is stored under the key 'third'
// so
echo $members->third;
// this will display Iqbal on the screen
