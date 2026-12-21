<template>
              <h1 class="">Dasar-dasar pembuatan Halaman Statis</h1>
              <p>
                Setelah mempelajari <DocLink to="/4.0/tutorial/basic-routing/" target="_blank">perutean <i class="fa fa-window-restore"></i></DocLink>, kita akan belajar membuat halaman statis dan berpindah antar halaman tersebut
                Sebelum memulai tutorial ini, pastikan sudah <DocLink to="/4.0/downloads/" target="_blank">menginstall dan menjalankan <i class="fa fa-window-restore"></i></DocLink> Seme Framework.
                Diasumsikan Seme Framework berjalan menggunakan <code>XAMPP</code> dan diinstall di <code>D:/XAMPP/htdocs/seme_framework</code>.
                Kemudian buka aplikasi Atom IDE, VsCode atau notepad++. Setelah itu pilih <code>file / Open Directory</code> dan arahkan ke tempat folder atau direktori instalasi Seme Framework.
              </p>

              <h2>Menyetel pengaturan base_url()</h2>
              <p>
                Sebelum melanjutkan, periksa dulu nilai dari variabel <code>$site</code> pada file <code>app/config/development.php</code>, pastikan nilainya <code>http://localhost/seme_framework/</code>.
                Untuk lebih jelasnya lihat contoh pengaturannya.
              </p>

              <CodeSnippet src="4.0/tutorial/basic-static/1" />

              <h2>Membuat Controller Produk</h2>
              <p>
                Buat file baru di dalam <code>app/controller/produk.php</code> untuk membuat Controller produk.
                Kemudian, tuliskan kode ini didalam file <code>produk.php</code> dan simpan.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-static/2" />
              <p>
                Setelah itu buka Browser, kemudian buka alamat <code>localhost/seme_framework/produk/</code> dan tekan enter untuk membuka halaman tersebut. Apabila, muncul tulisan seperti yang ada dicontroller berarti anda telah berhasil halaman baru.
              </p>

              <h3>Merubah isi Controller Home</h3>
              <p>
                Sekarang kita akan mencoba untuk menambahkan link dengan tag <code>&#x3C;a href=&#x22;...&#x22;&#x3E;...&#x3C;/a&#x3E;</code> supaya dapat mengarah ke halaman Produk.
                Untuk itu, kita akan merubah file <code>app/controller/home.php</code> kemudian ubah isi file tersebut menjadi sama seperti contoh kode dibawah ini.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-static/3" />
              <p>
                Setelah itu buka Browser, kemudian buka alamat <code>localhost/seme_framework/</code> dan tekan enter untuk membuka halaman tersebut. Apabila, muncul tulisan seperti yang ada di controller home berarti anda telah berhasil merubah controller Home.
              </p>

              <h3>Menambah <em>List</em> Produk</h3>
              <p>
                Sekarang kita akan menambahkan list produk, yaitu produk A dan produk B untuk ilustrasi.
                Dan tidak lupa juga untuk menambahkan link kembali ke halaman utama juga dengan tag <code>&#x3C;a href=&#x22;...&#x22;&#x3E;...&#x3C;/a&#x3E;</code>.
                Untuk itu buka file <code>app/controller/produk.php</code> dan ganti isinya seperti contoh kode dibawah ini.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-static/4" />
              <p>
                Setelah itu buka Browser, kemudian buka alamat <code>localhost/seme_framework/produk/</code> dan tekan enter untuk membuka halaman tersebut. Apabila, muncul tulisan seperti yang ada di controller home berarti anda telah berhasil merubah controller Home.
              </p>

              <h2>Membuat contoh halaman lanjutan</h2>
              <p>
                Sekarang kita akan mencoba membuat contoh halaman lanjutan untuk produk, yaitu halaman detail produk.
              </p>

              <h3>Merubah isi Controller <code>Home</code></h3>
              <p>
                Sekarang kita akan mencoba untuk menambahkan judul dengan tag <code>&#x3C;h1&#x3E;...&#x3C;/h1&#x3E;</code> dan <code>&#x3C;p&#x3E;...&#x3C;/p&#x3E;</code> untuk sub judulnya.
                Untuk itu, kita akan merubah file <code>app/controller/home.php</code> kemudian ubah isi file tersebut menjadi sama seperti contoh kode dibawah ini.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-static/5" />
              <p>
                Setelah itu buka Browser, kemudian buka alamat <code>localhost/seme_framework/</code> dan tekan enter untuk membuka halaman tersebut. Apabila, muncul tulisan seperti yang ada di controller home berarti anda telah berhasil merubah controller Home.
              </p>

              <h3>Menambahkan Detail Produk</h3>
              <p>
                Sekarang kita akan menambahkan 2 metode baru, yaitu metode <code>a()</code> dan <code>b()</code> pada kelas <code>Produk</code>.
                Sekarang ganti isi file <code>app/controller/produk.php</code> dengan kode sumber seperti dibawah ini.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-static/6" />
              <p>
                Setelah itu buka Browser, kemudian buka alamat <code>localhost/seme_framework/produk/</code> dan tekan enter untuk membuka halaman tersebut. Apabila, muncul tulisan seperti yang ada di controller home berarti anda telah berhasil merubah controller Home.
              </p>

              <h2>Menggunakan Direktori Produk</h2>
              <p>
                Sekarang kita akan mencoba membuat contoh halaman produk dengan menggunakan direktori.
              </p>

              <h3>Buat direktori <code>Produk</code></h3>
              <p>
                Pertama-tama, buat direktori <code>produk</code> didalam <code>app/controller</code>.
              </p>

              <h3>Pindahkan controller <code>produk</code></h3>
              <p>
                Kemudian, pindahkan controller <code>app/controller/produk.php</code> ke dalam direktori <code>app/controller/produk/produk.php</code>.
              </p>

              <h3>Ganti nama file dan nama kelas controller <code>Produk</code></h3>
              <p>
                Setelah itu ganti nama kelas dan controller <code>Produk</code> menjadi <code>Home</code>, begitu juga dengan nama filenya menjadi <code>app/controller/produk/home.php</code>
                Untuk lebih lengkapnya, bisa lihat contoh kode dibawah ini.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-static/7" />

              <h3>Pergeseran Peta Segmen URL</h3>
              <p>
                Ketika kita menggunakan direktori untuk produknya, maka segmen URL pun berubah.
                Dari asalnya merujuk pada metode didalam kelas produk, setelah menggunakan direktori maka link produk detail akan merujuk pada sebuah kelas bukan metode.
                Pada contoh kali ini, kelas yang ditunjuk adalah <code>kelas A</code> dan <code>kelas B</code> didalam direktori <code>produk</code>.
              </p>

              <h3>Membuat Kelas A</h3>
              <p>
                Sekarang kita akan membuat kelas A untuk detail produk A, buat file baru dan simpan didalam <code>app/controlller/produk/a.php</code>.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-static/8" />

              <h3>Membuat Kelas B</h3>
              <p>
                Sekarang kita akan membuat kelas B untuk detail produk B, buat file baru dan simpan didalam <code>app/controlller/produk/b.php</code>.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-static/9" />

              <p>
                Setelah itu buka Browser, kemudian buka alamat <code>localhost/seme_framework/produk/</code> dan tekan enter untuk membuka halaman tersebut. Apabila, muncul tulisan seperti yang ada di controller home berarti anda telah berhasil merubah controller Home.
              </p>

              <h2>Kesimpulan</h2>
              <ul>
                <li>
                  Dari tiga contoh diatas, dapat disimpulkan bahwa Seme Framework secara otomatis dapat menentukan pemetaan Alamat URL secara otomatis.
                </li>
                <li>
                  Untuk membuat halaman harus ada 2 tahap ini.
                  <ol>
                    <li>
                      Membuat file baru untuk view.
                    </li>
                    <li>
                      Kemudian untuk kelas Controller-nya:
                      <ul>
                        <li>
                          buat kelas controller baru, kemudian panggil view-nya, atau
                        </li>
                        <li>
                          Ubah di Controller-nya, Tambahkan metode <code>function</code> baru, kemudian panggil view-nya, atau
                        </li>
                        <li>
                          Ubah di Controller-nya, ubah metode / <code>function</code> yang sudah ada, kemudian panggil view-nya.
                        </li>
                      </ul>
                    </li>
                  </ol>
                </li>
              </ul>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/basic-routing/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Basic Routing
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/" class="btn">
              Tutorial
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Pembuatan Halaman Statis',
  description: 'Pelajari tentang tutorial pembuatan halaman statis pada Seme Framework 4 beserta perpindahan antar halaman.',
  name: 'Seme Framework 4 Tutorial'
}
</script>
