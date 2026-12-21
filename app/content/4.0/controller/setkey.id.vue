<template>
              <h1 class="">Metode setKey</h1>
              <p>
                Metode <code>setKey</code> digunakan untuk menyimpan nilai di dalam variabel global $_SESSION, sehingga dapat tersedia dimana saja didalam semua kelas controller.
                Metode biasanya ini digunakan untuk menyimpan data setelah proses login berhasil.
              </p>

              <h2>Bentuk Umum</h2>
              <p>
                Berikut ini bentuk umum penggunaan metode <code>setKey</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
              </p>
              <CodeSnippet src="4.0/controller/setkey/2" />
              <h3>Parameter</h3>
              <p>Metode ini membutuhkan 1 parameter wajib.</p>
              <h4>$values</h4>
              <p>
                Nilai dari <code>$values</code> bisa berupa <code>array</code> atau <code>object</code> tergantung kebutuhan.
              </p>

              <h2>Pengaturan</h2>
              <p>
                Kunci untuk menyimpan sesi supaya tidak bentrok dengan aplikasi lain dalam 1 server yang sama, pengaturannya disimpan didalam file pengaturan.
                Berikut ini adalah contoh file pengaturan <code>development.php</code>.
              </p>
              <CodeSnippet src="4.0/controller/setkey/3" />

              <h2>Contoh</h2>
              <p>Berikut ini adalah contoh penggunaannya untuk API dalam proses otentifikasi pengguna (login) pada kelas controller.</p>
              <CodeSnippet src="4.0/controller/setkey/4" />

              <div class="message is-info">
                <div class="message-body">
                  <p><b>Tips</b></p>
                  <p>Baik <code>setKey()</code> maupun <code>getKey()</code> membutuhkan pengaturan <code>$saltkey</code> untuk berfungsi dengan baik.</p>
                  <p>Pelajari tentang pengaturan <code>$saltkey</code> di halaman <DocLink to="/4.0/configuration/session/">Pengaturan Session <i class="fa fa-window-restore"></i></DocLink>.</p>
                </div>
              </div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/controller/session/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Session
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/controller/settheme/" class="btn">
              setTheme
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Metode setKey dari SENE_Controller',
  description: 'Metode setKey dari kelas SENE_Controller dalam SEME Framework versi 4.0.0 digunakan untuk memanggil variabel yang tersimpan didalam $_SESSION.'
}
</script>
