<template>
              <h1 class="">Intro Admin</h1>
              <p>
                Kali ini kita akan mencoba membuat halaman untuk admin di Seme Framework 4. Mari kita lihat contoh tampilan admin yang akan kita buat di bawah ini.
              </p>
              <div class="" style="padding-top: 1%; padding-left: 15%; padding-right: 15%; padding-top: 5%; ">
                <img width="1169" height="901" src="/img/tutorial/admin/example-result.png" alt="Seme Framework hello world controller" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);
  -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);
  -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
              </div>
              <hr>

              <h2 id="part1">Setup Admin URL</h2>
              <p>
                Sebelum memulai pastikan untuk memeriksa pengaturan URL Rahasia untuk admin. Ini bisa ditemukan pada file <code>app/config/development.php</code> di variable <code>$admin_secret_url</code>.
                Nilai default untuk ini adalah <code>admin</code>.
              </p>

              <h3>Penyesuaian konfigurasi</h3>
              <p>
                Kita akan coba ganti nilai dari <code>$admin_secret_url</code>.
                Nilai default untuk ini adalah <code>adminxx</code>.
              </p>

              <h3>Controller</h3>
              <p>
                Seme framework memiliki default controller yang bernama <code>home.php</code> dengan nama kelas yang sama yaitu <code>Home</code>.
                Pertama, buka file yang terletak di <code>app/controller/admin/home.php</code>.
                Apabila tidak ada file atau direktori tersebut, buatlah terlebih dahulu.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/introduction/1" />

              <p>
                Setelah itu, jalankan XAMPP dan buka <code>http://localhost/seme_framework/adminxx</code> melalui google chrome atau firefox.
              </p>

              <div class="" style="padding: 7%;">
                <img width="1127" height="671" alt="Hello World" src="/img/tutorial/admin/intro-1.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
              </div>

              <p>
                Jika tampilannya sudah sesuai seperti yang ada digambar, berarti pengaturan admin sudah benar. Kemudian kembalikan lagi pengaturan nilai menjadi <code>$admin_secret_url = &#x22;admin&#x22;;</code>.
              </p>
              <hr>

              <h2 id="part2">Membuat Tampilan Admin</h2>
              <p>
                Pada kali ini kita akan membuat tampilan untuk admin beserta temanya. Tapi sebelum kesana, kita akan membuat tema tampilan untuk admin terlebih dahulu.
                Pertama-tama kita akan setup untuk script.json dan theme.json sebagai syarat utama pembuatan tema tampilan.
                Kemudian setelah itu kita akan memisahkan halaman template HTML yang utuh, menjadi beberapa layout tampilan dan bagian / component tampilan.
                Kemudian terakhir kita akan membuat sample page untuk tampilan admin.
              </p>
              <div class="message is-success">
                <div class="message-body">
                  <p>Tutorial ini menggunakan admin theme dari <a href="https://cenah.co.id/" target="_blank">cenah.co.id <i class="fa fa-external-link"></i></a> sebagai library CSS dan JS-nya.</p>
                </div>
              </div>
              <p>
                Berikut ini adalah gambaran struktur file yang akan kita buat untuk membuat tema dan tampilan di admin:
              </p>
              <CodeSnippet src="4.0/tutorial/admin/introduction/2" />

              <div class="message is-info">
                <div class="message-body">
                  <p>Periksa direktori <code>app/controller/admin/</code> apabila belum ada, silakan buat direktori tersebut.</p>
                  <p>Periksa direktori <code>app/view/admin/</code> apabila belum ada, silakan buat direktori tersebut.</p>
                  <p>Periksa direktori <code>app/view/admin/page/</code> apabila belum ada, silakan buat direktori tersebut.</p>
                  <p>Periksa direktori <code>app/view/admin/page/partials/</code> apabila belum ada, silakan buat direktori tersebut.</p>
                </div>
              </div>

              <h3>Pembuatan File script.json &amp; theme.json</h3>
              <p>
                File <code>script.json</code> digunakan untuk mendefinisikan file JavaScript (JS) apa saja yang akan digunakan oleh tema.
                Buka file yang terletak di <code>app/view/admin/script.json</code>.
                File ini akan eksekusi pada bagian akhir sebelum tutup BODY pada html.
                Apabila belum ada, silakan buat file tersebut dan <i>paste</i>-kan isinya dari kode dibawah ini.
              </p>

              <CodeSnippet src="4.0/tutorial/admin/introduction/3" />
              <p>
                Kemudian setelah itu kita akan membuat File <code>theme.json</code> digunakan untuk mendefinisikan file CSS apa saja yang akan digunakan oleh tema. 
                Buka file yang terletak di <code>app/view/admin/theme.json</code>.
                File ini akan eksekusi pada bagian HEAD html.
                Apabila belum ada, silakan buat file tersebut dan <i>paste</i>-kan isinya dari kode dibawah ini.
              </p>

              <CodeSnippet src="4.0/tutorial/admin/introduction/4" />
              <p>
                Pelajari selengkapnya tentang <DocLink to="/4.0/view/script_json/" target="_blank">script.json <i class="fa fa-window-restore"></i></DocLink>.
              </p>

              <h3>Membuat HTML wrapper atau HTML layout</h3>
              <p>
                Untuk layout HTML utama pada admin, kita akan membuat 2 jenis yaitu 1 kolom dan 2 kolom dengan menu disamping kiri.
                Sekarang kita akan membuat untuk 1 kolom menu dulu di file <code>app/view/admin/page/col-1.php</code>.
                Kemudian copy <i>paste</i>-kan isinya dari kode dibawah ini.
              </p>

              <CodeSnippet src="4.0/tutorial/admin/introduction/5" />

              <p>
                Setelah itu kita akan membuat layout 2 kolom dengan menu di samping kiri pada file <code>app/view/admin/page/col-2-left.php</code>.
                Jika belum ada file-nya, buatlah file tersebut kemudian copy <i>paste</i>-kan isinya dari kode dibawah ini.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/introduction/6" />

              <h3>Pemisahan bagian / component HTML</h3>
              <p>Pada kali ini, bagian HTML akan lebih banyak dipisahkan dari pada bagian di Front. Bagian yang akan dipisahkan antara lain:</p>
                <ul>
                  <li>head.php, untuk HTML head</li>
                  <li>header.php, untuk menu dan isi HTML yang ditempatkan pada header</li>
                  <li>global_message.php, untuk menyimpan komponen error yuang ditampilkan pada seluruh komponen halaman</li>
                  <li>navbar.php, ini digunakan untuk menyimpan konten menu navigation bar</li>
                  <li>sidebar.php, ini digunakan untuk menyimpan konten menu pada menu samping kiri</li>
                  <li>sidebar_alt.php, ini digunakan untuk menyimpan konten menu pada menu samping kanan (alternatif)</li>
                  <li>foot.php, ini digunakan untuk menyimpan komponen navigation tambahan seperti <em>back to top</em></li>
                  <li>footer.php, ini digunakan untuk menyimpan informasi pada bagian akhir (bawah) halaman</li>
                </ul>
              <p>
                Pertama-tama kita akan memisahakna bagian HEAD dari HTML yang akan disimpan pada file ini <code>app/view/admin/page/partials/head.php</code>.
                Apabila belum ada, silakan buat file tersebut dan copy <i>paste</i>-kan isinya dari kode dibawah ini.
              </p>

              <CodeSnippet src="4.0/tutorial/admin/introduction/7" />

              <p>
                Kemudian sekarang kita akan memisahkan bagian untuk komponen header <code>app/view/admin/page/partials/header.php</code>.
                Silakasn Copy-Paste kode dibawah ini.
              </p>

              <CodeSnippet src="4.0/tutorial/admin/introduction/8" />

              <p>
                Setelah itu untuk component global message ada di <code>app/view/admin/page/partials/global_message.php</code>.
                Apabila belum ada, silakan buat file tersebut dan copy <i>paste</i>-kan isinya dari kode dibawah ini.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/introduction/9" />

              <p>
                Kemudian ini untuk component navigation bar di <code>app/view/admin/page/partials/navbar.php</code>.
                Apabila belum ada, silakan buat file tersebut dan copy <i>paste</i>-kan isinya dari kode dibawah ini.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/introduction/10" />

              <p>
                Setelahnya untuk component sidebar menu yang akan ditampilkan pada samping kiri halaman admin. Untuk kodenya ada di <code>app/view/admin/page/partials/sidebar.php</code>.
                Apabila belum ada, silakan buat file tersebut dan copy <i>paste</i>-kan isinya dari kode dibawah ini.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/introduction/11" />

              <p>
                Kemudian sekarang akan membuat untuk sidebar alternatif.
                File ini tidak akan kita gunakan terlebih dahulu, tapi akan di persiapkan untuk tutorial selanjutnya.
                Apabila belum ada, silakan buat file tersebut di <code>app/view/admin/page/partials/sidebar_alt.php</code>, kemudian copy <i>paste</i>-kan isinya dari kode dibawah ini.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/introduction/12" />

              <p>
                Kemudian sekarang akan membuat untuk wrapper untuk footer, di <code>app/view/admin/page/partials/foot.php</code>, buatlah file tersebut kemudian copy <i>paste</i>-kan isinya dari kode dibawah ini.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/introduction/13" />

              <p>
                Terakhir, kita akan membuat footer untuk halaman admin di <code>app/view/admin/page/partials/footer.php</code>. Silakan copy <i>paste</i>-kan isinya dari kode dibawah ini.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/introduction/14" />

              <h3>Membuat sample kontent untuk tema Admin</h3>
              <p>
                Setelah selesai memecah komponen HTML, selanjutnya kita akan membuat contoh halaman utama pada admin.
                Halaman utama ini nantinya kita akan isi dengan dashboard pada tutorial selanjutnya.
              </p>

              <CodeSnippet src="4.0/tutorial/admin/introduction/15" />

              <h5>Implementasi di Controller</h5>
              <p>
                Setelah membuat tema, beserta isinya sekarang saatnya untuk integrasikan semuanya, mulai dari Controller sampai dengan view.
                Untuk melakukannya, buka file <code>app/controller/admin/home.php</code> kemudian <b>ganti</b> (<em>edit</em>) isinya dengan menggunakan kode dibawah ini:
              </p>
              <CodeSnippet src="4.0/tutorial/admin/introduction/16" />
              <div class="message is-info">
                <div class="message-body">
                  <p>
                    Pada class controller ini kita masih <code>extends</code> dari <code>SENE_Controller</code>.
                    Nanti di tutorial selanjutnya, kita akan merubahnya
                  </p>
                </div>
              </div>

              <h5>Melihat hasilnya</h5>
              <p>Untuk melihat hasil dari pembuatan tema ini, cukup buka alamat <code>http://localhost/seme_framework/admin/</code> melalui google chrome atau firefox.</p>
              <p>Kemudian, kita lihat hasilnya apakah sama seperti <i>screenshot</i> dibawah ini.</p>

              <div class="" style="padding: 7%;">
                <img width="1372" height="675" src="/img/tutorial/admin/intro-1-end.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
              </div>

              <hr>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Tutorial
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/admin/login" class="btn">
              Tutorial: Login Admin
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Intro Admin',
  description: 'Kali ini kita akan mencoba membuat halaman untuk admin di Seme Framework 4',
  name: 'Seme Framework 4 Tutorial'
}
</script>
