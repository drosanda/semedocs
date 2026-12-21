<?php
class Home extends SENE_Controller {
  ...
  //example of displaying array contents in a controller
  $members = array();
  $members['first'] = 'Sandi';
  $members['second'] = 'Ruli';
  $members['third'] = 'Iqbal';
  $members[] = 'Tami';
  $members[] = 'Tia';
  $members[] = 'Daeng';
  $members[] = 'Vanny';

  // because the assignments are mixed
  // figuring out the array keys becomes confusing
  // that is why the DD function exists
  dd($members);
  ...
}
