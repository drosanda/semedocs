<template>
              <h1 class="">Command Line Interface</h1>
              <p>Seme Framework sekarang mendukung command line interface (CLI) untuk mengeksekusi framework melalui CLI.</p>

              <h2>Penggunaan Dasar (Windows)</h2>
              <p>
                Pastikan Anda berada di direktori yang sama dengan direktori tempat Seme Framework di Install.
                Asumsikan Seme Framework di install di <code>D:/xampp/htdocs/seme_framework</code>.
                Maka, anda harus pindah dulu ke drive D dengan mengetikan perintah <code>D:</code>.
                Kemudian dilanjutkan dengan perintah <code>cd /xampp/htdocs/seme_framework</code>.
                Barulah, setelah itu bisa mengeksekusi CLI. Lihat contoh perintah dibawah ini untuk lebih memahami.
              </p>

              <CodeSnippet src="4.0/cli/1" />
              <p>Untuk mac dan linux ada sedikit perbedaan dalam perpindahan direktori, namun untuk proses ekeskusinya sama.</p>

              <h2>Persyaratan</h2>
              <p>
                Untuk menggunakan perintah CLI ini dengan baik, maka PHP-CLI sudah harus terinstal di komputer.
                Sementara untuk pengguna Windows dengan menggunakan XAMPP, bisa dengan mendaftarkannya dulu PHP-CLI kedalam Windows Environment.
                Namun, untuk varian linux dan mac bisa dengan menggunakan absolute path.
              </p>

              <h2>Contoh (linux)</h2>
              <p>
                Berikut ini adalah contoh untuk mengeksekusi Cron Job terhadap Seme Framework dengan CLI.
              </p>

              <h3>CronJob</h3>
              <p>Dalam contoh cronjob ini, diasumsikan ada Controller didalam direktori <code>api_cron</code> dengan nama kelas <code>produk</code> dan memiliki metode <code>update_stok()</code></p>
              <CodeSnippet src="4.0/cli/2" />
              <p>Anda dapat menyesuaikan <code>/usr/bin/php</code> tergantung pada sistem Anda.</p>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/library" class="btn">
              <i class="fa fa-chevron-left"></i>
              Library
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/core" class="btn">
              Core
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Command Line Interface (CLI)',
  description: 'Pelajari selengkapnya tentang how to use Command Line Interface (CLI) on melalui dokumentasi Seme Framework 4'
}
</script>
