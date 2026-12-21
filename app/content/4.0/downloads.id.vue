<template>
              <h1 class="">Download &amp; Install</h1>
              <p>
                Anda dapat mendownload Seme Framework dalam bentuk file <code>zip</code> atau <code>git clone</code> melalui Github.
              </p>

              <h2>Buka Github</h2>
              <p>
                Pertama-tama, buka halaman github <a href="https://github.com/drosanda/seme-framework" target="_blank">Seme Framework <i class="fa fa-external-link"></i></a>.
                Setelah muncul tampilan halaman github, klik tombol <code>code</code> yang warna <b>hijau</b>.
              </p>
              <img width="2398" height="1584" src="/img/downloads/seme-framework-github-page.png" alt="Halaman Seme Framework di Gitub" />


              <h3 id="1">1. Download dan Install dengan File Zip</h3>
              <p>
                Setelah tampil halaman github dan klik tombol hijau, nanti akan muncul tampilan pilihan untuk download file zip.
                Klik pilihan <b>download ZIP</b> untuk mendownload file ZIP.
              </p>
              <img width="2556" height="1140" src="/img/downloads/seme-framework-github-download.png" alt="pilihan download Seme Framework di Github" />

              <br>
              <h4 id="1_1">1.1. Extrak File Zip</h4>
              <p>
                Setelah di download, biasanya nama filenya bernama <code>seme-framework-master.zip</code>.
                Cari file hasil download tersebut, kemudian klik kanan, pilih <code>extract</code> atau <code>ekstrak</code> untuk mengeluarkan isi file didalam file zip.
              </p>

              <h5 id="1_1_a">1.1.a. Install di Windows menggunakan XAMPP</h5>
              <p>
                Sesuai dari halaman persyaratan, dalam contoh kali ini kita akan menggunakan XAMPP.
                Asumsikan XAMPP terinstall didalam drive <code>D:</code>.
                Maka, untuk tujuan <code>extract</code> file zipnya adalah:
              </p>
              <CodeSnippet src="4.0/downloads/1" />
              <p>
                Apabila belum ada folder <code>seme_framework</code>, buatlah terlebih dahulu. Setelah itu barulahekstrak file zip hasil download tadi kedalamnya.
              </p>

              <h5 id="1_1_b">1.1.b. Install di Mac menggunakan XAMPP</h5>
              <p>
                Sesuai dari halaman persyaratan, dalam contoh kali ini kita akan menggunakan XAMPP.
                Asumsikan XAMPP sudah terinstall, untuk tujuan <code>extract</code> file zipnya adalah:
              </p>
              <CodeSnippet src="4.0/downloads/2" />
              <p>
                Apabila belum ada direktori <code>seme_framework</code>, buatlah terlebih dahulu, setelah itu barulah ekstrak file zip hasil download tadi kedalamnya.
              </p>

              <h5 id="1_1_c">1.1.c. Install di Linux menggunakan XAMPP</h5>
              <p>
                Sesuai dari halaman persyaratan, dalam contoh kali ini kita akan menggunakan XAMPP.
                Asumsikan XAMPP sudah terinstall, untuk tujuan <code>extract</code> file zipnya adalah:
              </p>
              <CodeSnippet src="4.0/downloads/3" />
              <p>
                Apabila belum ada direktori <code>seme_framework</code>, buatlah terlebih dahulu, setelah itu barulah ekstrak file zip hasil download tadi kedalamnya.
              </p>

              <h3 id="2">2. Download dan Install dengan Git</h3>
              <p>
                Setelah tampil halaman github dan klik tombol hijau, nanti akan muncul tampilan URL (<code><u><b><em>git@git..</em></b></u></code>) link repositori Github-nya.
                Klik pada ikon sebelah URL untuk melakukan proses <code>copy</code>, sehingga nanti bisa di <code>paste</code> pada saat melakukan perintah <code>git clone</code>.
              </p>
              <img width="2556" height="1140" src="/img/downloads/seme-framework-github-download.png" alt="pilihan download Seme Framework di Github" />

              <br>

              <h4 id="2_1">2.1. untuk Windows</h4>
              <p>
                Sesuai dari halaman persyaratan, pastikan <b>XAMPP</b> dan <b>git</b> sudah terinstall di windows.
                Asumsikan XAMPP terinstall didalam drive <code>D:</code>.
                Pertama-tama buka <code>CMD</code> atau <code>CMDER</code> atau aplikasi teminal lain seperti <code>PowerShell</code>.
                Setelah itu ketikan perintah berikut ini:
              </p>
              <CodeSnippet src="4.0/downloads/4" />

              <h5 id="2_2">2.2. untuk Mac</h5>
              <p>
                Sesuai dari halaman persyaratan, pastikan <b>XAMPP</b> dan <b>git</b> sudah terinstall di Mac.
                Pertama-tama buka <code>terminal</code>, kemudian setelah itu ketikan perintah berikut ini:
              </p>
              <CodeSnippet src="4.0/downloads/5" />

              <h5 id="2_3">2.3 untuk Linux</h5>
              <p>
                Sesuai dari halaman persyaratan, pastikan <b>XAMPP</b> dan <b>git</b> sudah terinstall di Linux.
                Pertama-tama buka <code>terminal</code>, kemudian setelah itu ketikan perintah berikut ini:
              </p>
              <CodeSnippet src="4.0/downloads/6" />

              <h2>Percobaan</h2>
              <p>
                Untuk mencoba hasil install-nya, pastikan Apache pada XAMPP telah dijalankan.
                Setelah itu, buka aplikasi web browser seperti Google Chrome atau Firefox atau Micorsoft Edge.
                Kemudian isikan <code>localhost/seme_framework</code> pada kotak alamat aplikasi web browser.
                Apabila hasilnya sama seperti pada screenshot dibawah ini, berarti proses instalasi Seme Framework telah selesai.
              </p>

              <img width="660" height="294" src="/img/first-run.png" alt="Seme Framework di Localhost menggunakan XAMPP" />
              <p>
                Apabila ada error atau kesulitan dalam proses instalasi, silakan buka <a href="https://github.com/drosanda/seme-framework/issues/new?assignees=&labels=documentation&template=documentation.md&title=Documentation+Issue+%2F+Request+%2F+Fix" target="_blank">isu baru <i class="fa fa-external-link"></i></a> di github.
              </p>

              <h2>Mencoba Contoh yang telah berjalan</h2>
              <p>Berikut adalah daftar contoh kerja yang menggunakan Kerangka Seme. Anda dapat mengkloning atau mengunduh dengan mengklik tautan berikut:</p>
              <ul>
                <li><a href="https://github.com/drosanda/seme_adminhtml" target="_blank">Admin HTML template</a></li>
                <li><a href="https://github.com/drosanda/address-id-api" target="_blank">API Address Provider (ID)</a></li>
                <li><a href="https://github.com/drosanda/bank-id-api" target="_blank">API Address Provider (ID)</a></li>
                <li><a href="https://github.com/drosanda/seme_landing" target="_blank">Landing Page</a></li>
                <li><a href="https://github.com/drosanda/semesid" target="_blank">Sistem Informasi Desa</a></li>
              </ul>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/requirements" class="btn">
            <i class="fa fa-chevron-left"></i>
              Persyaratan
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/directory_structure" class="btn">
              Struktur File dan Direktory
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Download dan Instal',
  description: 'Pelajari selengkapnya tentang cara download dan instal Seme Framework 4'
}
</script>
