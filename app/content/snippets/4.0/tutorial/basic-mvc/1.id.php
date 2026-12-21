<?php
class Nama_Kelas_Panjang_Sekali {
  public $ini_properti;

  public function metode1(){
    $ini_variabel = 'Hello';
    $this->ini_properti = $ini_variabel;
  }

  public function metode2(){
    $this->ini_properti = $ini_variabel;
    //akan menimbulkan error,
    //karena $ini_variabel hanya ada dalam
    //ruang lingkup metode1
  }
}

//dapat ditulis juga sama dengan

public class Nama_Kelas_Panjang_Sekali {
  public $properti_ke1;
  public $properti_ke2;

  public function nama_metode(){
    //isi kode php
  }
}
