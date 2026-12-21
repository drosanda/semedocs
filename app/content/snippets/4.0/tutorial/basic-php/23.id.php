// Contoh Logika percabangan Majemuk
$status_transaksi = 'berhasil';
if($status_transaksi == 'berhasil'){
  echo 'Status Transaksi: Berhasil';
}elseif($status_transaksi == 'gagal'){
  echo 'Status Transaksi: Gagal';
}else{
  echo 'Status Transaksi: Tidak diketahui';
}

//kodingan diatas dapat dibaca sebagai berikut:
// ada variabel $status_transaksi berisi nilai STRING 'berhasil';
// Apakah variabel $status_transaksi sama dengan STRING 'berhasil' ?
// jika benar jalankan perintah echo 'Status Transaksi: Berhasil';
// Apakah variabel $status_transaksi sama dengan STRING 'gagal' ?
// jika benar jalankan perintah echo 'Status Transaksi: Gagal';
// lainnya (jika tidak memenuhi kriteria if maupun if else)
// jalankan echo 'Status Transaksi: Tidak diketahui';
