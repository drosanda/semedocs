<template>
              <h1 class="">Dasar-dasar Perutean</h1>
              <p>
                Dalam Seme Framework ada yang disebut dengan perutean (<em>Routing</em>).
                Rute ini akan mengarahkan suatu alamat terhadap kelas Controller yang sudah dibuat.
                Jadi singkat ceritanya, rute ini akan digunakan untuk berpindah halaman.
              </p>

              <p>
                Dalam tutorial ini, tidak ada praktek ngoding.
                Hanya ada pembahasan teori bagaimana cara pembuatan halaman di Seme Framework supaya tidak bertanya-tanya bagaimana hubungan antara URL dengan kelas Controller di Seme Framework.
                Dan juga, dalam tutorial ini akan dibahas bagaimana halaman dapat menerima <b>suatu Nilai</b> dari parameter yang di lewatkan melalui alamat rute.
              </p>

              <p>
                Setelah berhasil <DocLink to="/4.0/downloads/" target="_blank">mendownload dan menginstall Seme Framework <i class="fa fa-window-restore"></i></DocLink> sehingga dapat dibuka melalui browser dengan alamat <code>http://localhost/seme_framework/</code>.
                Maka, sudah saatnya kita akan mempelajari kelas apa saja yang dieksekusi oleh Seme Framework ketika browser membuka alamat tersebut.
              </p>

              <img width="660" height="294" src="/img/first-run.png" alt="Seme Framework di Localhost menggunakan XAMPP" />
              <h2>Mengenal nama lain dari Alamat Rute</h2>
              <p>
                Alamat rute di pada ruang lingkup aplikasi berbasis web seringkali diistilahkan dengan <code>URL</code> atau <code>URI</code>.
                URL atau URI ini merupakan penyebutan nama lain dari Alamat Rute yang digunakan oleh Browser.
                Tetapi, antara URI dan URL ada bedanya. Berikut ini adalah perbedaanya.
              </p>
              <h3>Apa itu URL?</h3>
              <p>
                URL atau <em>Uniform Resource Locator</em> adalah alamat yang digunakan oleh browser untuk mengidentifikasi sumber daya yang ada di internet yang dituliskan dalam satu baris teks.
              </p>
              <p>
                URL merupakan bagian dari URI.
              </p>
              <p>
                URL menunjuk ke suatu halaman web yang tidak menggunakan <code>scheme</code> dan boleh tanpa menggunakan  <code>code fragment</code>.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-routing/1" />

              <h3>Apa itu URI?</h3>
              <p>
                URI atau <em>Uniform Resurce Identifier</em> digunakan browser untuk mengidentifikasi dokumen tunggal dan dituliskan dalam satu baris teks.
              </p>
              <p>
                URI digunakan untuk mengidentifikasi suatu <em>resource</em> dengan lokasi atau nama, ataupun keduanya.
              </p>
              <p>
                URL menunjuk ke suatu halaman web yang menggunakan <code>scheme</code> beserta menggunakan <code>code fragment</code> secara lengkap.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-routing/2" />

              <h2>Perutean Standar</h2>
              <p>
                Dalam Seme Framework ada perutean standar yaitu kelas Controller <code>Home</code> dan mengeksekusi metode <code>index()</code>.
                Kelas <code>Home</code> lokasi filenya harus ada di <code>app/controller/home.php</code>.
              </p>
              <p>
                Apabila nama filenya bukan <code>home.php</code>, atau letak filenya tidak berada di dalam direktori <code>app/controller</code> atau nama kelasnya bukan <code>Home</code>, atau tidak ada metode <code>index()</code> di dalam kelas tersebut.
                Sudah dipastikan Seme Framework akan <span class="text-danger">ERROR</span>. Entah itu menimbulkan <code>Error 404 Notfound</code> ataupun Error lainnya.
              </p>
              <p>
                Intinya, rute Seme Framework adalah rute yang dibangun berdasarkan isi dari alamat yang ada di dalam browser.
              </p>

              <h2>Pemetaan Rute</h2>
              <p>
                Supaya tidak bingung, Seme Framework mempermudah pemetaan rute dengan cara setiap alamat akan dipisahkan dalam beberapa segmen.
                Pemisahan ini dibatasi dengan penggunaan <code>garis miring (<b>/</b>)</code> yang ada pada alamat browser.
                Namun, harus hati-hati juga, segmentasi rute ini hanya berpengaruh terhadap alamat yang tertulis setelah <DocLink to="/4.0/globals/#base_url" target="_blank" title="Pelajari selengkapnya tentang fungsi global base_url() di Seme Framework">base_url <i class="fa fa-window-restore"></i></DocLink> .
                Lihat <DocLink to="/4.0/configuration/" target="_blank">pengaturan base_url di halaman pengaturan <i class="fa fa-window-restore"></i></DocLink>.
              </p>
              <h3>Segmentasi Alamat Rute</h3>
              <p>
                Diasumsikan nilai dari pengaturan <DocLink to="/4.0/globals/#base_url" target="_blank" title="Pelajari selengkapnya tentang fungsi global base_url() di Seme Framework">base_url <i class="fa fa-window-restore"></i></DocLink> adalah <code>localhost/sf/</code>.
                Maka, alamat setelah <code>localhost/sf/</code> akan menjadi dipisah menjadi beberapa segmen.
                Mari kita lihat contoh alamat URL.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-routing/3" />
              <p>Dari contoh tersebut akan dapat ditemukan 3 segmen yaitu:</p>
                <ol>
                  <li><b>produk</b>.</li>
                  <li><b>detail</b>.</li>
                  <li><b>rolciz_keju_gulung</b>.</li>
                </ol>
              <h4>Pemetaan Segmen Alamat terhadap kelas controller</h4>
              <p>Dari hasil penelaahan alamat segmen, dalam Seme Framework dapat dipetakan menjadi dua kasus alternatif yaitu:</p>
                <ol>
                  <li>
                    <p><b>Alternatif ke-1</b></p>
                    <p>
                      Segmen pertama <b>produk</b> akan mengarah kepada kelas <code>Produk</code> yang lokasi filenya berada di <code>app/controller/produk.php</code>.
                    </p>
                    <p>
                      Kemudian segmen kedua <b>detail</b> akan mengarah kepada metode <b>detail()</b> yang ada di dalam kelas <code>Produk</code>.
                    </p>
                    <p>
                      Dan segmen ketiga <b>rolciz_keju_gulung</b> akan mengarah kepada isi dari parameter metode <b>detail()</b> yang ada di dalam kelas <code>Produk</code>.
                    </p>
                    <p>&nbsp;</p>
                  </li>
                  <li>
                    <p><b>Alternatif ke-2</b></p>
                    <p>
                      Segmen pertama <b>produk</b> akan mengarah kepada folder atau direktori <code>app/controller/produk/</code>.
                    </p>
                    <p>
                      Kemudian segmen kedua <b>detail</b> akan mengarah kepada kelas <b>detail</b> yang berlokasi di <code>app/controller/produk/detail.php</code>.
                    </p>
                    <p>
                      Dan segmen ketiga <b>rolciz_keju_gulung</b> akan mengarah kepada metode <b>rolciz_keju_gulung()</b> dari kelas <code>detail</code>.
                    </p>
                  </li>
                </ol>
              <p>
                Baik dari <b>Alternatif ke-1</b> ataupun <b>Alternatif ke-2</b>, tidak ada yang salah. Seme Framework secara <b>otomatis</b> akan memilih pemetaan yang ada direktorinya terlebih dahulu (<b>Alternatif ke-2</b>).
                Apabila tidak ada direktori <b>produk</b> di dalam <code>app/controller</code>, maka Seme Framework akan menggunakan pemetaan <b>Alternatif ke-1</b>.
              </p>
              <p>
                Jadi dalam istilah bahasa pemrogramannya, Seme Framework akan menggunakan <b>Alternatif ke-2</b> kemudian <b>Alternatif ke-1</b> akan digunakan sebagai <code>fallback</code>.
              </p>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Tutorial
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/basic-static/" class="btn">
              Basic Static Page
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Perutean (Routing)',
  description: 'Mari kita pahami dan pelajari bagaimana cara Perutean (Routing) dengan Seme Framework',
  name: 'Seme Framework 4 Tutorial'
}
</script>
