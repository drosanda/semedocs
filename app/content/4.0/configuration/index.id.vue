<template>
              <h1 class="">Pengaturan</h1>
              <p>
                Pada versi 4.x.x, konfigurasi telah digabungkan menjadi file tunggal untuk penerapan yang mudah. Konfigurasi dasar tidak berbeda secara signifikan dengan versi 3.x.x, seperti database, controller, base url, dll. Kemudian konfigurasi tambahan juga telah ditambahkan, untuk menjaga konfigurasi khusus penerapan.
              </p>
              <h2 class="">Lokasi file pengaturan</h2>
              <p>
                Lokasi file untuk pengaturan seme framework ada di <code>app/config/</code>. Secara default, hanya ada file <code>development.php</code> didalamnya.
              </p>
              <h3 class="">Prioritas File Pengaturan Environment</h3>
              <p>
                Seme Framework akan membaca konfigurasi dengan urutan ini:
              </p>
              <ol>
                <li><code>production.php</code></li>
                <li><code>staging.php</code></li>
                <li><code>development.php</code></li>
              </ol>
              <p>
                Isi dari setiap file dapat berbeda satu sama lain tergantung pada kebutuhan Anda.
                Pelajari selengkapnya tentang <DocLink to="/4.0/configuration/environment/">pengaturan environment</DocLink>.
              </p>
              <div class="message is-info">
                <div class="message-body">
                  <p>
                    Secara default Seme Framework hanya menyertakan <code>development.php</code> untuk tahap pengembangan.
                    Anda dapat membuat file baru dengan nama <code>staging.php</code> atau bahkan <code>production.php</code> di server <i>production</i>.
                  </p>
                </div>
              </div>
              <hr>
              <h2>Pengaturan Dasar</h2>
              <p>
                Berikut ini adalah daftar link untuk pengaturan dasar Seme Framework.
              </p>
              <ul>
                <li><DocLink to="/4.0/configuration/url/">Pengaturan URL</DocLink></li>
                <li><DocLink to="/4.0/configuration/db-connection/">Koneksi Database</DocLink></li>
              </ul>
              <h3>Session</h3>
              <p>
                Seme Framework telah ada pengaturan untuk kunci session key untuk menyekat sesi dari aplikasi yang lain.
                Pengaturan kunci session ini bersifat wajib meskipun nilai kunci session dapat diisi dengan nilai acak atau nilai tertentu selama tidak berbenturan dengan kunci session yang lain.
                Contoh <code>$saltkey = &#x27;s3mEFr4&#x27;;</code>.
              </p>

              <h3>Timezone (zona waktu)</h3>
              <p>
                Pengaturan zona waktu sangan penting untuk beberapa kebutuhan aplikasi tertentu.
                Nilai default dari zona waktu di Seme Framework adalah <code>$timezone = &#x27;Asia/Jakarta&#x27;;</code>.
                Untuk referensi nilai zona waktu dapa dilihat di <a href="https://www.php.net/manual/en/timezones.php">Daftar zona waktu</a> di website resmi PHP.
              </p>

              <h3>Pengaturan tambahan</h3>
              <p>
                Framework Seme sekarang mendukung nilai konfigurasi tambahan yang dapat diimplementasikan per pengaturan.
                Adapun untuk nilai pengaturan tambahan ada di array <code>$semevar</code>.
                Silakan diisi dengan kombinasi kunci dan nilai (name value pair), yang mana nilai dari variabel ini dapat berupa <code>string</code>, <code>array</code>, <code>object</code>, dan <code>number</code> tergantung dari kebutuhan.
              </p>
              <hr>

              <h2>Kode Sumber (<em>Source Codes</em>)</h2>
              <p>Berikut ini adalah kode sumber default untuk pengaturan Seme Framework pada tahap <code>development.php</code>.</p>

              <ExamplesConfiguration/>

              <div class="message is-info">
                <div class="message-body">
                  <p><b>Properti $config</b></p>
                  <p>Baca selengkapnya tentang properti $config di halaman <DocLink to="/4.0/controller/config">Controller/Config</DocLink>.</p>
                </div>
              </div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/directory_structure/" class="btn">
            <i class="fa fa-chevron-left"></i>
              Struktur file dan directory
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/configuration/db-connection/" class="btn">
              Pengaturan Koneksi DB
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Pengaturan',
  description: 'Pelajari selengkapnya tentang pengaturan melalui dokumentasi Seme Framework versi 4.0.0.'
}
</script>
