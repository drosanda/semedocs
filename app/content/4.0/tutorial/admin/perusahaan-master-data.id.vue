<template>
                <h1 class="">Master Data Perusahaan</h1>
                <p>
                  Pada tutorial kali ini kita akan membuat master data perusahaan.
                  Master data perusahaan ini akan kita gunakan untuk mengelola data perusahaan.
                  Pada data ini juga kita akan coba implementasikan AJAX dan DataTable.
                </p>

                <div class="" style="padding: 7%;">
                  <img width="1173" height="774" src="/img/tutorial/admin/home-data-master-perusahaan.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
                </div>
                <p>
                  Untuk membuatnya, kita akan melalui tahapan-tahapan sebagai berikut:
                </p>
                <ol>
                  <li>Pembuatan table a_company dan sample isinya</li>
                  <li>Pembuatan concern dan model a_company</li>
                  <li>Penyesuaian JI_Controller untuk validasi dan API</li>
                  <li>Pembuatan controller untuk API dan view</li>
                  <li>Pembuatan view dan komponen HTML untuk datatable, form tambah dan edit, dan juga detail</li>
                  <li>Menambahkan ke menu sidebar</li>
                </ol>
                <p>
                  Kemudian untuk file yang akan diubah atau dibuat baru melingkupi:
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/1" />

                <h2 id="part1">Pembuatan table a_company dan sample isinya</h2>
                <p>
                  Pertama-tama kita akan membuat tabel baru untuk penyimpanan data <b>data master perusahaan</b>.
                  Data user pada tutorial kali ini akan disimpan dalam sebuah tabel bernama <code>a_company</code>.
                  Pastikan database sudah dibuat sebelumnya dan juga sudah terpilih.
                  Kemudian <i>Copy paste</i> kode SQL dibawah ini dan jalankan di <b>PhpMyAdmin</b> atau <b>MySQL</b> <i>query</i>-nya langsung untuk membuat tabel secara otomatis.
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/2" />

                <p>
                  Kemudian setelah itu, kita akan masukan 2 sample data perusahaan, <i>Copy paste</i> kode SQL dibawah ini dan jalankan di <b>PhpMyAdmin</b> atau <b>MySQL</b> <i>query</i>-nya langsung untuk menambahkan user admin baru.
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/3" />

                <h2 id="part3">Pembuatan concern dan model <code>a_company</code></h2>
                <p>
                  Setelah mengimport tabel <code>a_company</code> kedalam database, sekarang saatnya membuat <code>concern class</code> untuk tabel <code>a_company</code>.
                  Caranya buat file baru di <code>app/model/a_company_concern.php</code>, kemudian <i>copy paste</i> kode dibawah ini dan simpan perubahan pada file tersebut.
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/4" />

                <h3>Pembuatan Model a_company untuk PoV API Admin</h3>
                <p>
                  Kemudian sekarang membuat model a_company hanya untuk ruang lingkup <code>api_admin</code> saja. 
                  Ini berarti model yang ini hanya akan dipakai dibawah <code>controller/api_admin/</code>.
                  Hal ini dilakukan supaya kode dapat dimaintenance dengan mudah apabila nanti ada perubahan.
                  unutk itu buatlah file baru di <code>app/model/api_admin/a_company_model.php</code>, 
                  kemudian <i>copy paste</i> kode dibawah ini dan simpan perubahan pada file tersebut.
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/5" />

                <h3>Pembuatan Model a_company untuk PoV Admin</h3>
                <p>
                  Setelah PoV API Admin, selanjutnya kita akan membuat untuk Admin.
                  File model ini akan digunakan di <code>controller/admin/</code> saja.
                  Buat lagi file baru di <code>app/model/admin/a_company_model.php</code>,
                  kemudian <i>copy paste</i> kode dibawah ini dan simpan perubahan pada file tersebut.
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/6" />

                <h2>Penyesuaian kode di JI_Controller dan JI_Model</h2>
                <p>
                  Kelas JI_Controller merupakan kelas yang dipanggil oleh semua controller.
                  untuk itu, apabila ada method-method atau fungsi-fungsi yang ingin tersedia pada setiap kelas controller,
                  harus di definisikan disini.
                </p>
                <p>
                  <b>Contoh</b>: Fungsi untuk menampilkan JSON pada HTTP response untuk keperluan API itu pasti selalu ada untuk controller pada PoV API.
                </p>
                <p>
                  Sekarang kita ubah code pada <code>app/core/ji_controller.php</code>, menjadi seperti ini:
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/7" />

                <p>
                  Kemudian untuk file <code>app/core/ji_model.php</code>, buatlah menjadi seperti ini.
                </p>

                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/8" />

                <h2>Membuat Controller untuk halaman perusahaan master data</h2>
                <p>
                  Setelah selesai penyesuaian kode pada kelas core (JI_Controller dan JI_Model), sekarang kita akan membuat file baru untuk
                  halaman data master perusahaan.
                  Pada kelas controller kali ini akan ada <em>Point of View</em> (sudut pandang) yaitu <code>API_Admin</code> dan <code>Admin</code>.
                </p>

                <h3>Controller untuk PoV Admin</h3>
                <p>
                  Pada versi admin hanya digunakan untuk memanggil view saja, mari kita buat file di <code>app/controller/admin/perusahaan/masterdata.php</code>,
                  dan <em>copy</em> <em>paste</em> kode dibawah ini
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/9" />

                <h3>Controller untuk PoV API Admin</h3>
                <p>
                  Selanjutnya kita akan membuat untuk PoV <code>API_Admin</code>.
                  Pada PoV API admin, controller akan bertindak sebagai <em>middleware</em> sekaligus <em>data source</em>.
                  Buat file di <code>app/controller/api_admin/perusahaan/masterdata.php</code>,
                  lalu <em>copy</em> <em>paste</em> kode dibawah ini
                </p>

                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/10" />

                <h2>Membuat Komponen HTML dan View untuk Halaman Master Data Perusahaan</h2>
                <p>
                  Setelah controller sudah siap, kini saatnya untuk membuat komponen HTML seperti button dan lain-lain, juga 
                  halaman dari master data perusahaan itu sendiri beserta form untuk input dan edit data.
                </p>

                <h3>Pembuatan Komponen HTML</h3>
                <p>
                  Komponen yang pertama yang akan kita buat yaitu komponen filter button.
                  Buatlah file baru di <code>app/view/admin/page/component/filter_button.php</code>,
                  kemudian <em>copy paste</em> kode dibawah ini
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/11" />

                <p>
                  Selanjutnya komponen untuk button simpan yang akan digunakan oleh setiap isian form.
                  Buatlah file baru di <code>app/view/admin/page/component/simpan_button.php</code>,
                  kemudian <em>copy paste</em> kode dibawah ini
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/12" />

                <p>
                  Lalu kita buat komponen untuk list option di modul perusahaan saja, filenya ada di <code>app/view/admin/perusahaan/masterdata/_option_utype.php</code>,
                  kemudian <em>copy paste</em> kode dibawah ini
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/13" />

                <p>
                  Terakhir komponen untuk button simpan perubahan yang akan digunakan oleh setiap isian form.
                  Buatlah file baru di <code>app/view/admin/page/component/simpan_perubahan_button.php</code>,
                  kemudian <em>copy paste</em> kode dibawah ini
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/14" />

                <h3>View HTML untuk Home di Master Data Perusahaan</h3>
                <p>
                  Setelah selesai dengan komponen HTML, sekarang kita akan membuat viewnya yang akan digunakan untuk menampilkan data
                  master perusahaan dalam bentuk tabel.
                  Bukan hanya itu saja, pada halaman ini kita juga akan menambahkan filter berdasarkan kata kunci <em>keyword</em>
                  dan juga filter berdasarkan <em>Flag</em>.
                </p>
                <p>Akan ada 3 file yang akan dibuat untuk halaman ini, yaitu:</p>
                  <ol>
                    <li><code>home.php</code></li>
                    <li><code>home_modal.php</code></li>
                    <li><code>home_bottom.php</code></li>
                  </ol>
                <p>
                  Sekarang mari kita buat file baru di <code>app/view/admin/perusahaan/masterdata/home.php</code>,
                  seperti biasa <em>copy paste</em> kode dibawah ini.
                </p>

                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/15" />

                <p>
                  Selanjutnya kode untuk view modal. Pada file view modal ini digunakan untuk menyimpan komponen modal (<em>Pop Up</em>) menu pilihan
                  ketika baris data pada DataTable di klik.
                  Buatlah file baru di <code>app/view/admin/perusahaan/masterdata/home_modal.php</code>,
                  Kemudian <em>copy paste</em> kode dibawah ini.
                </p>

                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/16" />

                <p>
                  Terakhir kita akan membuat code JavaScript supaya datatablenya dapat tampil dan
                  datanya pun dapat terambil melalui API.
                  Begitu juga dengan fungsionalitas filternya.
                  Untuk itu buatlah file baru di <code>app/view/admin/perusahaan/masterdata/home_bottom.php</code>,
                  Kemudian <em>copy paste</em> kode dibawah ini.
                </p>

                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/17" />

                <h3>View HTML untuk Form Tambah Data Baru di Master Data Perusahaan</h3>
                <p>
                  Sekarang kita akan membuat kode HTML untuk menampilkan form input data di halaman Master Data Perusahaan.
                </p>
                <p>Akan ada 3 file yang akan dibuat untuk halaman ini, yaitu:</p>
                  <ol>
                    <li><code>baru.php</code></li>
                    <li><code>baru_modal.php</code></li>
                    <li><code>baru_bottom.php</code></li>
                  </ol>
                <p>
                  Sekarang mari kita buat file baru di <code>app/view/admin/perusahaan/masterdata/baru.php</code>,
                  seperti biasa <em>copy paste</em> kode dibawah ini.
                </p>

                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/18" />

                <p>
                  Sementara untuk file modal kita tidak pakai untuk saat ini, jadi cukup buat file baru saja di 
                  <code>app/view/admin/perusahaan/masterdata/baru_modal.php</code>,
                  dan biarkan isinya kosong.
                </p>

                <p>
                  Terakhir kita akan membuat code JavaScript untuk menyimpan data secara <em>Asynchronous</em>
                  dengan memanfaatkan keunggulan dari javascript.
                  Untuk itu buatlah file baru di <code>app/view/admin/perusahaan/masterdata/baru_bottom.php</code>,
                  Kemudian <em>copy paste</em> isinya dari kode dibawah ini.
                </p>

                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/19" />

                <h3>View HTML untuk Form Edit Data di Master Data Perusahaan</h3>
                <p>
                  Sekarang kita akan membuat kode HTML untuk menampilkan form untuk edit data di halaman Master Data Perusahaan.
                  Kenapa filenya kita pisah antara edit dan tambah data baru, supaya nanti ketika ada perubahanyang hanya bersifat pada edit saja
                  atau tambah baru saja, form HTML nya dapat di maintenance dengan mudah.
                </p>
                <p>Akan ada 3 file yang akan dibuat untuk halaman ini, yaitu:</p>
                  <ol>
                    <li><code>edit.php</code></li>
                    <li><code>edit_modal.php</code></li>
                    <li><code>edit_bottom.php</code></li>
                  </ol>
                <p>
                  Sekarang mari kita buat file baru di <code>app/view/admin/perusahaan/masterdata/edit.php</code>,
                  seperti biasa <em>copy paste</em> kode dibawah ini.
                </p>

                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/20" />

                <p>
                  Sementara untuk file modal kita tidak pakai untuk saat ini, jadi cukup buat file baru saja di 
                  <code>app/view/admin/perusahaan/masterdata/edit_modal.php</code>,
                  dan biarkan isinya kosong.
                </p>

                <p>
                  Terakhir kita akan membuat code JavaScript untuk mengisi nilai default dari hasil lookup data berdasarkan ID yang akan di edit.
                  Dan juga sama seperti pada JS di halaman tambah baru, disini juga akan mengimplementasikan
                  AJAX untuk penyimpanan datanya.
                  Selanjutnya kita tinggal membuat file baru di <code>app/view/admin/perusahaan/masterdata/edit_bottom.php</code>,
                  Kemudian <em>copy paste</em> isinya dari kode dibawah ini.
                </p>

                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/21" />

                <h3>View HTML untuk Detail Data di Master Data Perusahaan</h3>
                <p>
                  Terakhhir kita akan buat view untuk halaman detail data dari Master Data Perusahaan.
                </p>
                <p>Akan ada 2 file yang akan dibuat untuk halaman ini, yaitu:</p>
                  <ol>
                    <li><code>detail.php</code></li>
                    <li><code>detail_bottom.php</code></li>
                  </ol>
                <p>
                  Sekarang mari kita buat file baru di <code>app/view/admin/perusahaan/masterdata/detail.php</code>,
                  seperti biasa <em>copy paste</em> kode dibawah ini.
                </p>

                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/22" />

                <p>
                  Sementara untuk file bottom kita tidak pakai untuk saat ini, jadi cukup buat file baru saja di 
                  <code>app/view/admin/perusahaan/masterdata/detail_bottom.php</code>,
                  dan biarkan isinya kosong.
                </p>



                <h2>Menambahkan Modul Master Data Perusahaan Ke Menu</h2>
                <p>
                  Untuk menambahkan modul Master Data Perusahaan Ke Menu sidebar itu sangat mudah sekali.
                  Kita cukup isikan kode HTML list (&#x3C;li&#x3E;) dan unordered list (&#x3C;ul&#x3E;) beserta link pada isi listnya.
                  Namun lain hal cerita apabila kita telah menerapkan metode <em>Authorization</em> seperti RBAC, ACL, ataupun ABAC
                  Ini pasti akan menjadi tantangan tersendiri.
                </p>

                <p>
                  Karena sekarang kita belum menerapkan metode <em>Authorization</em> pada aplikasi yang kita bikin,
                  editlah file <code>app/view/admin/page/html/sidebar.php</code>, buatlah jadi seperti ini.
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/23" />

                <p>
                  Setelah selesai nanti bisa kita lihat, menu baru bernama perusahaan dan ada sub menu di bawahnya bernama master data perusahaan.
                </p>

                <h2>Selesai...!</h2>
                <p>
                  Untuk mencoba hasil dari tutorial ini, buka alamat <code>http://localhost/seme_framework/admin/logout</code> pada browser.
                  Harusnya akan muncul halaman login. Kemudian login dengan menggunakan username dan password pada tutorial sebelumnya.
                  Setelah itu <em>hover</em> pada menu sidebar (samping kiri), nanti akan muncul menu baru. Klik saja pada menu tersebut.
                </p>

                <div class="" style="padding: 7%;">
                  <img width="1173" height="769" src="/img/tutorial/admin/menu-data-master-perusahaan.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
                </div>

                <div class="" style="padding: 7%;">
                  <img width="1173" height="773" src="/img/tutorial/admin/baru-data-master-perusahaan.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
                </div>

                <div class="" style="padding: 7%;">
                  <img width="1173" height="773" src="/img/tutorial/admin/edit-data-master-perusahaan.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
                </div>

                <div class="" style="padding: 7%;">
                  <img width="1173" height="773" src="/img/tutorial/admin/detail-data-master-perusahaan.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
                </div>

  <div class="nav-bottom">
            <div class="nav-bottom-left">
              <DocLink to="/4.0/tutorial/admin/login/" class="btn">
                <i class="fa fa-chevron-left"></i>
                Tutorial: Admin Login
              </DocLink>
            </div>
            <div class="nav-bottom-right">
              <DocLink to="/4.0/tutorial/admin/introduction" class="btn">
                Tutorial: intro Admin
                <i class="fa fa-chevron-right"></i>
              </DocLink>
            </div>
          </div>
</template>

<script>
export const meta = {
  title: 'Modul Perusahaan',
  description: 'Tutorial kali ini membuat Modul Perusahaan di halaman admin menggunakan Seme Framework 4',
  name: 'Seme Framework 4 Tutorial'
}
</script>
