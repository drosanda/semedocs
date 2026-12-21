//contoh pemanggilan nilai dalam object
$anggota = new stdClass();
$anggota->pertama = 'Sandi';
$anggota->kedua = 'Ruli';
$anggota->ketiga = 'Iqbal';

// kita akan mencoba menampilkan nilai yang berisi 'Iqbal'
// nilai 'Iqbal' ada didalam kunci 'ketiga'
// jadi
echo $anggota->ketiga;
// ini akan menampilkan Iqbal di layar
