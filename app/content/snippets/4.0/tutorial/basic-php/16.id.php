<?php
class Anggota extends SENE_Controller {
  ...
  //contoh menampilkan isi object dalam controller
  $anggota = new stdClass();
  $anggota->pertama = 'Sandi';
  $anggota->kedua = 'Ruli';
  $anggota->ketiga = 'Iqbal';

  dd($anggota);
  ...
}
