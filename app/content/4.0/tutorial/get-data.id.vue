<template>
              <h1 class="">Dapatkan Data</h1>
              <p>Get Data adalah contoh paling dasar untuk menggambarkan bagaimana framework mendapatkan data dari database.</p>
              <p>Get data adalah bagian dari metode CRUD, yang disebut Retrieve. CRUD adalah nama pendek dari Create Retrieve Update and Delete.</p>
              <p>Dalam tutorial ini Anda akan belajar tentang bagaimana:</p>
              <ul>
                <li>Mengatur database dengan membuat database dan mengimpor file SQL.</li>
                <li>Periksa koneksi dan konfigurasi dari framework.</li>
                <li>Buat model.</li>
                <li>Ubah controller dan view.</li>
              </ul>

              <h2>Prasyarat</h2>
              <p>Untuk hasil terbaik dari tutorial ini, Anda harus mengatur atau menginstal item berikut:</p>
              <ul>
                <li>Menjalankan Apache dan MySQL melalui XAMPP</li>
                <li>IDE atau Editor Teks sudah terinstall dan bisa digunakan</li>
                <li>Peramban / Browser seperti Chrome atau Firefox</li>
                <li><DocLink to="/4.0/tutorial/introduction/">Menyelesaikan tutorial pertama</DocLink></li>
              </ul>
              <p>Oke, mari kita mulai!</p>

              <h2>Siapkan database</h2>
              <p>Sebelum kita melanjutkan ke kode dengan Seme Framework, kita harus menyiapkan database untuk koneksi yang berfungsi antara Seme Framework dan Database.</p>

              <h3>Buat database menggunakan PhpMyAdmin</h3>
              <p>PhpMyAdmin adalah antarmuka manajemen basis data berbasis web. PhpMyAdmin sudah ada pada bawaan <a href="https://www.apachefriends.org/download.html" target="_blank">XAMPP</a>.</p>
              <p>PhpMyAdmin ini memungkinkan Anda untuk melakukan hampir semua hal ke database yang didukung MySQL atau MariaDB.</p>
              <p>Jika Anda telah menjalankan XAMPP, maka Anda dapat membuka <code>http://localhost/phpmyadmin/</code>.</p>
              <p>Anda harus membuat database, bernama <code>seme_framework</code>.</p>
              <img width="1086" height="694" alt="PMA DB Create" src="/img/tutorial/phpmyadmin-db-create.png" />

              <h3>Impor database contoh</h3>
              <p>Setelah membuat database, Anda harus mengimpor database.</p>
              <p>Kami telah menyimpan file sql pada direktori <code>sql</code>.</p>
              <p>Sebelum melanjutkan proses ekspor Anda harus memilih database <code>seme_framework</code> yang telah Anda buat sebelumnya.</p>
              <p>Navigasikan ke tab <code>export</code> dan pilih file <code>seme_framework.sql</code> didalam direktori <code>sql</code>.</p>
              <img width="1486" height="1260" alt="PMA DB Import" src="/img/tutorial/phpmyadmin-db-import.png" />
              <p>Setelah mengimpor SQL, Anda dapat melihat tabel baru yang sudah ditambahkan ke database.</p>
              <img width="1862" height="984" alt="PMA DB table List" src="/img/tutorial/phpmyadmin-db-tables.png" />

              <h2>Penysunan Kode (<em>Ngoding</em>)</h2>
              <p>Setelah setup database, saatnya untuk coding. Hal pertama yang harus kita periksa kembali adalah file konfigurasi yang terletak di <code>app/config/development.php</code>. Pastikan konfigurasi koneksi database berfungsi.</p>

              <h3>Buat Model</h3>
              <p>Model pada MVC framework digunakan untuk menjembatani framework dan tabel database. Dan kemudian jika kita telah memisahkan model, tingkat reusability meningkat karena model dapat digunakan berulang kali beberapa kali pada banyak controller.</p>

              <p>Mari kita buat file baru bernama <code>a_apikey_model.php</code> untuk tabel <b>a_apikey</b> didalam direktori <code>app/model/</code>, dan kemudian masukkan kode ini ke file Anda.</p>

              <CodeSnippet src="4.0/tutorial/get-data/1" />

              <h3>Edit File Controller</h3>
              <p>Dari tutorial pertama, kami telah membuat pengontrol yang terletak di dalam direktori <code>app/controller/home.php</code>. Untuk menyelesaikan tutorial ini, kita harus menambahkan dan merubah beberapa dengan kode-kode tertentu.</p>

              <p>Pertama, kita harus buka file <code>home.php</code> yang ada di dalam direktori <code>app/controller</code>. Setelah itu, kita harus mendapatkan data dan memasukkannya ke dalam variabel bernama <code>$data[&#x27;aakm&#x27;]</code>.</p>

              <CodeSnippet src="4.0/tutorial/get-data/2" />

              <h3>Edit View</h3>
              <p>Dari tutorial pertama, kami telah membuat tampilan yang terletak di <code>app/view/front/home/home.php</code>. Kemudian edit kode yang ada didalam file tersebut supaya bisa menampilkan data.</p>
              <p>Pertama, kita harus menelusuri array yang berisi dari variabel <code>$aakm</code> dan letakkan hasilnya dalam template html. Template html ini nantinya akan dibuat menjadi tampilan <a href="https://materializecss.com/cards.html" target="_blank">kartu / card dari MaterializeCSS</a>.</p>

              <CodeSnippet src="4.0/tutorial/get-data/3" />

              <h2>Hasil Akhir</h2>
              <p>Apabila kita buka alamat <code>http://localhost/seme_framework/</code> melalui browser, maka akan menampilkan seperti apa yang ada didalam screenshot dibawah ini. Apabila tampilannya sudah sama persis, maka tutorial ini sudah berhasil dikuasai.</p>
              <img width="888" height="782" alt="hasil akhir tutorial" src="/img/tutorial/chrome-crud-result.png" />

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/introduction/" class="btn">
            <i class="fa fa-chevron-left"></i>
              Tutorial: Introduction
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/basic-api/" class="btn">
              Tutorial: Basic API
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Tutorial: Get Data',
  description: 'Pelajari selengkapnya tentang obtaining data from model tutorial by melalui dokumentasi Seme Framework versi 4.0.0.'
}
</script>
