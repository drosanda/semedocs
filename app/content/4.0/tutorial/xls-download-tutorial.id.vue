<template>
  <h1 class="">Membuat CRUD dan Download XLS</h1>
  <p>
    Download XLS merupakan fitur yang digunakan untuk mengunduh file dengan ekstensi <strong>.xls</strong> atau sering disebut dengan file spreadsheet (Excel).
    Pembuatan fitur ini diharapkan dapat memudahkan user dalam pengambilan data yang sudah diolah dalam bentuk excel.
  </p>

  <h2>Membuat Controller</h2>
  <p>
    Sebagai contoh Kita akan membuat xls untuk data pengiriman barang. Pertama, buat file baru di dalam 
    <code>app/controller/laporan/pengiriman.php</code> untuk membuat Controller xls data pengiriman barang.
    Kemudian, tuliskan kode ini didalam file <code>pengiriman.php</code> dan simpan.
    Pastikan Anda menyimpan kode di dalam file yang sesuai dengan kebutuhan Anda, tidak perlu sama dengan contoh yang diberikan.
  </p>
  <CodeSnippet src="4.0/tutorial/xls-download-tutorial/1" />

  <h2>Membuat Model</h2>
  <p>
    Sekarang Kita akan membuat model untuk mengelola data dari bentuk kode program menjadi data yang bisa di ekspor ke dalam bentuk file excel. 
    Selain itu, pembuatan kode model ini juga bertujuan untuk membuat dan mengatur relasi tabel sesuai dengan kebutuhan data yang diperlukan untuk diolah.
    Buat file di dalam <code>app/model/d_kirim_model.php</code>. Kemudian, tuliskan kode ini didalam file <code>d_kirim_model.php</code> dan simpan.
    Pastikan Anda menyimpan kode di dalam file yang sesuai dengan kebutuhan Anda, tidak perlu sama dengan contoh yang diberikan.
  </p>
  <CodeSnippet src="4.0/tutorial/xls-download-tutorial/2" />

  <h2>Membuat View</h2>
  <p>
    Terakhir, Kita akan membuat view yang digunakan untuk menampilkan tampilan (UI) ke pengguna. Dalam Kode kali ini, view akan dibuat
    untuk menampilkan data rentang tanggal, sehingga pengguna bisa mendownload data sesuai dengan tanggal yang diperlukan.
    Buat file di dalam <code>app/view/laporan/pengiriman/home.php</code>. Kemudian, tuliskan kode ini didalam file <code>home.php</code> dan simpan.
    Pastikan Anda menyimpan kode di dalam file yang sesuai dengan kebutuhan Anda, tidak perlu sama dengan contoh yang diberikan.
  </p>
  <CodeSnippet src="4.0/tutorial/xls-download-tutorial/3" />

  <p>
    Kemudian, buat file di dalam <code>app/view/laporan/pengiriman/home_bottom.php</code> untuk menyimpan kode Javascript. 
    Kode ini digunakan untuk membuat halaman web menjadi lebih interaktif dan dinamis. Tuliskan kode didalam file <code>home_bottom.php</code> dan simpan.
    Pastikan Anda menyimpan kode di dalam file yang sesuai dengan kebutuhan Anda, tidak perlu sama dengan contoh yang diberikan.
  </p>
  <CodeSnippet src="4.0/tutorial/xls-download-tutorial/4" />

  <p>
    Mari Kita lihat hasil akhir dari pembuatan download XLS ini melalui google chrome atau firefox. 
    Apakah sama dengan hasil <i>screenshot</i> dibawah ini.
  </p>
  <div class="" style="padding: 7%;">
    <img width="1372" height="675" src="/img/tutorial/download-xls.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
  </div>
</template>

<script>
export const meta = {
  title: 'Tutorial Download XLS',
  description: 'Tutorial membuat download XLS.',
  name: 'Seme Framework 4 Tutorial'
}
</script>
