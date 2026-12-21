<template>
              <h1 class="">Perutean URI (<em>URI Routing</em>)</h1>
              <p>Biasanya ada hubungan satu-ke-satu antara string URL dan kelas/metode pengontrol yang sesuai. Segmen dalam URI biasanya mengikuti pola ini:</p>
              <ul>
                <li><code>example.com/class/method/id/</code></li>
              </ul>
              <p>Namun, dalam beberapa kasus, Anda mungkin ingin memetakan kembali hubungan ini sehingga kelas/fungsi yang berbeda dapat dipanggil alih-alih yang terkait dengan URL.</p>

              <p>Misalnya, katakanlah Anda ingin URL Anda memiliki prototipe ini:</p>
              <ul>
                <li>example.com/product/1/</li>
                <li>example.com/product/2/</li>
                <li>example.com/product/3/</li>
                <li>example.com/product/4/</li>
              </ul>

              <p>Biasanya segmen kedua dari URL dicadangkan untuk nama fungsi, tetapi dalam contoh di atas, ia memiliki ID produk. Untuk mengatasinya, Seme Framework memungkinkan Anda untuk memetakan ulang pengendali URI.</p>
              <hr>

              <h2>Setting custom URI Routing</h2>
              <p>Aturan perutean ditentukan di <code>app/config/</code> Anda. Anda dapat menyetel perutean ini untuk diterapkan ke dalam produksi, staging, atau pengembangan bergantung pada kebutuhan Anda.</p>
              <p>Pada setiap file konfigurasi, Seme Framework telah membuat bagian komentar untuk menulis ulang URI di bagian perutean.</p>
              <p>Dan kemudian jika Anda membuka file konfigurasi, Anda akan melihat larik bernama <code>$routes</code> yang memungkinkan Anda menentukan kriteria perutean Anda sendiri. Rute dapat ditentukan menggunakan wildcard </p>
              <hr>

              <h2>Wildcards</h2>
              <p>Rute wildcard tipikal mungkin terlihat seperti ini:</p>
              <code class="language-php">
                $routes['product/:num'] = "catalog/product_lookup";
              </code>

              <p>Dalam sebuah rute, kunci larik berisi URI yang akan dicocokkan, sedangkan nilai larik berisi tujuan yang harus dirutekan ulang. Dalam contoh di atas, jika kata literal "produk" ditemukan di segmen pertama URL, dan nomor ditemukan di segmen kedua, kelas "katalog" dan metode "pencarian_produk" akan digunakan.</p>

              <p>Anda dapat mencocokkan nilai literal atau Anda dapat menggunakan dua jenis wildcard:</p>
              <ul>
                <li><code>(:num)</code> akan cocok dengan segmen yang hanya berisi angka.</li>
                <li><code>(:any)</code> akan cocok dengan segmen yang berisi karakter apa pun.</li>
              </ul>

              <p>Catatan: Rute akan berjalan sesuai urutan yang ditentukan. Rute dibaca dari yang paling awal dalam kode menuju paling akhir. Urutan rute paling akhir, akan menimpa urutan yang ada sebelumnya apabila memiliki kunci (<em>key</em>) yang sama.</p>

              <h3>Contoh</h3>
              <p>Berikut adalah beberapa contoh perutean:</p>
              <code>
                $routes['produk'] = "products";
              </code>
              <p>URL yang berisi kata "produk" di segmen pertama akan dipetakan ulang ke kelas "produk".</p>

              <code>$routes['produk/ojan'] = "products/detail/15";</code>

              <p>URL yang berisi segmen produk/ojan akan dipetakan kembali ke kelas "produk" dan metode "detail". ID akan disetel ke "15".</p>

              <code>
                $routes['product/(:any)'] = "catalog/product_lookup";
              </code>
              <p>URL dengan "produk" sebagai segmen pertama, dan apa pun di segmen kedua akan dipetakan ulang ke kelas "katalog" dan metode "pencarian_produk". </p>
              <code>
                $routes[&#x27;product/(:num)&#x27;] = &#x22;catalog/product_lookup_by_id/$1&#x22;;
              </code>
              <p>URL dengan &#x22;product&#x22; sebagai segmen pertama, dan nomor di segmen kedua akan dipetakan ulang ke kelas "katalog" dan metode "product_lookup_by_id" meneruskan kecocokan sebagai variabel ke fungsi.</p>


              <div class="message is-info">
                <div class="message-body">
                  <p>
                    Penting: jangan tambahkan garis miring (/) pada awalan atau akhiran .
                  </p>
                </div>
              </div>

              <hr>
              <h3>Reserved Routes (Rute Tercadang)</h3>
              <p>Ada dua rute yang Rute Tercadang didalam seme Framework, yaitu:</p>
              <code>
                $routes['home'] = 'home';
              </code>
              <br>
              <p>Rute ini menunjukkan kelas pengontrol mana yang harus dimuat jika URI tidak berisi data, yang akan terjadi ketika orang memuat URL root Anda. Dalam contoh di atas, kelas "selamat datang" akan dimuat. Anda dianjurkan untuk selalu memiliki rute default jika tidak, halaman 404 akan muncul secara default.</p>
              <code>
                $routes['notfound'] = 'notfound';
              </code>
              <br>
              <p>Rute ini menunjukkan kelas pengontrol mana yang harus dimuat jika pengontrol yang diminta tidak ditemukan. Secara default akan dijalankan <code>app/controller/notfound.php</code>. Anda dapat mengubahnya jika perlu.</p>

              <div class="message is-info">
                <div class="message-body">
                  <p>
                    Penting: Rute cadangan harus berada pada posisi paling awal sebelum rute global (<em>WildCards</em>).
                  </p>
                </div>
              </div>

              <p>Rute cadangan lainnya adalah rute rahasia admin. Silakan merujuk ke <DocLink to="/4.0/uri_routing/admin/">Rute untk Admin</DocLink> untuk menggunakan perutean rahasia admin.</p>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/" class="btn">
            <i class="fa fa-chevron-left"></i>
              Tutorial
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/uri_routing/admin/" class="btn">
              Uri Routing: Admin
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Perutean URI',
  description: 'Pelajari selengkapnya tentang the Perutean URI (URI Routing) of melalui dokumentasi Seme Framework versi 4.0.0.'
}
</script>
