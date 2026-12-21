<template>
              <h1 class="">Tema Tampilan</h1>
              <p>
                Seme Framework support theme creation by separating the view into 2 different view parts, the reusable view component(s) and specific view component(s).
                Seme Framework telah menyediakan fitur untuk pembuatan tema tampilan untuk mempermudah dalam penyusunan tampilan HTML.
                Penyusunan tampilan HTML ini akan dipecah berdasarkan jumlah penggunaannya, seperti sering digunakan berulang kali (<em>reusable</em>) atau hanya digunakan 1 kali saja untuk tampilan tertentu (<em>specific</em>).
              </p>

              <h2 class="">Komponen Spesifik</h2>
              <p>
                Komponen spesifik merupakan tampilan yang hanya digunakan untuk halaman itu saja, hampir tidak pernah digunakan dihalaman lain.
                Pada Seme Framework, komponen spesifik biasanya disimpan pada folder sesuai dengan nama kelas Controller dan method-nya.
                Contoh kelas Controller <code>Produk</code> Method <code>detail</code>, maka file viewnya adalah <code>produk/detail/home.php</code>.
              </p>

              <h3 id="spesifik_js" class="">View Spesifik untuk JavaScript</h3>
              <p>
                Pada seme framework, setiap file JavaScript yang spesifik akan disimpan didalam file tampilan berkahiran <code>_bottom.php</code>.
                Contoh untuk kelas Controller <code>Produk</code> Method <code>detail</code>, maka file view khusus untuk javascriptnya adalah <code>produk/detail/home_bottom.php</code>.
              </p>

              <h3 class="">View Spesifik untuk Modal</h3>
              <p>
                <b>Modal</b> merupakan sebuah tampilan yang ada pada lapisan terdepan dan menutup tampilan yang ada, yang bertujuan untuk memberikan informasi tambahan terhadap pengguna.
                Dalam Seme Framework, penggunaan modal ini akan dipecah juga, karena <code>home.php</code> hanya akan dipergunakan untuk tampilan yang langsung tampil saja.
                Untuk itu setiap tampilan <b>Modal</b> akan disimpan didalam file tampilan berkahiran <code>_modal.php</code>.
                Contoh untuk kelas Controller <code>Produk</code> Method <code>detail</code>, maka file view khusus untuk <b>Modal</b>-nya adalah <code>produk/detail/home_modal.php</code>.
              </p>

              <h4>Contoh View Komponen Spesifik</h4>
              <p>
                Berikut ini adalah contoh ilustrasi struktur file dan direktori untuk view komponen yang spesifik dalam sebuah tema.
              </p>

              <CodeSnippet src="4.0/view/theme/1" />

              <h2 class="">Komponen <em>Reusable</em></h2>
              <p>
                Komponen <em>Reusable</em> adalah komponen yang sering digunakan berulangkali ketika menampilkan sebuah website.
                Contoh dari komponen yang sering digunakan didalam tampilan adalah bagian tag <code>head</code>, navigation bar, side menu, footer, dan komponen lainnya.
              </p>

              <h2 class="">Cara Kerja</h2>
              <p>
                Tema tampilan pada Seme Fraework berada didalam direktori <code>app/view</code>.
                Sementara untuk komponen <em>reusable</em> disimpan didalam <code>app/view/theme_name/page/html</code>.
                Kemudian untuk komponen <em>spesifik</em> disimpan didalam <code>app/view/theme_name/nama_controller/nama_method/home.php</code>.
              </p>

              <h3 id="requirement">Syarat Dasar Tema Tampilan</h3>
              <p>
                Seme Framework membutuhkan sebuah direktori untuk mengumpulan tema tampilan.
                Kemudian, sebuah tema tampilan dikatakan valid jika memiliki file <DocLink to="/4.0/view/script_json">script.json</DocLink>, <DocLink to="/4.0/view/theme_json">theme.json</DocLink> dan sebuah direktori <code>page</code> yang berisi file layout.
                Untuk lebih jelasnya bisa dilihat pada ilustrasi struktur file dan direktori dibawah ini.
              </p>
              <CodeSnippet src="4.0/view/theme/2" />

              <h4>Syarat Direktori Tema</h4>
              <p>
                Direktori Tema merupakan sebuah direktori yang ada didalam <code>app/view</code> dan nama dari direktori tersebut akan mewwakili nama tema.
                Syarat dari direktori ini adalah hanya memiliki <b>huruf kecil</b> kemudian bisa diikuti oleh <b>angka</b> dan atau <b>underscore</b>.
              </p>

              <h4 id="requirement_layout">Syarat File Layout</h4>
              <p>
                File <code>layout</code> merupakan sebuah file yang berisikan layout atau tata letak dari html.
                File layout ini merupakan file utama untuk menyimpan komponen <em>reusable</em>.
                Letak dari file layout ini <b>harus</b> didalam <code>app/view/theme_name/page/</code>.
                Kemudian barulah layout tersebut bisa dipanggil dengan menggunakan metode <DocLink to="/4.0/controller/loadlayout/">loadLayout()</DocLink>.
              </p>

              <h5>Contoh <em>Source Code</em> File Layout</h5>
              <p>
                Berikut ini adalah contoh <em>source code</em> untuk file layout <code>col-1.php</code>.
              </p>
              <CodeSnippet src="4.0/view/theme/3" />

              <h4>Syarat theme.json</h4>
              <p>
                File theme.json ini adalah salah satu syarat untuk pembuatan tema tampilan di Seme Framework.
                File ini akan menyimpan semua tag yang nantinya akan ada didalam tag HTML <code>head</code>.
                File ini diproses oleh metode <DocLink to="/4.0/controller/constructor/">Konstruktor kelas SENE_Controller</DocLink> dan di<em>outputkan</em> oleh metode <DocLink to="/4.0/controller/getadditional/">getAdditional()</DocLink>.
              </p>

              <h5>Contoh <em>Source Code</em> theme.json</h5>
              <p>
                Berikut ini adalah contoh <em>source code</em> untuk file <code>theme.json</code> untuk Seme Framework minimal versi 4.0.2.
              </p>
              <CodeSnippet src="4.0/view/theme/4" />
              <div class="message is-success">
                <div class="message-body">
                  <p><b>Pelajari selengkapnya</b></p>
                  <p>
                     Penggunaan kode <code>&#123;&#123;base_url&#125;&#125;</code> dan <code>&#123;&#123;cdn_url&#125;&#125;</code> untuk <DocLink to="/4.0/view/theme_json">theme.json</DocLink>.
                  </p>
                </div>
              </div>

              <h4>Syarat script.json</h4>
              <p>
                File script.json ini adalah salah satu syarat untuk pembuatan tema tampilan di Seme Framework.
                File ini akan menyimpan semua tag <code>script</code> yang nantinya akan disimpan pada <a href="https://stackoverflow.com/questions/30653081/why-scripts-at-the-end-of-body-tag#answer-30653102" target="_blank">bagian akhir halaman HTML <i class="fa fa-external-link"></i></a> sebelum tutup tag <code>body</code>.
                File ini diproses oleh metode <DocLink to="/4.0/controller/constructor/">Konstruktor kelas SENE_Controller</DocLink> dan di<em>outputkan</em> oleh metode <DocLink to="/4.0/controller/getjsfooter/">getJsFooter()</DocLink>.
              </p>

              <h5>Contoh <em>Source Code</em> script.json</h5>
              <p>
                Berikut ini adalah contoh <em>source code</em> untuk file <code>script.json</code> untuk Seme Framework minimal versi 4.0.2.
              </p>
              <CodeSnippet src="4.0/view/theme/5" />
              <div class="message is-success">
                <div class="message-body">
                  <p><b>Pelajari selengkapnya</b></p>
                  <p>
                     Penggunaan kode <code>&#123;&#123;base_url&#125;&#125;</code> dan <code>&#123;&#123;cdn_url&#125;&#125;</code> untuk <DocLink to="/4.0/view/script_json">script.json</DocLink>.
                  </p>
                </div>
              </div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/view/theme_json/" class="btn">
              <i class="fa fa-chevron-left"></i>
              theme.json
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/view/" class="btn">
              View
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Tema Tampilan',
  description: 'Pelajari selengkapnya tentang pembuatan tema tampilan beserta syarat tema tampilan untuk Seme Framework versi 4'
}
</script>
