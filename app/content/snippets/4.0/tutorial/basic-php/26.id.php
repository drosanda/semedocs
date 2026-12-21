// contoh sederhana
$anggota = array();
$anggota[] = 'Sandi';
$anggota[] = 'Ruli';
$anggota[] = 'Iqbal';

//karena anggotanya ada 3, maka for nya maksimal 3.
for($i=0;$i<3;$i++){
  echo $anggota[$i];
  // akan menampilkan semua isi array
  // yang dipanggil melalui kunci arraynya
}

//kemudian $anggota bertambah
$anggota[] = 'Tia';
$anggota[] = 'Tami';

//ketika di for lagi,
// harus dihitung jml array kuncinya
for($i=0;$i<5;$i++){
  echo $anggota[$i];
  // akan menampilkan semua isi array
  // yang dipanggil melalui kunci arraynya
}

//kemudian $anggota bertambah dengan kunci array manual
$anggota['keenam'] = 'Daeng';
$anggota['ketujuh'] = 'Vanny';

//ketika di for lagi
// harus dihitung jml array kuncinya
for($i=0;$i<5;$i++){
  echo $anggota[$i];
  // akan menampilkan semua isi array
  // yang dipanggil melalui kunci arraynya
  // tapi akan error, karena $anggota ke-6
  // dan ke-7 index nya bukan integer
}
//jadi lebih mudah pakai foreach kan
