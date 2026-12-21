<?php
class Home extends SENE_Controller {
  ...
  //contoh menampilkan isi array dalam controller
  $anggota = array();
  $anggota['pertama'] = 'Sandi';
  $anggota['kedua'] = 'Ruli';
  $anggota['ketiga'] = 'Iqbal';
  $anggota[] = 'Tami';
  $anggota[] = 'Tia';
  $anggota[] = 'Daeng';
  $anggota[] = 'Vanny';

  // karena ketika pengisian dicampur
  // maka menentukan kunci array akan menjadi membingungkan
  // untuk itu, ada fungsi DD ini
  dd($anggota);
  ...
}
