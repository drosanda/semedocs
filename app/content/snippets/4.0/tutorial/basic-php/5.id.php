$pariabel_gelobal = 'Dunia';
function percobaan(){
  $pariabel_lokal = 'Halo '.$pariabel_gelobal;
  //$pariabel_lokal akan berisi 'Halo Dunia'
  //karena $pariabel_gelobal akan tersedia secara global
  //jadi bisa dipanggil kedalam fungsi
}
// sementara apabila kita mencoba untuk
// memanggil nilai $pariabel_lokal
// dengan cara
echo $pariabel_lokal;
// akan menimbulkan error
// karena $pariabel_lokal hanya ada dalam badan fungsi
