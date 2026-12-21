<template>
              <h1 class="">Kelas Controller</h1>
              <p>
                Kelas Controller dalam Seme Framework merupakan inti dari semua logika yang ada dalam jangkauan kelas tersebut.
                Nama kelas dan nama file Controller akan digunakan sebagai identitas dari permintaan URL.
              </p>

              <h2>Daftar Isi</h2>
              <ul>
                <li>
                  <DocLink to="/4.0/controller/#syarat_ketentuan">Syarat Ketentuan</DocLink>
                </li>
                <li>
                  <DocLink to="/4.0/controller/#contoh_benar_salah">Contoh Benar salah</DocLink>
                </li>
                <li>
                  <DocLink to="/4.0/controller/#SENE_Controller">Kelas SENE_Controller</DocLink>
                </li>
              </ul>

              <h2 id="syarat_ketentuan">Syarat &amp; Ketentuan</h2>
              <p>
                Berikut ini adalah syarat dan ketentuan yang harus dipenuhi ketika ingin menggunakan kelas Controller dengan benar supaya dapat berjalan dengan baik.
              </p>

              <h3>Lokasi</h3>
              <p>
                Semua controller di simpan di dalam direktori <code>app/controller</code>.
              </p>

              <h3>Aturan Penamaan</h3>
              <p>
                Penamaan nama file controller dan nama kelas controller hanya dapat diawali dengan huruf, kemudian diikuti dengan huruf dan atau angka, dan/atau garis bawah.
                Kemudian untuk Nama kelas dan nama file harus identik, tapi boleh beda urutan pengkapitalan pada nama kelas.
                Sementara untuk <b>nama file</b> ditulis dengan <b>huruf kecil</b> tidak boleh kapital. Baru bisa diikuti dengan angka, dan/atau <u>underscore</u> serta diberi akhiran <code>.php</code>.
              </p>

              <h3 id="rule_1on1">Jumlah kelas controller dalam 1 file</h3>
              <p>
                Seme Framework hanya mengizinkan 1 kelas controller dalam satu file yang sama.
                Begitu juga dengan nama metode dalam 1 kelas harus bersifat unik (tidak boleh sama).
              </p>

              <h3 id="rule_inherit">Turunan Kelas</h3>
              <p>
                Controller harus menurunkan kelas dengan kode <code>extends</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
                Begitupun juga ketika menggunakan fitur <DocLink to="/4.0/core/controller/" target="_blank">Core <i class="fa fa-window-restore"></i></DocLink>, kelas controller core harus menurunkan dengan cara yang sama.
              </p>

              <h3 id="rule_inherit">Konstruktor Kelas</h3>
              <p>
                Setiap kelas controller wajib mendeklarasikan konstruktor kelas, berikut ini adalah contoh kodenya.
              </p>
              <CodeSnippet src="4.0/controller/index/7" />

              <h3 id="rule_inherit">Metode Index</h3>
              <p>
                Metode <code>index</code> wajib ada untuk setiap turunan dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
              </p>

              <h3 id="rule_inherit"><em>Defaults</em></h3>
              <p>
                Nama default dari kelas controller adalah <code>Home</code>.
                Sementara nama default dari metode adalah <code>index</code>.
                Dan file name default dari controller adalah <code>home.php</code>.
                Jadi, pastikan untuk selalu memeriksa nama dan isi file controller baik didalam direktori <code>app/controller</code> maupun direktori lain didalamnya.
              </p>

              <h3>Direktori Spesial: admin</h3>
              <p>
                Seme Framework mendukung direktori spesial untuk pembuatan halaman admin (<code>app/controller/admin</code>).
                Direktori ini memiliki perlakuan khusus dalam pemetaan ulang URL Request. Pelajari selengkapnya tentang <DocLink to="/4.0/uri_routing/admin/">halaman admin</DocLink>.
              </p>

              <h3>Kedalaman Direktori</h3>
              <p>
                Seme Framework hanya mendukung 1 tingkat lebih dalam direktori dari mulai <code>app/controller</code>.
                Dan 1 tingkat lebih dalam juga untuk direktori spesial admin.
                Berikut ini adalah contoh susunan file dan direktori untuk controller.
              </p>
              <CodeSnippet src="4.0/controller/index/8" />

              <h2 id="contoh_benar_salah">Contoh Benar Salah Syarat Controller</h2>
              <p>
                Berikut ini adalah berbagai contoh untuk salah atau benar pemenuhan syarat dari penamaan file dan kelas controller.
              </p>
              <CodeSnippet src="4.0/controller/index/9" />

              <h2>Cara Kerja</h2>
              <p>
                Seme Framework akan memuat controller dengan permintaan URI.
                Biasanya ada hubungan satu-ke-satu antara string URL dan kelas/metode pengontrol yang sesuai.
                Segmen dalam URI biasanya mengikuti pola ini:
              </p>
              <CodeSnippet src="4.0/controller/index/1" />
              <p>
                Atau apabila menggunakan direktori:
              </p>
              <CodeSnippet src="4.0/controller/index/2" />
              <p>
                Seme Framework hanya akan memuat pengontrol dengan nama file dan nama kelasnya cocok.
                Namun, Seme Framework memiliki dukungan untuk <DocLink to="/4.0/configuration/routes/">Pemetaan Ulang Kontroler URI</DocLink>.
              </p>

              <h3>Controller Spesial: Notfound</h3>
              <p>
                Error 404 atau Notfound adalah kontroler khusus yang berfungsi sebagai fallback jika file Controller tidak ditemukan serta persyaratannya tidak terpenuhi.
              </p>

              <h2>Error 5xx</h2>
              <p>
                Kesalahan 500 atau kode 5xx lainnya, biasanya disebabkan oleh nama kelas yang tidak cocok dengan nama file.
                Namun, kondisi ini juga dapat disebabkan oleh kesalahan pada kode sumber.
              </p>

              <h2 id="SENE_Controller">Kelas SENE_Controller</h2>
              <p>
                Kelas SENE_Controller merupakan kelas dasar yang telah memiliki berbagai fungsi (metode) didalamnya untuk keperluan pembangunan aplikasi berbasis web.
                Ada banyak metode dan properti yang telah tersedia pada kelas SENE_Controller ini.
              </p>

              <h3>Penggunaan Dasar</h3>
              <p>
                Berikut ini adalah cara penggunaan dasar dari Kelas Controller di Seme Framework.
              </p>

              <h4>Controller Default</h4>
              <p>Berikut ini adalah source code dari kelas home:</p>
              <CodeSnippet src="4.0/controller/index/4" />

              <h4>Controller untuk error 404 (not found)</h4>
              <p>Controller not found biasanya digunakan untuk aplikasi berbasis web karena mungkin saja ada kesalah URL atau data di aplikasi sudah dihapus atau disembunyikan.</p>
              <p>Controller not found ini sangat penting untuk menghasilkan pengalaman yang baik terhadap pengguna.</p>
              <CodeSnippet src="4.0/controller/index/5" />

              <div class="message is-info">
                <div class="message-body">
                  <p><b>Perhatian</b></p>
                  <p>Pastikan bahwa nama kelas dan nama file telah identik. Apabila nama file dan nama kelas sudah identik, tapi tidak sama dengan alamat URL yang diminta maka akan menghasilkan error 404 (not found).</p>
                </div>
              </div>

              <div class="message is-danger">
                <div class="message-body">
                  <p><b>Perhatian</b></p>
                  <p>Apabila nama file cocok dengan permintaan alamat url, tapi tidak cocok dengan nama kelas. Maka akan menimbulkan error 500.</p>
                </div>
              </div>

              <h2>Pembatasan akses pada method dan properti</h2>
              <p>Seme Framework telah mendukung deklrasi untuk private method, private properti, protected method dan protected properti.</p>

              <CodeSnippet src="4.0/controller/index/10" />
              <div class="message is-info">
                <div class="message-body">
                  <p><b>Asal kamu tahu</b></p>
                  <p>
                    Private method dalam Seme Framework diawali dengan underscore 2 kali (__) dan tidak dapat diakses oleh alamat URL langsung.
                  </p>
                  <p>
                    Masih bingung? Pelajari lagi <DocLink to="/4.0/tutorial/basic-mvc/#hak_akses_kelas">Hak Akses Kelas <i class="fa fa-window-restore"></i></DocLink> untuk Seme Framework.
                  </p>
                </div>
              </div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/view/" class="btn">
            <i class="fa fa-chevron-left"></i>
              View
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/controller/constructor/" class="btn">
              Constructor kelas
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Kelas Controller',
  description: 'Pelajari selengkapnya tentang aturan pembuatan kelas controller untuk Seme Framework 4.'
}
</script>
