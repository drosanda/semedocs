<template>
              <h1 class="">Pengaturan Environment</h1>
              <p>
                Seme Framework telah mendukung file konfigurasi berdasarkan environment.
              </p>

              <h2 class="">Prioritas</h2>
              <p>
                Seme Framework akan membaca konfigurasi dengan urutan ini:
              </p>
              <ol>
                <li><code>production.php</code></li>
                <li><code>staging.php</code></li>
                <li><code>development.php</code></li>
              </ol>

              <h2 class="">Tahap Production</h2>
              <p>
                Pada file <code>production.php</code>, Anda dapat menempatkan konfigurasi Anda untuk lingkungan <code>production</code>.
                Seperti koneksi database, url dasar, dll. Selain itu, Anda dapat menempatkan nilai konfigurasi tambahan apa pun hanya untuk fase <code>production</code>.
              </p>
              <p>
                Anda harus mengecualikan <code>app/config/production.php</code> dari git dengan menambahkannya di <code>.gitignore</code>.
                Jadi, Anda dapat <code>git pull</code> kapan saja di server produksi tanpa khawatir file konfigurasinya tertimpa.
                Namun, hati-hati konfigurasi <code>.gitignore</code> yang salah dapat menghapus beberapa file atau direktori.
              </p>

              <h2 class="">Fase Staging</h2>
              <p>
                Pada file <code>staging.php</code> file, Anda dapat menempatkan konfigurasi Anda untuk lingkungan <code>Staging</code>.
                Seperti koneksi database, url dasar, dll. Selain itu, Anda dapat menempatkan nilai konfigurasi tambahan apa pun hanya untuk fase <code>Staging</code>.
              </p>
              <p>
                Anda harus mengecualikan <code>app/config/staging.php</code> dari git dengan menambahkannya di <code>.gitignore</code>.
                Jadi, Anda dapat <code>git pull</code> kapan saja di server produksi tanpa khawatir file konfigurasinya tertimpa.
                Namun, hati-hati konfigurasi <code>.gitignore</code> yang salah dapat menghapus beberapa file atau direktori.
              </p>

              <h2 class="">Fase Development</h2>
              <p>
                Ini adalah fase konfigurasi default. Pada file pengembangan, Anda dapat meletakkan konfigurasi untuk lingkungan pengembangan.
                 Seperti koneksi database, url dasar, dll. Selain itu, Anda dapat menambahkan nilai konfigurasi tambahan apa pun hanya untuk fase pengembangan.
              </p>

              <h3>Contoh, URL Dasar dengan port khusus pada Fase Development</h3>
              <p>Seme Framework dapat berjalan dengan port http default yang diganti misalkan <code>8080</code></p>
              <p>Untuk melakukannya, Anda harus mengedit nilai <code>$site</code> pada file <code>app/config/development.php</code>.</p>

              <CodeSnippet src="4.0/configuration/environment/1" />

              <p>Tetapi jika menggunakan <code>$_SERVER[&#x27;HTTP_HOST&#x27;]</code> tidak perlu menambahkan port suffix setelahnya.</p>
              <CodeSnippet src="4.0/configuration/environment/2" />

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/configuration/routes/" class="btn">
            <i class="fa fa-chevron-left"></i>
              Pengaturan Rute
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/configuration/development/" class="btn">
              Pengaturan di Level Development
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Pengaturan koneksi DB',
  description: 'Pelajari selengkapnya tentang pengaturan koneksi database untuk Seme Framework versi 4.0.0.'
}
</script>
