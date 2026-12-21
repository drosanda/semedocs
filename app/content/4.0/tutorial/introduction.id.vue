<template>
              <h1 class="">Perkenalan penggunaan Seme Framework 4</h1>
              <p>
                Sebelum memulai tutorial, Anda harus melakukan apa yang dijelaskan pada <DocLink to="/4.0/requirements/" target="_blank">halaman persyaratan <i class="fa fa-window-restore"></i></DocLink> terlebih dahulu.
                Tujuan dari tutorial ini adalah, bagaimana berinteraksi dengan View dan Controller. Interaksi model akan dibahas pada tutorial berikutnya.
              </p>

              <hr>
              <p><b>Baiklah kita mulai!</b></p>
              <hr>

              <h2 id="part1">Hello World!</h2>
              <p>
                Hello World sering digunakan untuk menggambarkan sintaks dasar dari suatu bahasa pemrograman.
                Tetapi pada Seme Framework, Hello World Hello World digunakan untuk memeriksa tujuan dasar MVC.
              </p>

              <h3>Penyesuaian konfigurasi</h3>
              <p>
                Asumsikan Seme Framework telah di instal sesuai dengan halaman <DocLink to="/4.0/downloads/" target="_blank">Download &amp; Install <i class="fa fa-window-restore"></i></DocLink>.
                Setelah itu, jalankan XAMPP dan buka <code>http://localhost/seme_framework</code> melalui google chrome atau firefox.
              </p>

              <h3>Controller</h3>
              <p>
                Seme framework memiliki default controller yang bernama <code>home.php</code> dengan nama kelas yang sama yaitu <code>Home</code>.
                Pertama, buka file yang terletak di <code>app/controller/home.php</code>.
                Apabila tidak ada file atau direktori tersebut, buatlah terlebih dahulu.
              </p>
              <CodeSnippet src="4.0/tutorial/introduction/1" />

              <p>Kemudian buka alamat <code>http://localhost/seme_framework</code>, itu seharusnya sudah memunculkan Hello World! langsung dari kelas home.php controller.</p>
              <img width="774" height="262" alt="Hello World" src="/img/hello-world.png" />

              <p>
                Jika tampilannya sudah sesuai seperti yang ada digambar, berarti tutorial hello world pertama telah selesai.
                Sekarang kita akan melanjutkan tutorial Hello World bagian kedua.
              </p>
              <hr>

              <h2 id="part2">Hello World bagian 2</h2>
              <p>
                Pada hello world bagian kedua, kita akan mencoba untuk mengimplementasikan Hello World melalui sebuah tema tampilan.
                Kita akan mulai membuat view, kemudian tema, lalu menyesuaikan controller supaya dapat memanggil tema yang sudah dibuat.
              </p>

              <h3>View</h3>
              <p>Pada tutorial ini kita akan mempelajari cara merender tampilan dengan tema dan meneruskan data dari controller ke tampilan yang dilewatkan oleh controller.</p>

              <div class="message is-success">
                <div class="message-body">
                  <p>Tutorial ini menggunakan bootstrap versi 3 setelah sebelumnya menggunakan <a href="https://materializecss.com/" target="_blank">materializeCSS <i class="fa fa-external-link"></i></a> sebagai library CSS-nya.</p>
                </div>
              </div>
              <h4>Membuat tema: <u>front</u>.</h4>
              <p>Sebelum memulai, kita harus memahami struktur direktori tema.</p>

              <CodeSnippet src="4.0/tutorial/introduction/2" />

              <p>Periksa direktori <code>app/view/front/</code> apabila belum ada, silakan buat direktori tersebut.</p>
              <p>Periksa direktori <code>app/view/front/layout/</code> apabila belum ada, silakan buat direktori tersebut.</p>
              <p>Periksa direktori <code>app/view/front/layout/partials/</code> apabila belum ada, silakan buat direktori tersebut.</p>

              <h5>File theme.json</h5>
              <p>
                File <code>theme.json</code> digunakan untuk mendefinisikan css apa saja yang akan digunakan oleh tema.
                Buka file yang terletak di <code>app/view/front/theme.json</code>.
                apabila belum ada, silakan buat file tersebut dan <i>paste</i>-kan isinya dari kode dibawah ini.
              </p>

              <CodeSnippet src="4.0/tutorial/introduction/3" />
              <p>
                Pelajari selengkapnya tentang <DocLink to="/4.0/view/theme_json/" target="_blank">theme.json <i class="fa fa-window-restore"></i></DocLink>.
              </p>

              <h5>File script.json</h5>
              <p>
                File <code>script.json</code> digunakan untuk mendefinisikan file javascript apa saja yang akan digunakan oleh tema.
                Seme Framework akan menentukan skrip mana yang akan dimuat. Buka file yang terletak di <code>app/view/front/script.json</code>.
                apabila belum ada, silakan buat file tersebut dan <i>paste</i>-kan isinya dari kode dibawah ini.
              </p>

              <CodeSnippet src="4.0/tutorial/introduction/4" />
              <p>
                Pelajari selengkapnya tentang <DocLink to="/4.0/view/script_json/" target="_blank">script.json <i class="fa fa-window-restore"></i></DocLink>.
              </p>

              <h5>Membuat layout HTML utama</h5>
              <p>
                Seme Framework mendukung tata letak utama HTML untuk rendering html, javascript, dan konten.
                Buka file yang terletak di <code>app/view/front/layout/one_column.php</code>.
                Apabila belum ada, silakan buat file tersebut dan <i>paste</i>-kan isinya dari kode dibawah ini.
              </p>

              <CodeSnippet src="4.0/tutorial/introduction/5" />

              <div class="message is-info">
                <div class="message-body">
                  <p>Hanya ada satu variabel yang dapat melewati view dari controller.</p>
                  <p>Jadi, kita harus meletakkan variabel apa pun yang akan ditampilkan dalam array tunggal.</p>
                  <p>Dalam contoh ini Seme Framework menggunakan variabel <code>$data</code> dengan tipe data array didalam controller <code>home.php</code>.</p>
                </div>
              </div>

              <h5>Pemisahan bagian HEAD dari HTML</h5>
              <p>Dengan menggunakan Seme Framework memungkinkan untuk memisahkan komponen html untuk memaksimalkan penggunaan kembali komponen HTML tersebut.</p>
              <p>Untuk melakukannya, buka file yang terletak di <code>app/view/front/layout/partials/head.php</code>.</p>
              <p>apabila belum ada, silakan buat file tersebut dan <i>paste</i>-kan isinya dari kode dibawah ini.</p>

              <CodeSnippet src="4.0/tutorial/introduction/6" />
              <div class="message is-info">
                <div class="message-body">
                  <p>Pengaturan tema di Seme Framework membutuhkan file dibawah ini supaya dapat berjalan dengan baik:</p>
                  <ol>
                    <li><code>theme.json</code>,</li>
                    <li><code>script.json</code>,</li>
                    <li>dan sebuah file untuk layout HTML. Contoh: <code>layout/one_column.php</code> </li>
                  </ol>
                  <p>Jadi, kita harus meletakkan variabel apa pun yang akan ditampilkan dalam array tunggal.</p>
                </div>
              </div>
              <div class="message is-info">
                <div class="message-body">
                  <p><code>$data[&#x27;hello&#x27;]</code> dari controller, akan diekstraksi secara otomatis menjadi variabel <code>$hello</code> ketika berada didalam view.</p>
                  <p>Begitupun dengan nilai atau kunci lainnya, akan diekstraksi secara otomatis juga.</p>
                </div>
              </div>

              <h5>Membuat isi tema</h5>
              <p>Seme Framework mendukung konten tema yang terpisah. Konten ini akan dirender pada tata letak utama bagian dalam.</p>
              <p>Untuk melakukanya, buka file yang terletak di <code>app/view/front/home/home.php</code>.</p>
              <p>Apabila file tersebut belum ada, silakan buat file-nya dulu, kemudian <i>paste</i>-kan kode dibawah ini.</p>

              <CodeSnippet src="4.0/tutorial/introduction/7" />

              <h5>Implementasi di Controller</h5>
              <p>Setelah membuat tema, beserta isinya sekarang saatnya untuk integrasikan semuanya, mulai dari Controller sampai dengan view.</p>
              <p>Untuk melakukannya, buka file <code>app/controller/home.php</code> kemudian <b>ganti</b> (<em>edit</em>) isinya dengan menggunakan kode dibawah ini:</p>

              <CodeSnippet src="4.0/tutorial/introduction/8" />
              <h5>Melihat hasilnya</h5>
              <p>Untuk melihat hasil dari pembuatan tema ini, cukup buka alamat <code>http://localhost/seme_framework</code> melalui google chrome atau firefox.</p>
              <p>Kemudian, kita lihat hasilnya apakah sama seperti <i>screenshot</i> dibawah ini.</p>
              <img width="2268" height="618" src="/img/tutorial/introduction/6a.png" />

              <hr>

              <h2>Bonus Tambahan</h2>
              <p>
                Dengan layout utama yang telah kita buat sebelumnya, kita dapat memasukkan dan merender javascript menggunakan Seme Framework.
                Untuk mencapai ini, pertama buat file <code>app/view/front/home/home_bottom.php</code>.
                Dan kemudian tambahkan kode ini di atasnya.
              </p>

              <CodeSnippet src="4.0/tutorial/introduction/9" />

              <p>Setelah itu, kita harus memuat tombol beranda dari <code>app/controller/home.php</code>.</p>

              <CodeSnippet src="4.0/tutorial/introduction/10" />
              <p>
                Untuk mengujinya, buka <code>http://localhost/seme_framework</code> menggunakan browser.
                Apabila sudah benar, itu akan menampilkan sebuah <em>alert</em>, kemudian menampilkan H1 dengan konten Hello World dari tampilan dan menggunakan tema.
              </p>
              <img width="2178" height="598" src="/img/tutorial/introduction/7.png" />

              <hr>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Tutorial
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/notfound-page/" class="btn">
              Tutorial: Notfound
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Penggunaan Dasar',
  description: 'Pelajari tutorial penggunaan dasar dari Seme Framework 4.',
  name: 'Seme Framework 4 Tutorial'
}
</script>
