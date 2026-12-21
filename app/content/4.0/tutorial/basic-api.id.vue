<template>
              <h1 class="">Dasar-dasar Pembuatan Application Programming Interface (API)</h1>
              <p>Application Programming Interface (API) biasanya dibangun oleh pengembang untuk menjembatani frontend dan backend.</p>
              <p>Seme Framework memiliki fungsionalitas yang dapat mendukung untuk membangun API.</p>
              <p>Dalam tutorial ini Anda akan belajar tentang bagaimana:</p>
              <ul>
                <li>Mempersiapkan hasil keluaran berupa JSON dengan menggunakan library SEME_JSON.</li>
                <li>Membuat file Core controller supaya pembuatan kode yang berulang bisa dikurangi.</li>
                <li>Mengumpulkan dan memasukkan data formulir dan permintaan URI.</li>
                <li>Lakukan proses Create, Retrieve, Update and Delete (CRUD) ke database.</li>
                <li>Pengujian hasil dari pembuatan API</li>
              </ul>

              <h2>Prasyarat</h2>
              <p>Untuk hasil terbaik dari tutorial ini, Anda harus mengatur atau menginstal item berikut:</p>
              <ul>
                <li>Menjalankan Apache dan MySQL melalui XAMPP</li>
                <li>IDE atau Editor Teks sudah terinstall dan bisa digunakan</li>
                <li>Peramban / Browser seperti Chrome atau Firefox</li>
                <li>Download dan Install <a href="https://www.postman.com/downloads/" target="_blank">Postman <i class="fa fa-external-link"></i></a> untuk melakukan pengujian API</li>
                <li><DocLink to="/4.0/tutorial/introduction/">Menyelesaikan tutorial pertama</DocLink></li>
                <li><DocLink to="/4.0/tutorial/get-data/">Menyelesaikan tutorial kedua</DocLink></li>
              </ul>
              <p>Jika sudah yakin, mari kita mulai!</p>

              <h2>Struktur file dan direktori</h2>
              <p>Sebelum kita melanjutkan ke tahap coding, kita harus belajar tentang direktori dan struktur hasil api yang kita gunakan untuk membangun API.</p>

              <h3>Struktur Direktori</h3>
              <p>Berikut adalah struktur yang harus kita ketahui dan digunakan.</p>

              <CodeSnippet src="4.0/tutorial/basic-api/1" />

              <p>Kita harus memisahkan controller dan model juga untuk menghindari kesalahan dengan menambahkan direktori baru ke model dan controller.</p>

              <h3>Struktur respons API </h3>
              <p>Ada banyak format standar untuk struktur respons API, tetapi kami menggunakan struktur API paling dasar pada tutorial ini.</p>

              <CodeSnippet src="4.0/tutorial/basic-api/2" />

              <div class="message is-info">
                <div class="message-body">
                  <p>Saat membuat API, kita tidak membutuhkan view, karena hasil API atau tampilan akan diproses langsung melalui kelas controller.</p>
                </div>
              </div>

              <h2>Fase Pengkodean (<em>Ngoding</em>)</h2>
              <p>Setelah memahami strukturnya, saatnya mengimplementasikan kode-kode tersebut.</p>

              <h3>Menentukan Respon atau hasil keluaran API</h3>
              <p>Pertama-tama kita harus membuat respons API default untuk menguji fungsionalitas dasar dan struktur hasil api dasar.</p>
              <p>Buat direktori baru bernama <code>api</code> di dalam <code>app/controller/</code>.</p>
              <p>Kemudian setelah itu dalam direktori baru tadi buat file baru bernama <code>home.php</code>.</p>

              <CodeSnippet src="4.0/tutorial/basic-api/3" />
              <p>Kelas controller yang berisi kode ini merupakan kelas yang disusun dengan kode dasar untuk pembuatan API.</p>
              <p>Untuk menguji fungsionalitasnya, cukup buka <code>http://localhost/seme_framework/api/</code> melalui browser dan akan menghasilkan respon <code>not found</code> dengan <code>status 404</code>.</p>

              <h3>Membuat kelas Model</h3>
              <p>Kita harus membuat model untuk berkomunikasi antara PHP Server dan Database server.</p>
              <p>Buat direktori baru bernama <code>api</code> di dalam <code>app/model/</code>. Kemudian buat file baru bernama <code>a_apikey_model.php</code> di dalam direktori baru tersebut.</p>
              <p>Dalam model kita harus menambahkan beberapa metode seperti <strong>insert</strong>, <strong>update</strong>, <strong>delete</strong>, <strong>get by id</strong>, <strong>get all data</strong>, dan metode lainnya.</p>

              <CodeSnippet src="4.0/tutorial/basic-api/4" />

              <h3>Membuat kelas Controller</h3>
              <p>Setelah membuat kelas model, sekarang kita akan mencoba membuat kelas controller. Kelas controller ini nantinya akan digunakan untuk mengeksekusi CRUD.</p>

              <div class="message is-info">
                <div class="message-body">
                  <p><strong>Tentang CRUD</strong></p>
                  <p>CRUD merupakan istilah untuk Create, Retrieve, Update, Delete. Biasanya diartikan sebagai proses dasar dalam penarikan / penampilan data, penghapusan data, perubahan data ataupun penghapusan data.</p>
                  <p>CRUD juga biasanya digunakan sebagai fungsi dasar dalam pengoperasian aplikasi atau pembuatan aplikasi.</p>
                </div>
              </div>

              <CodeSnippet src="4.0/tutorial/basic-api/5" />

              <h2>Menguji hasil pembuatan API</h2>
              <p>Setelah menyelesaikan kode, kita dapat menguji kode dengan menggunakan Postman. Apabila anda sudah memiliki kemapuan berlebih, bisa juga dicoba dengan menggunakan runner test sendiri ataupun aplikasi testing API lainnya.</p>

              <div class="message is-info">
                <div class="message-body">
                  <p>Seme Framework telah mendukung pembuatan test runner sendiri untuk menguji API.</p>
                </div>
              </div>

              <h3>Menguji API untuk List Data</h3>
              <p>Untuk menguji daftar kunci api, Anda dapat membuka url langsung di browser Anda untuk <code>http://localhost/seme_framework/api/apikey/</code>.</p>
              <p>Tapi, untuk fungsi lain anda harus mengujinya dengan menggunakan runner atau postman.</p>
              <p>Berikut adalah beberapa contoh untuk menguji API melalui Postman.</p>

              <h4>Create (Menambahkan Data)</h4>
              <p>Untuk menambahkan data dengan menggunakan postman, dapat dilihat dari screenshot dibawah ini.</p>
              <img width="1682" height="1166" alt="postman create" src="/img/tutorial/basic-api/postman-create.png" />

              <h4>Edit (Perubahan data)</h4>
              <p>Untuk melakukan perubahan data dengan menggunakan postman, dapat dilihat dari screenshot dibawah ini.</p>
              <img width="1340" height="1116" alt="postman edit" src="/img/tutorial/basic-api/postman-edit.png" />

              <h4>Delete (Menghapus data)</h4>
              <p>Untuk melakukan penghapus data dengan menggunakan postman, dapat dilihat dari screenshot dibawah ini.</p>
              <img width="1336" height="1106" alt="postman delete" src="/img/tutorial/basic-api/postman-delete.png" />

              <p>Selamat, tutorial dasar API sudah selesai.</p>
              <p>Jika Anda menghadapi masalah, jangan ragu untuk membuat  <a href="https://github.com/drosanda/seme-framework/issues/new" target="_blank">issue di Github Seme Framework</a> atau menghubungi saya secara langsung.</p>
              <hr>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/get-data/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Tutorial: Get Data
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/uri_routing/" class="btn">
              Uri Routing
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Pembuatan API Dasar',
  description: 'Pelajari selengkapnya tentang creating API by using melalui dokumentasi Seme Framework versi 4.0.0.',
  name: 'Seme Framework 4 Tutorial'
}
</script>
