$a = 'Hello';
$b = 'World';
$c = $a.$b;
// the value of $c is the String 'HelloWorld'
// there is no space

$c = $a.' '.$b;
// the value of $c is the String 'Hello World'

//concatenating strings without using 2 variables

$a = 'Hello';
$a = $a.' World';
// the value of $a is the String 'Hello World'

//or the short way

$a = 'Hello';
$a .= ' World';
// the value of $a is the String 'Hello World'
