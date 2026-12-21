// contoh sederhana
$anggota = array();
$anggota[] = 'Sandi';
$anggota[] = 'Ruli';
$anggota[] = 'Iqbal';

foreach($anggota as $kunci=>$nilai){
  //cara echo nya
  echo anggota[$kunci];
  // akan menampilkan semua isi dari nilai array anggota
  // tanpa harus mengetahui kunci arraynya
}

//kemudian $anggota bertambah dengan kunci array manual
$anggota['keenam'] = 'Daeng';
$anggota['ketujuh'] = 'Vanny';

//ketika di foreach lagi
foreach($anggota as $kunci=>$nilai){
  echo anggota[$kunci=>$nilai];
  // akan menampilkan semua isi dari nilai array anggota
  // tanpa harus mengetahui kunci arraynya
  // array key bukan integer pun tidak akan menimbulkan error
  // jadi pakai foreach lebih mudah
}
