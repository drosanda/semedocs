$originally_int = 50;
//it will be assigned a string
$originally_int = '50';
//now $originally_int still holds 50 BUT as a string, no longer an INTEGER
$originally_int = 'Tia';
//now $originally_int holds the string 'Tia'
$originally_int = 0.170001;
//now $originally_int holds the float 0.170001
$originally_int = array();
//now $originally_int holds an empty array;
$originally_int = new stdClass();
//now $originally_int holds an empty object;
//the previous data is not overwritten
