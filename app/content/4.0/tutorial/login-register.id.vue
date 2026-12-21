<template>
              <h1 class="">Membuat Halaman Login dan Register</h1>
              <p>
                Pada tutorial kali ini akan dibahas pembuatan login, register beserta proses dan juga database-nya.
              </p>

              <h2>Sebelum Memulai</h2>
              <p>
                Pastikan anda sudah menjalankan MySQL dan juga telah membuat database dengan nama <code>seme_framework</code>.
                Kemudian pastikan <DocLink to="/4.0/configuration/db-connection" target="_blank">pengaturan koneksi database <i class="fa fa-window-restore"></i></DocLink> Seme Framework sudah benar mengarah ke nama database tersebut.
              </p>

              <h2>Import Database</h2>
              <p>
                Pertama-tama kita akan membuat tabel baru untuk penyimpanan data <b>user</b>.
                Data user pada tutorial kali ini akan disimpan dalam sebuah tabel bernama <code>b_user</code>.
                Pastikan database sudah dibuat sebelumnya dan juga sudah terpilih.
                Kemudian <i>Copy paste</i> kode SQL dibawah ini dan jalankan di <b>PhpMyAdmin</b> atau <b>MySQL</b> <i>query</i>-nya langsung untuk membuat tabel secara otomatis.
              </p>
              <CodeSnippet src="4.0/tutorial/login-register/1" />

              <h2>Membuat Model untuk tabel <code>b_user</code></h2>
              <p>
                Setelah mengimport tabel <code>b_user</code> kedalam database, sekarang saatnya membuat model untuk tabel <code>b_user</code>.
                Caranya buat file baru di <code>app/model/b_user_model.php</code>, kemudian <i>copy paste</i> kode dibawah ini dan simpan perubahan pada file tersebut.
              </p>
              <CodeSnippet src="4.0/tutorial/login-register/2" />


              <h2>Membuat Metode <i>Flash Message</i> pada Core Controller</h2>
              <p>
                <b>Flash message</b> merupakan suatu pesan yang dibuat oleh sistem dan akan dimunculkan ketika sistem selesai menjalankan proses tertentu.
                Contoh seperti setelah login gagal, ataupun setelah register gagal supaya user dapat mengetahui kesalahannya ada dimana.
                Supaya flash message ini tersedia pada setiap controller yang ada didalam sistem yang kita buat, maka kita akan membuat sebuah <DocLink to="/4.0/core/controller" target="_blank">Core Controller<i class="fa fa-window-restore"></i></DocLink> dan menambahkan metode untuk flash message.
              </p>
              <p>
                Langkah pertamanya adalah buat file baru didalam <code>app/core/ji_controller.php</code>,
                kemudian <i>copy paste</i> kode dibawah ini kedalam file tersebut dan simpan perubahannya.
              </p>
              <CodeSnippet src="4.0/tutorial/login-register/3" />

              <h3>Panggil Core Controller: ji_controller.php ke dalam Seme Framework</h3>
              <p>
                Setelah kita membuat core controller ji_controller.php, langkah selanjutnya adalah ubah pengaturan Seme Framework pada bagian core untuk memanggil file core ji_controller.php.
                Caranya, buka file pengaturan Seme Framework <code>app/config/development.php</code> kemudian cari bagian <code>$core_prefix</code> dan ubah file tersebut sesuai dengan kode dibawah ini.
              </p>
              <CodeSnippet src="4.0/tutorial/login-register/4" />

              <h3>Ubah semua <code>extends</code> pada Kelas Controller dari SENE_Controller menjadi JI_Controller</h3>
              <p>
                Setelah menetapkan pengaturan kelas core, selanjutnya adalah merubah semua kelas controller pada bagian <code>extends SENE_Controller</code> menjadi <code>JI_Controller</code>.
                Berikut ini adalah contoh ilustrasinya pada file <code>app/controller/home.php</code>.
              </p>
              <p>Dari:</p>
              <CodeSnippet src="4.0/tutorial/login-register/5" />
              <p>Menjadi:</p>
              <CodeSnippet src="4.0/tutorial/login-register/6" />

              <h2>Membuat View Register</h2>
              <p>
                Kemudian sekarang kita akan membuat view untuk halaman register.
                Halaman register ini telah dilengkapi dengan Flash Message untuk menampilkan pesan kesalahan ketika gagal melakukan pendaftaran.
                Selain itu, pada view ini juga akan diterapkan pengamanan inputan user dengan menambahkan atribut yang sesuai pada setiap input yang ada didalam form-nya.
                Untuk membuat view register ini caranya yaitu buat file baru di <code>app/view/front/register/home.php</code>,
                kemudian <i>copy paste</i> kode dibawah ini kedalam file tersebut dan simpan perubahan filenya.
              </p>
              <CodeSnippet src="4.0/tutorial/login-register/7" />

              <h2>Membuat Controller Register dan Prosesnya</h2>
              <p>
                Pada controller register ini kita akan membuat 2 proses utama yaitu menampilkan halaman register dari view yang telah kita buat sebelumnya dan proses pendaftaran.
                Sebelumnya pada controller ini, file model <code>b_user_model.php</code> akan dipanggil melalui metode <DocLink to="/4.0/controller/load" target="_blank">load <i class="fa fa-window-restore"></i></DocLink> pada constructor controller ini supaya controller memiliki kemampuan untuk menyimpan data kedalam tabel <code>b_user</code>.
              </p>
              <p>
                Sementara untuk validasi proses pendaftaran / register, pada controller ini akan dibuatkan metode <code>proses</code> yang berguna untuk memproses hasil <i>submit form</i> data yang dikirim dari view untuk disimpan kedalam database.
                Kemudian pada controller ini juga akan diterapkan beberapa validasi inputan beserta pesan kesalahannya apabila terjadi error.
              </p>
              <p>
                Untuk membuat controller register ini caranya yaitu buat file baru di <code>app/controller/register.php</code>,
                kemudian <i>copy paste</i> kode dibawah ini kedalam file tersebut dan simpan perubahan filenya.
              </p>
              <CodeSnippet src="4.0/tutorial/login-register/8" />

              <h2>Membuat View Login</h2>
              <p>
                Sama seperti pada halaman register, view login juga sudah ada validasi dan flash message-nya.
                Untuk membuat view login ini caranya yaitu buat file baru di <code>app/view/front/login/home.php</code>,
                kemudian <i>copy paste</i> kode dibawah ini kedalam file tersebut dan simpan perubahan filenya.
              </p>
              <CodeSnippet src="4.0/tutorial/login-register/9" />

              <h2>Membuat Controller Login dan Prosesnya</h2>
              <p>
                Pada controller login ini kita akan membuat 2 proses utama yaitu menampilkan halaman login dan proses login yang usernya diambil dari table <code>b_user</code>.
                Untuk membuat controller login ini caranya yaitu buat file baru di <code>app/controller/login.php</code>,
                lalu <i>copy paste</i> kode dibawah ini kedalam file tersebut dan simpan perubahan filenya.
              </p>
              <CodeSnippet src="4.0/tutorial/login-register/10" />

              <h2>Membuat Controller Dashboard</h2>
              <p>
                Pada halaman dashboard ini akan digunakan untuk menguji sesi sudah login atau belum sehingga pada halaman ini ditambahkan validasi untuk mengecek user sudah login atau belum.
                Pertama-tama buat file baru di <code>app/controller/dashboard.php</code>, lalu copy paste kode dibawah ini kedalam file tersebut dan simpan perubahan filenya.
              </p>
              <CodeSnippet src="4.0/tutorial/login-register/11" />

              <h2>Membuat View Dashboard</h2>
              <p>
                Sekarang kita akan membuat view untuk halaman dashboard,
                buat file baru di <code>app/view/front/dashboard/home.php</code>,
                kemudian <i>copy paste</i> kode dibawah ini kedalam file tersebut dan simpan perubahan filenya.
              </p>
              <CodeSnippet src="4.0/tutorial/login-register/12" />

              <h2>Menambahkan Menu Login, Register dan Validasi Session pada Navigation</h2>
              <p>
                Pada tutorial sebelumnya dalam <DocLink to="/4.0/tutorial/navigation" target="_blank">pembuatan Navigation <i class="fa fa-window-restore"></i></DocLink>,
                sekarang akan ditambahkan menu login dan register serta validasinya supaya hanya muncul ketika belum login dan tidak tampil ketika sudah login.
                Buka file <code>app/view/front/page/html/navbar.php</code> kemudian ganti isi filenya seperti kode dibawah ini dan simpan perubahan pada filenya.
              </p>
              <CodeSnippet src="4.0/tutorial/login-register/13" />

              <h2>Controller untuk logout</h2>
              <p>
                Untuk menghapus session yang digunakan setelah login berhasil, kita perlu fungsi logout untuk menghapus session tersebut.
                Caranya adalah buat file baru di <code>app/controller/logout.php</code> kemudian <i>copy paste</i> kode dibawah ini dan simpan perubahannya.
              </p>
              <CodeSnippet src="4.0/tutorial/login-register/14" />

              <h2>Selesai...!</h2>
              <p>
                Untuk mencoba hasil dari tutorial ini, buka alamat <code>http://localhost/seme_framework</code> pada browser.
                Apabila ada yang tidak sesuai tampilannya, coba periksa lagi atau buat issue di github Seme Framework.
              </p>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/navigation" class="btn">
              <i class="fa fa-chevron-left"></i>
              Tutorial: Navigation
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/send-email" class="btn">
              Tutorial: Kirim Email
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Membuat Login dan Register',
  description: 'Mari kita pelajari tutorial pembuatan halam login dan register di Seme Framework 4',
  name: 'Seme Framework 4 Tutorial'
}
</script>
