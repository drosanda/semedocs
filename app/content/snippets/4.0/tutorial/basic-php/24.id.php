// Contoh Logika Percabangan lebih dari satu kondisi
$status_transaksi = 'berhasil';
$penjual_aktif = 1;
if($status_transaksi == 'berhasil' && $penjual_aktif == 1){
  echo 'Status Transaksi: Berhasil';
}elseif($status_transaksi == 'berhasil' && $penjual_aktif == 0){
  echo 'Status Transaksi: Berhasil, tapi penjual tidak aktif. Uang akan dikembalikan dalam 2x24 jam';
}elseif($status_transaksi == 'gagal' && $penjual_aktif == 1){
  echo 'Status Transaksi: Gagal';
}elseif($status_transaksi == 'gagal' && $penjual_aktif == 0){
  echo 'Status Transaksi: Gagal';
}else{
  echo 'Status Transaksi: Tidak diketahui';
}
