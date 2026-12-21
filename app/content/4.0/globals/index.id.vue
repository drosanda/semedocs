<template>
              <h1 class="">Fungsi dan Variabel Global</h1>
              <p>
                Ada beberapa variabel dan fungsi yang ada sudah tersedia secara global pada Seme Framework. Fungsi atau variabel ini akan mempermudah pada saat pengkodean aplikasi.
              </p>

              <h2 id="fungsi_base_url">Fungsi base_url()</h2>
              <p>Fungsi global <code>base_url()</code> digunakan untuk mengeluarkan nilai URL dasar yang telah di setel pada <DocLink to="/4.0/configuration/url/">pengaturan URL Seme Framework</DocLink>.</p>

              <h3>Parameter</h3>
              <p>Fungsi ini membutuhkan satu parameter opsional yaitu $url_component.</p>

              <CodeSnippet src="4.0/globals/index/5" />

              <h3>Contoh Penggunaan</h3>
              <p>Berikut ini cara penggunaan dasar untuk fungsi base_url(), diasumsikan nilai dari <code>$site</code> adalah <code>http://www.example.com/</code>.</p>

              <CodeSnippet src="4.0/globals/index/6" />

              <p>
                Akan mengembalikan nilai berupa string, <code>http://www.example.com/user/profile/123</code>.
              </p>

              <h2>Fungsi base_url_admin()</h2>
              <p>Fungsi global <code>base_url_admin()</code> digunakan untuk mengeluarkan nilai URL dasar <b>khusus</b> untuk admin yang telah di setel pada <DocLink to="/4.0/configuration/url/">pengaturan URL Seme Framework</DocLink>.</p>

              <h3>Parameter</h3>
              <p>Fungsi ini membutuhkan satu parameter opsional yaitu $url_component.</p>

              <CodeSnippet src="4.0/globals/index/7" />

              <h3>Contoh Penggunaan</h3>
              <p>
                Berikut ini cara penggunaan dasar untuk fungsi base_url_admin(), diasumsikan nilai dari <code>$site</code> adalah <code>http://www.example.com/</code> dan nilai dari <code>$admin_secret_url</code> adalah <code>mastermind</code>.
              </p>
              <CodeSnippet src="4.0/globals/index/8" />
            <p>
              Akan mengembalikan nilai berupa string, <code>http://www.example.com/mastermind/user/profile/123</code>.
            </p>

            <h2 id="fungsi_dd">Fungsi dd(mixed $data)</h2>
            <p>Fungsi global sama seperti <code>SENE_Controller::debug()</code> yang akan meng-<code>echo</code>-kan nilai dari suatu variabel yang dilewatkan kedalam fungsi ini sehingga mudah dibaca oleh developer.</p>
            <p>Fungsi global ini hanya tersedia untuk Seme Framework versi 4.x.</p>
            <h3>Parameter</h3>
            <p>Fungsi ini membutuhkan satu parameter wajib yaitu $data.</p>

            <CodeSnippet src="4.0/globals/index/9" />

            <h2>SENE_Controller::debug()</h2>
            <p>Fungsi global sama seperti <code>dd()</code> yang akan meng-<code>echo</code>-kan nilai dari suatu variabel yang dilewatkan kedalam fungsi ini sehingga mudah dibaca oleh developer.</p>
            <h3>Parameter</h3>
            <p>Fungsi ini membutuhkan satu parameter wajib yaitu $data.</p>

            <CodeSnippet src="4.0/globals/index/10" />

            <h2>$__forward</h2>
            <p>Variabel <code>$__forward</code> ini digunakan untuk melanjutkan data yang dilewatkan dari dalam View (komponen tema) ke View (komponen tema) lainnya.</p>

            <h3>Contoh Penggunaan</h3>
            <p>Asumsikan kita memiliki struktur direktori seperti ini</p>

            <CodeSnippet src="4.0/globals/index/1" />

            <p>Pada col-1.php kita akan memanggil <code>html/header.php</code> dan dari sana akan memanggil  <code>html/navbar.php</code>.</p>

            <CodeSnippet src="4.0/globals/index/11" />

            <p>Supaya semua isi variabel yang dilewatkan kedalam <code>html/header.php</code> bisa dilewatkan kedalam <code>html/header.php</code> maka diperlukan <code>$__forward</code>.</p>
            <p>Setelah itu dari sisi kode-nya.</p>

            <CodeSnippet src="4.0/globals/index/3" />

            <h2 id="fungsi_redir" class="">Metode <code>redir</code> (Redirect)</h2>
            <p>Metode <code>redir</code> digunakan untuk mengalihkan halaman web pada suatu halaman yang sama atau halaman lain.
              Pada metode ini terdiri dari 3 parameter yaitu:</p>
              <ul>
                  <li><code>target_url</code> *wajib diisi, dimana berisi alamat url lengkap.</li>
                  <li><code>waiting_time</code> default: 0, berisi waktu tunggu dalam satuan detik.</li>
                  <li><code>redirect_method</code> default: 0, jenis atau metode untuk melakukan proses redirect. Jika nilainya 0 maka akan menggunakan redirect header PHP selain itu akan menggunakan redirect meta http.</li>
              </ul>

            <h3 class="">Contoh Penggunaan metode <code>redir</code></h3>
            <p>
              Berikut ini adalah contoh penggunaan dari metode <code>redir</code>:
            </p>
            <CodeSnippet src="4.0/globals/index/4" />

  <div class="nav-bottom">
        <div class="nav-bottom-left">
          <DocLink to="/4.0/constants" class="btn">
            <i class="fa fa-chevron-left"></i>
            Konstanta
          </DocLink>
        </div>
        <div class="nav-bottom-right">
          <DocLink to="/4.0/model" class="btn">
            Model
            <i class="fa fa-chevron-right"></i>
          </DocLink>
        </div>
      </div>
</template>

<script>
export const meta = {
  title: 'Fungsi dan Variabel Global',
  description: 'Pelajari selengkapnya tentang Fungsi dan Variabel Global Seme Framework versi 4.0.x'
}
</script>
