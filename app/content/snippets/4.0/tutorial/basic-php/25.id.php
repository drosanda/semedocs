// contoh sederhana
$anggota = array();
$anggota['pertama'] = 'Sandi';
$anggota['kedua'] = 'Ruli';
$anggota['ketiga'] = 'Iqbal';

foreach($anggota as $a){
  echo $a;
  // akan menampilkan semua isi dari nilai array anggota
  // tanpa harus mengetahui kunci arraynya
}

//kemudian $anggota bertambah
$anggota['keempat'] = 'Tia';
$anggota['kelima'] = 'Tami';

//ketika di foreach lagi
foreach($anggota as $a){
  echo $a;
  // akan menampilkan semua isi dari nilai array anggota
  // ditambah nilai yang baru akan muncul
  // tanpa harus merubah kode foreach
}

//kemudian $anggota bertambah dengan kunci array otomatis
$anggota[] = 'Daeng';
$anggota[] = 'Vanny';

//ketika di foreach lagi
foreach($anggota as $a){
  echo $a;
  // akan menampilkan semua isi dari nilai array anggota
  // ditambah nilai yang baru dengan kunci array otomatis
  // tanpa harus merubah kode foreach
}
