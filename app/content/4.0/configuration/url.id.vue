<template>
              <h1 class="">Pengaturan URL</h1>
              <p>Pengaturan URL atau <i>Uniform Resource Locator</i> ada dalam Seme Framework karena berhubungan dengan bagaimana cara Seme Framework akan dibuka atau dijalankan.</p>

              <h2>Base URL</h2>
              <p>
                Pengaturan Base URL diperlukan untuk menentukan URL dasar dari sebuah Web yang dibangun diatas Seme Framework. Base URL ini akan jadi acuan untuk setiap URL yang akan ditempatkan dalam respon yang dihasilkan.
              </p>
              <p>
                Pengaturan base URL ini ada di <code>app/config/development.php</code> dibagian variabel <code>$site</code>.
              </p>
              <div class="message is-danger">
                <div class="message-body">
                  <p><b>Pehatian</b></p>
                  <p>Mulai dari Seme Framework versi 3.0.0, isi dari nilai <code>$site</code> harus diberi akhiran garis miring &#x22;/&#x22;.</p>
                </div>
              </div>
              <p>
                Berikut ini adalah beberapa contoh untuk pengisian nilai dari pada <code>$site</code>:
              </p>

              <CodeSnippet src="4.0/configuration/url/1" />

              <div class="message is-info">
                <div class="message-body">
                  <p><b>Pengaturan Base URL dengan Port Custom</b></p>
                  <p>Jika menggunakan nilai <code>$_SERVER[&#x27;HTTP_HOST&#x27;]</code> pada <code>$site</code> tidak perlu untuk menambahkan akhiran &#x22;:PORT&#x22; pada setiap pengaturannya.</p>
                </div>
              </div>

              <div class="message is-info">
                <div class="message-body">
                  <p><b>Mendapatkan nilai base URL (<code>$site</code>)</b></p>
                  <p>Untuk mendapatkan nilai dari base URL dapat menggunakan fungsi global <DocLink to="/4.0/globals/#fungsi_base_url">base_url()</DocLink> yang membalikan base URL sebagai string.</p>
                </div>
              </div>

              <h2>URL Spesial untuk Admin</h2>
              <p>Konfigurasi url dasar khusus untuk admin yang mengarah ke <code>app/controller/admin/*</code>.</p>
              <p>Nilai defaultnya adalah <code>$admin_secret_url = &#x27;admin&#x27;;</code>.</p>
              <p>Ini akan relatif terhadap nilai <code>$site</code>.</p>
              <p>
                Contoh dalam kode:
              </p>
              <CodeSnippet src="4.0/configuration/url/2" />

              <div class="message is-info">
                <div class="message-body">
                  <p><b>Mengakses nilai URL admin rahasia (<code>$admin_secret_url</code>)</b></p>
                  <p>Fungsi global <DocLink to="/4.0/globals/functions/">base_url_admin()</DocLink> adalah untuk mengembalikan nilai <code>$site.$admin_secret_url</code>.</p>
                </div>
              </div>

              <h2>UMetode Perutean URL</h2>
              <p>
                Metode perutean url ada pada <code>$method</code>, sama seperti versi 3.xx nilainya terdiri dari <code>REQUEST_URI</code>,<code>PATH_INFO</code>, dan <code>ORIG_PATH_INFO</code>.
              </p>

              <h3>REQUEST_URI</h3>
              <p>
                Nilai REQUEST_URI cocok untuk NGINX, Apache di server penerapan, LiteSpeed, dll.
              </p>

              <h3>PATH_INFO</h3>
              <p>
                Nilai PATH_INFO cocok untuk lingkungan pengembangan XAMPP.
              </p>

              <h3>ORIG_PATH_INFO</h3>
              <p>
                Nilai ORIG_PATH_INFO adalah untuk konfigurasi server lain.
              </p>

              <h2>CDN URL</h2>
              <p>URL dasar khusus untuk URL Jaringan Pengiriman Konten.</p>
              <p>Nilai defaultnya adalah <code>$cdn_url = &#x27;&#x27;;</code></p>
              <p>
                Contoh:
              </p>

              <CodeSnippet src="4.0/configuration/url/3" />

              <div class="message is-info">
                <div class="message-body">
                  <p><b>Mengakses nilai URL CDN (<code>$cdn_url</code>)</b></p>
                  <p>Bentuk metode <DocLink to="/4.0/controller/cdn_url/">$this-&#x3E;cdn_url()</DocLink> kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> adalah untuk mengembalikan nilai <code>$cdn_url</code > nilai.</p>
                </div>
              </div>

              <hr>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/configuration/db-connection/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Pengaturan Koneksi DB
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/configuration/session/" class="btn">
              Pengaturan Session
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'URL',
  description: 'Pelajari selengkapnya tentang Pengaturan Rute URL dalam dokumentasi Seme Framework versi 4.0.0.'
}
</script>
