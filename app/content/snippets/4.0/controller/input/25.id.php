...
// mengeksekusi metode __uploadImage()
$sc = $this->__uploadImage("foto",$id,"1");
// variabel $sc berisikan objek
// jika tidak berisikan objek, maka proses penanganan upload file gagal

// validasi bahwa $sc ini berisi objek, untuk menghindari ketika validasi error
if(!is_object($sc)) $sc = new stdClass();

// validasi bahwa $sc berisikan objek $status, untuk menghindari ketika validasi error
if(!isset($sc->status)) $sc->status=0;

// validasi bahwa $sc berisikan objek $message, untuk menghindari ketika validasi error
if(!isset($sc->message)) $sc->message='no response from upload processor';

//validasi terakhir error tidaknya
if($sc->status == 200){
  //berhasil diupload
  ....
}else{
  //gagal diupload
  ....
}
...
