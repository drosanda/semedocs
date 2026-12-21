<template>
              <h1 class="">Metode Get Key</h1>
              <p>
                Metode <code>getKey</code> digunakan untuk memanggil variabel yang disimpan didalam <code>$_SESSION[$saltkey]</code> yang disimpan oleh metode <DocLink to="/4.0/controller/setkey/">setKey <i class="fa fa-window-restore"></i></DocLink>.
              </p>

              <h2>Bentuk Umum</h2>
              <p>
                Berikut ini bentuk umum penggunaan metode <code>setKey</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
              </p>
              <CodeSnippet src="4.0/controller/getkey/2" />

              <h2>Parameter</h2>
              <p>Tidak ada parameter untuk metode ini.</p>

              <h2>Contoh</h2>
              <p>
                Berikut ini adalah contoh penggunaannya untuk memeriksa user sudah login atau belum dalam sebuah controller.
              </p>
              <CodeSnippet src="4.0/controller/getkey/3" />


              <div class="message is-info">
                <div class="message-body">
                  <p><b>Tips</b></p>
                  <p>Baik <code>setKey()</code> maupun <code>getKey()</code> membutuhkan pengaturan <code>$saltkey</code> untuk berfungsi dengan baik.</p>
                  <p>Pelajari tentang pengaturan <code>$saltkey</code> di halaman <DocLink to="/4.0/configuration/session">Pengaturan Session</DocLink>.</p>
                </div>
              </div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/controller/constructor/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Constructor Kelas
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/controller/input/" class="btn">
              Properti input
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Metode Get Key ',
  description: 'Pelajari metode getKey dari kelas SENE_Controller untuk SEME Framework 4.'
}
</script>
