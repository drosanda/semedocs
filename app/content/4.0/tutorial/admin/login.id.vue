<template>
              <h1 class="">Membuat Halaman Login untuk Admin</h1>
              <p>
                Pada tutorial kali ini akan dibahas pembuatan login untuk admin. 
                Kurang lebih contoh tampilan jadinya seperti ini.
              </p>

              <div class="" style="padding: 7%;">
                <img width="1155" height="818" src="/img/tutorial/admin/login-admin-example.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
              </div>
              <p>
                Untuk membuatnya, kita akan melalui tahapan-tahapan sebagai berikut:
              </p>
              <ol>
                <li>Setup JI Model dan JI Controller</li>
                <li>Pembuatan table a_pengguna dan sample isinya</li>
                <li>Pembuatan concern dan model a_pengguna</li>
                <li>Pembuatan controller login dan logout</li>
                <li>Pembuatan view login</li>
                <li>Penambahan validasi &#x22;sudah login&#x22; pada controller</li>
              </ol>
              <p>
                Kemudian untuk struktur filenya seperti ini:
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/1" />

              <h2 id="part1">Setup JI Model dan JI Controller</h2>
              <p>
                JI Controller dan JI Model digunakan sebagai class helper untuk fungsi-fungsi yang akan tersedia secara umum baik pada controller maupun model.
                Sekarang kita akan merubah pengaturan terlebih dahulu, supaya seme framework memanggil JI_Model dan JI_Controller.
                Edit file <code>app/config/development.php</code> kemudian ganti pada bagian <code>core_prefix</code> menjadi seperti dibawah ini
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/2" />

              <p>
                Masih di file <code>app/config/development.php</code> lompati ke akhir file, kemudian tambahkan code dibawah ini ini:
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/3" />

              <p>
                Kemudian setelah itu kita akan buat file baru di <code>app/core/ji_controller.php</code>, isikan seperti code dibawah ini.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/4" />

              <p>
                Selanjutnya adalah file <code>app/core/ji_model.php</code>, buatlah dan isi seperti code dibawah ini.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/5" />

              <h2 id="part2">Pembuatan table a_pengguna dan sample isinya</h2>
              <p>
                Pertama-tama kita akan membuat tabel baru untuk penyimpanan data <b>pengguna admin</b>.
                Data user pada tutorial kali ini akan disimpan dalam sebuah tabel bernama <code>a_pengguna</code>.
                Pastikan database sudah dibuat sebelumnya dan juga sudah terpilih.
                Kemudian <i>Copy paste</i> kode SQL dibawah ini dan jalankan di <b>PhpMyAdmin</b> atau <b>MySQL</b> <i>query</i>-nya langsung untuk membuat tabel secara otomatis.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/6" />

              <p>
                Kemudian setelah itu, kita akan masukan 1 sample akun admin dengan username <code>mimind</code> dan passwordnya itu adalah <code>admin123*</code>.
                Kemudian <i>Copy paste</i> kode SQL dibawah ini dan jalankan di <b>PhpMyAdmin</b> atau <b>MySQL</b> <i>query</i>-nya langsung untuk menambahkan user admin baru.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/7" />

              <div class="message is-danger">
                  <div class="message-body">
                    <p>
                      Menggunakan enkripsi password dengan MD5 sudah sangat familiar dan menjadi kurang aman, 
                      karena sudah banyak library yang bisa membalikan kode MD5 menjadi string originalnya.
                      Pada tutorial ini MD5 digunakan hanya untuk meng-enkripsi secara sederhana saja,
                      supaya password tidak bisa langsung terbaca isinya.
                    </p>
                  </div>
              </div>
              <div class="message is-success">
                  <div class="message-body">
                    <p>
                      Nanti, kita akan coba <em>upgrade</em> metode enkripsi MD5 menjadi yang lebih baik pada tutorial selanjutnya.
                    </p>
                  </div>
              </div>

              <h2 id="part3">Pembuatan concern dan model <code>a_pengguna</code></h2>
              <p>
                Setelah mengimport tabel <code>a_pengguna</code> kedalam database, sekarang saatnya membuat <code>concern class</code> untuk tabel <code>a_pengguna</code>.
                Caranya buat file baru di <code>app/model/a_pengguna_concern.php</code>, kemudian <i>copy paste</i> kode dibawah ini dan simpan perubahan pada file tersebut.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/8" />
              <p>
                Kemudian sekarang membuat model untuk ruang lingkup admin saja. Ini berarti model file yang ini hanya akan dipakai dibawah <code>controller/admin/</code> saja.
                Hal ini dilakukan supaya kode dapat dimaintenance dengan mudah apabila nanti ada perubahan.
                Selanjutnya kita akan buat file baru di <code>app/model/admin/a_pengguna_model.php</code>, kemudian <i>copy paste</i> kode dibawah ini dan simpan perubahan pada file tersebut.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/9" />

              <h2>Membuat View dan Controller untuk halaman Login</h2>
              <p>
                Sekarang kita akan bikin view untuk tampilan login beserta controllernya (login &amp; logout).
                Pertama-tama kita akan buat dulu layout view untuk login.
                Buatlah file baru di <code>app/view/admin/page/login.php</code>, isikan seperti code dibawah ini.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/10" />

              <div class="message is-info">
                <div class="message-body">
                  <p>
                    Alasan membuat layout baru adalah supaya wrapper HTML untuk login
                    memiliki desain yang berbeda dengan tampilan admin.
                  </p>
                </div>
              </div>

              <p>
                Kemudian sekarang kita akan buat form login.
                Buatlah file baru di <code>app/view/admin/login/home.php</code>,
                <em>copy</em> <em>paste</em> isinya dengan kode dibawah ini.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/11" />

              <p>
                Kemudian buat lagi file baru di <code>app/view/admin/login/home_bottom.php</code>, biarkan kosong saja file tersebut.
              </p>

              <div class="message is-info">
                <div class="message-body">
                  <p>
                    File <code>app/view/admin/login/home_bottom.php</code> nanti akan kita gunakan untuk menyimpan kode JavaScript,
                    untuk membuat login dengan metode Ajax.
                  </p>
                </div>
              </div>

              <p>
                Sekarang kita akan beralih ke controller, pertama-tama buat file controller untuk logout terlebih dahulu di <code>app/controller/admin/logout.php</code>.
                Kemudian <em>copy</em> <em>paste</em> kode dibawah ini.
              </p>

              <CodeSnippet src="4.0/tutorial/admin/login/12" />

              <p>
                Setelah itu kita akan membuat controller untuk login. Pada controller kali ini, ada 2 fungsi utama yaitu menampilkan form login (halaman login).
                Dan yang kedua, adalah untuk memproses input yang dikirim dari form login.
                Untuk menampilkan form login ada di method <code>index</code>, sementara untuk proses login ada di <code>authorization</code>.
                Sekarang kita akan buat file baru di <code>app/controller/admin/login.php</code>, kemudian <em>copy</em> <em>paste</em> kode dibawah ini.
              </p>

              <CodeSnippet src="4.0/tutorial/admin/login/13" />

              <h2>Penambahan validasi sudah login pada controller</h2>
              <p>
                Pada file <code>app/controler/admin/home.php</code> ada beberapa code yang akan diubah.
                Pertama perubaha pada extends class, dari asalnya SENE_Controller menjadi JI_Controller.
                Kemudian setelah itu, menambahkan validasi apabila admin belum login.
                Mari kita lihat code dibawah ini, kemudian sesuaikanlah kodenya seperti dibawah ini.
              </p>

              <CodeSnippet src="4.0/tutorial/admin/login/14" />
              <div class="message is-info">
                <div class="message-body">
                  <p>
                    Pada class controller ini kita sudah <code>extends</code> dari <code>JI_Controller</code> tidak seperti
                    pada tutorial sebelumnya masih menggunakan class default dari Seme Framework.
                  </p>
                </div>
              </div>

              <h2>Selesai...!</h2>
              <p>
                Untuk mencoba hasil dari tutorial ini, buka alamat <code>http://localhost/seme_framework/admin/home</code> pada browser.
                Harusnya akan muncul halaman login.
              </p>

              <div class="" style="padding: 7%;">
                <img width="1155" height="818" src="/img/tutorial/admin/login-admin-example.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
              </div>

              <p>
                Kemudian setelah itu, masukan username: <code>mimind</code>, dan password: <code>admin123*</code>. Jika berhasil harusnya masuk ke halaman admin sample.
              </p>

              <div class="" style="padding: 7%;">
                <img width="1372" height="675" src="/img/tutorial/admin/intro-1-end.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
              </div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/admin/introduction/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Intro: Admin
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/admin/perusahaan-master-data" class="btn">
              Tutorial: Modul Master Data Perusahaan
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Login di Halaman Admin',
  description: 'Tutorial kali ini membuat login untuk halaman admin di Seme Framework 4',
  name: 'Seme Framework 4 Tutorial'
}
</script>
