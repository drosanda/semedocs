<template>
              <h1 class="">Pengaturan Rute</h1>
              <p>
                Biasanya ada hubungan satu-ke-satu antara string URL dan kelas/metode pada Controller yang sesuai. Segmen dalam URI biasanya mengikuti pola ini:
              </p>
              <CodeSnippet src="4.0/configuration/routes/1" />

              <p>Namun, dalam beberapa kasus, Anda mungkin ingin memetakan kembali hubungan ini sehingga kelas/fungsi yang berbeda dapat dipanggil alih-alih yang terkait dengan URL.</p>

              <p>Misalnya, katakanlah Anda ingin URL Anda memiliki prototipe ini:</p>
              <ul>
                <li>example.com/product/1/</li>
                <li>example.com/product/2/</li>
                <li>example.com/product/3/</li>
                <li>example.com/product/4/</li>
              </ul>

              <p>
                Biasanya segmen kedua dari URL dicadangkan untuk nama fungsi, tetapi dalam contoh di atas, ia diisi dengan ID produk.
                Untuk mengatasinya, Seme Framework memungkinkan Anda untuk memetakan ulang URL tersebut terhadap metode atau kelas Controller yang diinginkan.
              </p>
              <hr>
              <h2>Menyetel Perutean URI khusus</h2>
              <p>
                Aturan perutean ditentukan di <code>app/config/</code> Anda. Anda dapat mengatur perutean ini diterapkan ke dalam produksi, staging, atau pengembangan tergantung pada kebutuhan Anda.
              </p>
              <p>
                Pada setiap file konfigurasi, Seme Framework telah membuat bagian komentar untuk menulis ulang URI di bagian perutean.
              </p>
              <p>
                Pada setiap file yang dikonfigurasi, Seme Framework telah membuat bagian komentar untuk menulis ulang URI di bagian perutean.
              </p>
              <hr>
              <h2>Wildcards</h2>
              <p>Rute wildcard tipikal mungkin terlihat seperti ini:</p>
              <CodeSnippet src="4.0/configuration/routes/2" />

              <p>
                Dalam sebuah rute, <code>kunci array</code> berisi URI yang akan dicocokkan.
                Sedangkan pada <code>nilai array</code> berisi tujuan yang harus dirutekan ulang.
                Dalam contoh di atas, jika kata literal "produk" ditemukan di segmen pertama URL dan nomor ditemukan di segmen kedua.
                Maka kelas "katalog" dan metode "detail" akan digunakan.
              </p>

              <p>Anda dapat mencocokkan nilai literal atau Anda dapat menggunakan dua jenis wildcard:</p>
              <ul>
                <li><code>(:num)</code> akan cocok dengan segmen yang hanya berisi angka.</li>
                <li><code>(:any)</code> akan cocok dengan segmen yang berisi karakter apa pun.</li>
              </ul>

              <div class="message is-info">
                <div class="message-body">
                  <p><b>Catatan</b></p>
                  <p>Rute akan berjalan sesuai urutan yang ditentukan. Rute yang lebih tinggi akan selalu didahulukan dari yang lebih rendah.</p>
                </div>
              </div>

              <h3>Contoh</h3>
              <p>Berikut adalah beberapa URI - Konfigurasi pemetaan ulang rute pengontrol.</p>
              <CodeSnippet src="4.0/configuration/routes/3" />

              <p>
                URL yang berisi kata "produk" di segmen pertama akan dipetakan ulang ke kelas "products".
              </p>

              <CodeSnippet src="4.0/configuration/routes/4" />


              <p>URL yang berisi segmen produk/ojan akan dipetakan kembali ke kelas "produk" dan metode "detail". ID akan disetel ke "15".</p>

              <CodeSnippet src="4.0/configuration/routes/5" />

              <p>URL dengan "produk" sebagai segmen pertama, dan apa pun di segmen kedua akan dipetakan ulang ke kelas "katalog" dan metode "pencarian_produk".</p>

              <CodeSnippet src="4.0/configuration/routes/6" />

              <p>URL dengan "produk" sebagai segmen pertama, dan nomor di segmen kedua akan dipetakan ulang ke kelas "katalog" dan metode "detail" meneruskan kecocokan sebagai variabel ke fungsi.</p>

              <div class="message is-danger">
                <div class="message-body">
                  <p><b>Penting</b></p>
                  <p>Jangan gunakan garis miring di depan/di belakang.</p>
                </div>
              </div>

              <hr>
              <h3>Rute Cadangan</h3>
              <p>Ada dua rute yang cadangan yang sudah dipakai:</p>
              <CodeSnippet src="4.0/configuration/routes/7" />

              <br>

              <p>
                Rute ini menunjukkan kelas controller mana yang harus dimuat jika URI tidak berisi data, yang akan terjadi ketika orang memuat URL <code>root</code> Anda.
                Dalam contoh di atas, kelas "selamat datang" akan dimuat.
                Anda dianjurkan untuk selalu memiliki rute default jika tidak, halaman 404 akan muncul secara default.
              </p>
              <CodeSnippet src="4.0/configuration/routes/8" />

              <br>
              <p>
                Rute ini menunjukkan kelas pengontrol mana yang harus dimuat jika pengontrol yang diminta tidak ditemukan.
                Secara default akan dijalankan <code>app/controller/notfound.php</code>.
                Anda dapat mengubahnya jika perlu.
              </p>

              <div class="message is-danger">
                <div class="message-body">
                  <p><b>Penting</b></p>
                  <p>Code Rute cadangan harus berada pada sebelum rute wildcard.</p>
                </div>
              </div>

              <p>
                Rute cadangan lainnya adalah rute <code>rahasia admin</code>, pelajari selengkapnya tentang <DocLink to="/4.0/uri_routing/admin/">rute untuk admin</DocLink>.
              </p>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/configuration/session/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Pengaturan Session
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/configuration/environment/" class="btn">
              Pengaturan Environment
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Pengaturan Rute',
  description: 'Pelajari pengaturan rute dan pemetaan ulang rute di Seme Framework 4.'
}
</script>
