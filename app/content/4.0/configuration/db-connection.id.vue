<template>
              <h1 class="">Pengaturan Koneksi Database</h1>
              <p>
                Seme Framework memiliki kemampuan untuk membuka sambungan langsung terhadap aplikasi database seperti MySQL atau Maria DB melalui ekstensi MySQLi.
                Pengaturan koneksi database ada di dalam <code>app/config/development.php</code> pada array <code>$db</code>, yang terdiri atas 7 kunci pengaturan.
              </p>

              <h2>$db['host']</h2>
              <p>
                Alamat aplikasi database server yang digunakan untuk membuka koneksi ke aplikasi database. Dapat diisi dengan <code>localhost</code> atau <code>127.0.01</code> atau dengan alamat lainnya sesuai dengan pengaturan database.
              </p>

              <h2>$db['user']</h2>
              <p>
                Nama pengguna yang digunakan untuk membuka koneksi ke aplikasi database.
              </p>

              <h2>$db['pass']</h2>
              <p>
                Kata sandi atau <i>password</i> yang digunakan untuk membuka koneksi ke aplikasi database.
              </p>

              <h2>$db['name']</h2>
              <p>
                Nama database yang akan digunakan didalam aplikasi database server.
              </p>

              <h2>$db['port']</h2>
              <p>
                Aplikasi database menggunakan <i>PORT</i> tertentu pada TCP sebagai jalur komunikasi data. Nilai default dari array key ini adalah <code>$db[&#x27;port&#x27;] = &#x27;3306&#x27;;</code>.
              </p>

              <h2>$db['charset']</h2>
              <p>
                Set karakter atau pengkodean yang digunakan untuk koneksi database. Pengaturan ini sangat penting, terutama untuk penyimpan data <i>multibyte</i>, seperti untuk menyimpan tulisan arab atau jepang. 
                Isi dari array key ini dapat berupa <code>latin1</code> atau <code>utf8mb4</code> sesuai dengan kebutuhan setelan karakternya.
              </p>

              <h2>$db['engine']</h2>
              <p>
                <i>Database Engine</i>, pada versi 4 hanya menggunakan ekstensi <code>MySQLi</code>, jadi nilai dari array kunci ini hanya <code>$db[&#x27;engine&#x27;] = &#x27;mysqli&#x27;;</code>.
              </p>

              <hr>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/configuration/" class="btn">
            <i class="fa fa-chevron-left"></i>
              Pengaturan
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/configuration/url/" class="btn">
              Pengaturan URL
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Pengaturan koneksi DB',
  description: 'Pelajari selengkapnya tentang pengaturan koneksi database untuk Seme Framework 4'
}
</script>
