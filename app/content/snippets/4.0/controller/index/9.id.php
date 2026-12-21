/**
* CONTOH BENAR
* -nama file:
*   faktur_pajak.php
* -nama kelas: Faktur_Pajak
*/

<?php class Faktur_Pajak extends SENE_Controller { .. }

/**
* CONTOH BENAR
* -nama file:
*   fakturpajak.php
* -nama kelas: FakturPajak
*/

<?php class FakturPajak extends SENE_Controller { .. }

/**
* CONTOH SALAH: ada spasi
* -nama file:
*   faktur pajak.php
* -nama kelas: Faktur_Pajak
*/

<?php class Faktur_Pajak extends SENE_Controller { .. }

/**
* CONTOH SALAH: diawali angka
* -nama file:
*   1faktur_pajak.php
* -nama kelas: 1Faktur_Pajak
*/

<?php class 1Faktur_Pajak extends SENE_Controller { .. }

/**
* CONTOH SALAH: nama kelas tidak identik, beda - dan _
* -nama file:
*   faktur-pajak.php
* -nama kelas: Faktur_Pajak
*/

<?php class 1Faktur_Pajak extends SENE_Controller { .. }

/**
* CONTOH SALAH: nama kelas dan nama file pakai -
* -nama file:
*   faktur-pajak.php
* -nama kelas: Faktur-Pajak
*/

<?php class 1Faktur-Pajak extends SENE_Controller { .. }

/**
* CONTOH SALAH: nama kelas pakai -
* -nama file:
*   faktur_pajak.php
* -nama kelas: Faktur-Pajak
*/

<?php class 1Faktur-Pajak extends SENE_Controller { .. }

/**
* CONTOH SALAH: isi kelas tidak ada kelas constructor
* -nama file:
*   faktur_pajak.php
* -nama kelas: Faktur_Pajak
*/

<?php class Faktur_Pajak extends SENE_Controller {
  public function index(){
    echo 'Thankyou for using Seme Framewrok';
  }
}

/**
* CONTOH SALAH: isi kelas tidak ada metode index
* -nama file:
*   faktur_pajak.php
* -nama kelas: Faktur_Pajak
*/

<?php class Faktur_Pajak extends SENE_Controller {
  public function __construct(){
    parent::__construct();
  }
}

/**
* CONTOH SALAH: isi kelas metode kelas konstruktor tidak lengkap
* -nama file:
*   faktur_pajak.php
* -nama kelas: Faktur_Pajak
*/

<?php class Faktur_Pajak extends SENE_Controller {
  public function __construct(){
  }
  public function index(){
    echo 'Thankyou for using Seme Framewrok';
  }
}
