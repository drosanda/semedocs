<template>
              <h1 class="">Dasar-dasar MVC</h1>
              <p>
                MVC atau Model View Controller merupakan suatu metode pembangunan perangkat lunak yang memisahkan logika aplikasi menjadi beberapa bagian yang dasarkan pada fungsi suatu bagian tertentu.
                Penyusunan kode didalam Seme Framework akan berupa kelas, properti, dan metode dengan konsep yang sama dengan Pemrograman Berorientasi Objek.
              </p>
              <div class="message is-warning">
                <div class="message-body">
                  <p><b>Perhatian</b></p>
                  <p>Dalam penjelasan ini mungkin ada yang tidak sesuai dengan kaidah atau teori Pemrograman Berorientasi Objek (PBO).</p>
                  <p>Penjelasan ini hanyalah penjelasan singkat tentang penggunaan (<em>Best Practice</em>) dari Seme Framework yang menggunakan konsep Kelas dan Objek.</p>
                </div>
              </div>
              <p>
                Dalam tutorial ini, tidak ada praktek ngoding.
                Hanya ada pembahasan teori bagaimana penggunaan Seme Framework supaya tidak kaget.
                Kadang kala, programmer bingung untuk menggunakan Seme Framework ini, beberapa kode tidak terlihat mata tapi kodenya ada dan dituliskan ketika ngoding.
                Maka untuk menghindari hal tersebut, kita harus belajar memahami dulu bagaimana cara menyusun kode dengan Seme Framework.
              </p>

              <h2>Apa itu Model?</h2>
              <p><b>Model</b> merupakan bagian kode khusus yang berfungsi untuk melakukan komunikasi dari kode yang kita bangun terhadap database. Adapun isi dari model ini biasanya, untuk menarik data, menyimpan data, dan menghapus data dari database.</p>
              <h2>Apa itu View?</h2>
              <p><b>View</b> merupakan kumpulan kode yang khusus digunakan untuk mengeluarkan tampilan. Biasanya pada view ini berisi HTML, JavaScript, CSS, dan sedikit PHP yang hanya digunakan untuk mengeluarkan datanya saja.</p>

              <h2>Apa itu Controller?</h2>
              <p>
                <b>Controller</b> merupakan kode yang berisi sebagai jembatan dari <b>Model &amp; View</b>. Pada bagian ini biasanya berisikan kode PHP beserta logika didalamnya. Controller juga bisa diartikan sebagai identitas dari <i>HTTP Request</i> untuk sebuah halaman web.
              </p>
              <br>
              <img width="837" height="458" src="https://nyingspot.b-cdn.net/wp-content/uploads/2016/11/konsep-mvc-nyingspot.com_.png" />
              <p>Dengan pemecahan kode berdasarkan konsep MVC, diharapkan pembangunan aplikasi dapat lebih jelas dan sederhana sehingga lebih mudah untuk dikembangkan dan dikelola dari sisi kode maupun sisi alur proses.</p>

              <h2>Struktur Kelas</h2>
              <p>
                Kelas merupakan konsep penulisan kode dengan mengelompokan sekumpulan kode tertentu menjadi dua bagian utama, yaitu <b>Properti</b> dan <b>Metode</b>.
                Berikut ini adalah contoh bagan struktur kelas di Seme Framework.
              </p>

              <div class="table-responsive">
                <table class="table table-bordered table-fit-content">
                  <thead>
                    <tr>
                      <th>
                        [HAK_AKSES] Nama_Kelas
                      </th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>
                        [HAK_AKSES] <b><i>var</i></b> <span class="text-info">$nama_properti</span>;
                      </td>
                    </tr>
                    <tr>
                      <td>
                        [HAK_AKSES] <b><i>function</i></b> <span class="text-success">nama_metode()</span>;
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>


              <h3>Apa itu Properti pada kelas?</h3>
              <p>
                Properti pada kelas merupakan tempat penyimpanan nilai dari kelas tersebut. Properti kalau dalam pemrograman biasa, sering disebut dengan variabel.
              </p>
              <h4>Perbedaan Properti dengan Variabel</h4>
              <p>
                Properti adalah variabel yang tergabung dengan kelas itu sendiri.
                Sementara, variabel ketika didalam kelas hanya dapat digunakan dalam metode sebuah kelas.
              </p>
              <p>
                Contoh potongan kode untuk membedakan properti dan variabel.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-mvc/1" />

              <h3>Apa itu Metode pada kelas?</h3>
              <p>
                Metode dapat berisikan kumpulan kode atau logika yang ada pada suatu kelas.
              </p>

              <h3 id="hak_akses_kelas">Hak Akses pada kelas, properti, dan metode</h3>
              <p>Baik kelas, properti, ataupun metode memiliki 3 jenis <b>hak akses</b> yaitu:</p>
                <ol>
                  <li><b>Public</b></li>
                  <li><b>Private</b></li>
                  <li><b>Protected</b></li>
                </ol>
              <p>
                <b>Hak akses public</b> merupakan hak akses yang bisa diakses di manapun selama kode itu dipanggil.
                Pada umumnya hak akses public ini tidak dituliskan (deklarasikan) secara langsung.
                Jadi setiap Kelas, properti, ataupun metode yang tidak ada awalan public itu akan dianggap public.
              </p>
              <p>Contoh dalam kode</p>
              <CodeSnippet src="4.0/tutorial/basic-mvc/2" />

              <p>
                <b>Hak akses private</b> merupakan hak akses yang hanya bisa diakses didalam kelas tersebut.
                Hak akses ini memberikan sifat ekslusif dimana proses kode atau penyimpanan variabel didalam properti untuk tidak dapat diubah oleh pihak luar.
                Begitu juga dengan turunan kelasnya, baik kelas, properti, dan metode ketika memiliki hak akses private tidak dapat mengakses leluhurnya.
              </p>
              <p>Contoh dalam kode:</p>
              <CodeSnippet src="4.0/tutorial/basic-mvc/3" />
              <p>
                Dalam Seme Framework, hak akses private diberi awalan (prefix) undescore dua kali, contoh <code>$__privateVariabel</code>.
              </p>

              <p>
                <b>Hak akses protected</b> merupakan hak akses yang hanya bisa diakses didalam kelas tersebut dan turunannya. Perbedaan dengan hak akses private adalah hak akses private tidak mengizinkan siapapun mengeksekusi atau merubah properti dan metode yang ada pada kelas tersebut.
              </p>

              <h3>Pewarisan (<em>Inheritance</em>) pada Kelas</h3>
              <p>
                Kelas dapat diturunkan atau diwariskan supaya nilai dari properti ataupun logika yang ada pada metode tidak usah ditulis ulang.
                Dengan memanfaatkan pewarisan ini, penggunaan Seme Framework akan menyingkat proses pembuatan aplikasi.
                Karena sebagian kode yang menampung logika tertentu tinggal digunakan.
                Untuk penggunaan kembali kode yang sudah ada ini, disebut dengan Inheritance atau Pewarisan.
              </p>

              <h4>Cara atau perintah untuk menurunkan kelas</h4>
              <p>
                Untuk menurunkan sebuah kelas dari Seme Framework, menggunakan kode atau perintah <code>extends</code>.
                Dimana perintah <code>extends</code> ini akan mengacu kepada nama kelas yang menjadi orang tuanya (<em>Parent Class</em>).
              </p>

              <h4>
                Contoh koding pewarisan di Seme Framework.
              </h4>
              <p>
                Dalam Seme Framework ada kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>, yang mana kelas ini sudah dibuat sedemikian rupa supaya dapat digunakan kembali.
              </p>
              <p>
                Berikut ini adalah contoh kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> yang sudah ada didalam Seme Framework dan akan dijadikan orang tua (<em>parent class</em>) oleh kelas <code>Home</code>.
                Silahkan pahami potongan sebagian kodenya.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-mvc/4" />

              <p>
                Kemudian kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> ini akan diturunkan menjadi kelas <code>Home</code> untuk menampilkan halaman utama menggunakan Seme Framework.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-mvc/5" />

              <h3>Kode <code>$this</code></h3>
              <p>
                Penulisan kode <code>$this</code> ketika sedang dalam kelas controller, maka itu akan mengacu ke kelas controller.
                Begitupun ketika dalam kelas model, maka akan mengacu kedalam kelas model tersebut.
                Kode <code>$this</code> ini bisa memiliki banyak arti tergantung dimana kode ini dituliskan.
                Kondisi penulisan kode <code>$this</code> ini disebut dengan penulisan kode kontekstual.
                Dimana kode <code>$this</code> akan bergantung terhadap posisi penulisan kode ini berada.
              </p>
              <p>
                Dalam penjelasan saat ini kita akan fokus terhadap kelas <code>Home</code> dan kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> yang mana sudah dijelaskan dalam potongan kode diatas.
                Konteks <code>$this</code> dalam contoh kode diatas akan mengacu pada <b>method</b> atau <b>properti</b> baik dalam kelas <code>Home</code> maupun kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
              </p>
              <p>
                Setiap perintah <code>$this</code> isinya akan berbeda-beda tergantung kelas utama dan kelas yang di <code>extends</code>-nya.
                Yang mebedakannya adalah akan mengacu terhadap properti apabila tidak diakhiri dengan simbol kurung <code>()</code>.
                Dan akan mengarah ke metode apabila diakhiri dengan simbol kurung <code>()</code>.
              </p>
              <p>
                Untuk lebih jelasnya mari kita perhatikan dengan baik contoh penulisan kode <code>$this</code> dalam 2 konteks yang berbeda.
              </p>

              <h4>Contoh koding <code>$this</code> dalam konteks Controller</h4>
              <p>
                Berikut ini adalah contoh koding dalam konteks Controller.
              </p>

              <CodeSnippet src="4.0/tutorial/basic-mvc/6" />
              <p>
                Dalam contoh konteks ini, kode <code>$this-&#x3E;load</code> mengacu pada metode yang ada pada <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
              </p>

              <h4>Contoh koding <code>$this</code> dalam konteks Model</h4>
              <p>
                Berikut ini adalah contoh koding dalam konteks Model
              </p>

              <CodeSnippet src="4.0/tutorial/basic-mvc/7" />
              <p>
                Pada kodingan contoh Model, ada 2 perintah <code>$this</code>.
              </p>
              <ol>
                <li>
                  <p>
                    <code>$this</code> yang pertama mengacu pada properti <code>$db</code> yang ada di dalam <code>SENE_Model</code>.
                  </p>
                  <p>
                    Properti <code>$db</code> tidak ada dalam kelas <code>B_User_Model</code> karena properti tersebut adanya di <code>SENE_Model</code>.
                  </p>
                  <p>
                    Kemudian, properti <code>$db</code> itu mengacu terhadap kelas <code>SENE_MySQLi_Engine</code>.
                    Jadi, <code>SENE_Model</code> itu memiliki properti <code>$db</code> yang berisi <code>SENE_MySQLi_Engine</code>.
                  </p>
                  <p>
                    Begitu juga kodingan <code>$this-&#x3E;db-&#x3E;insert</code>, isi kodenya ada di dalam <code>SENE_MySQLi_Engine</code> bukan di dalam kelas <code>SENE_Model</code>.
                  </p>
                  <p>&nbsp;</p>
                </li>
                <li>
                  <p>
                    Sementara pada <code>$this</code> kedua, pada kodingan <code>$this-&#x3E;nama_tabel</code> mengacu pada properti <code>$nama_tabel</code> yang ada di dalam kelas <code>B_User_Model</code>. Kodingnya pun bisa kita lihat, karena ada didalam kelas yang sama.
                  </p>
                  <p>
                    Jadi, properti <code>$nama_tabel</code> itu tidak ada di dalam <code>SENE_Model</code> maupun <code>SENE_MySQLi_Engine</code>.
                  </p>
                </li>
              </ol>

              <div class="message is-info">
                <div class="message-body">
                  Pelajari selengkapnya tentang perutean di halaman <DocLink to="/4.0/uri_routing/">URI Routing</DocLink>
                </div>
              </div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/basic-php/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Basic PHP
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/basic-routing/" class="btn">
              Basic Routing
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Dasar-dasar MVC',
  description: 'Pelajari tutorial konsep MVC beserta cara penyusunan kodenya di Seme Framework 4',
  name: 'Seme Framework 4 Tutorial'
}
</script>
