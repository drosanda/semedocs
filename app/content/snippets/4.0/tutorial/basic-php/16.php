<?php
class Anggota extends SENE_Controller {
  ...
  //example of displaying object contents in a controller
  $members = new stdClass();
  $members->first = 'Sandi';
  $members->second = 'Ruli';
  $members->third = 'Iqbal';

  dd($members);
  ...
}
