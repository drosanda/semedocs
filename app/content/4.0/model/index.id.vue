<template>
            <h1 class="">Model</h1>
            <p>
              Kelas Model dalam Seme Framework merupakan kumpulan kode yang dibuat secara <code>manual</code> untuk berinteraksi dengan sistem database yang diturunkan dari kelas <code>SENE_Model</code> atau dari turunannya.
              Dengan dipisahkannya logika utama dengan logika untuk komunikasi dengan sistem database, diharapkan dapat meningkatkan <a href="https://en.wikipedia.org/wiki/Reusability" target="_blank">reusability <i class="fa fa-external-link"></i></a> dan kerapihan penempatan file kode sumber.
            </p>

            <h2>Daftar Isi</h2>
            <ul>
              <li>
                <DocLink to="/4.0/model/#syarat_ketentuan">Syarat dan Ketentuan</DocLink>
                <ul>
                  <li>
                    <DocLink to="/4.0/model/#syarat_ketentuan_lokasi">Lokasi</DocLink>
                  </li>
                  <li>
                    <DocLink to="/4.0/model/#aturan_penamaan">Aturan Penamaan</DocLink>
                  </li>
                  <li>
                    <DocLink to="/4.0/model/#one_on_one">1 kelas dalam 1 file</DocLink>
                  </li>
                  <li>
                    <DocLink to="/4.0/model/#turunan_kelas">Turunan Kelas</DocLink>
                  </li>
                </ul>
              </li>
              <li>
                <DocLink to="/4.0/model/#SENE_Model">SENE_Model</DocLink>
                <ul>
                  <li>
                    <DocLink to="/4.0/model/#SENE_Model_sinopsis">Sinopsis Kelas</DocLink>
                  </li>
                  <li>
                    <DocLink to="/4.0/model/#properti_db">$db</DocLink>
                  </li>
                </ul>
              </li>
              <li>
                <DocLink to="/4.0/model/#query_builder">Query Builder</DocLink>
                <ul>
                  <li>
                    <DocLink to="/4.0/model/#kelebihan">Kelebihan</DocLink>
                  </li>
                  <li>
                    <DocLink to="/4.0/model/#kekurangan">Kekurangan</DocLink>
                  </li>
                  <li>
                    <DocLink to="/4.0/model/#cara_pengunaan">Cara Penggunaan</DocLink>
                  </li>
                  <li>
                    <DocLink to="/4.0/model/#debug_sql">Debugging</DocLink>
                  </li>
                </ul>
              </li>
            </ul>

            <h2 id="syarat_ketentuan">Syarat dan Ketentuan</h2>
            <p>
              Berikut ini adalah syarat dan ketentuan yang harus dipenuhi ketika ingin menggunakan kelas Model dengan benar supaya dapat berjalan dengan baik.
            </p>

            <h3 id="syarat_ketentuan_lokasi">Lokasi</h3>
            <p>
              Semua file model di simpan di dalam direktori <code>app/model</code>.
            </p>

            <h4>Pembuatan Direktori</h4>
            <p>
              Pembuatan direktori untuk model diperbolehkan selama masih di dalam <code>app/model</code>.
            </p>

            <h4>Struktur File dan Direktori Kelas Model</h4>
            <p>
              Berikut ini adalah contoh ilustrasi lokasi file dan direktori untuk kelas model
            </p>
            <CodeSnippet src="4.0/model/index/2" />

            <h3 id="aturan_penamaan">Aturan Penamaan</h3>
            <p>
              Ada beberapa aturan untuk penamaan kelas model. Namun biasanya, 1 kelas model merepresentasikan 1 tabel pada sistem database.
              Nama kelas dan nama file harus identik tapi tidak harus sama dalam kapitalisasi huruf (<em>lowercase</em> &amp; <em>uppercase</em>).
              Aturan penamaan ini dibuat supaya kegunaan, nama file dan kelas model tidak ambigu.
            </p>

            <h4>Nama File</h4>
            <p>
              Untuk nama file, sesuaikan dengan nama tabel dan diberi akhiran <code>_model.php</code>.
              Nama file hanya boleh menggunakan huruf kecil (<em>lowercase</em>), angka dan underscore sebagai pemisah.
              Tapi tidak boleh diawali oleh angka dan underscore.
              Contoh nama tabelnya <code>b_user</code> jadi nama file modelnya <code>b_user_model.php</code>.
            </p>

            <h4>Nama Kelas</h4>
            <p>
              Nama kelas sesuaikan dengan nama tabel dan diberi akhiran <code>_Model</code>.
              Nama kelas hanya boleh menggunakan huruf, angka, dan underscore sebagai pemisah.
              Tapi tidak boleh diawali dengan angka atau underscore.
              Setiap awalan huruf dan atau setelah pemisah underscore dimulai dengan huruf kapital (<em>uppercase</em>).
              Contoh nama tabelnya <code>b_user</code> jadi nama kelas modelnya <code>B_User_Model</code>.
            </p>

            <h3 id="one_on_one">Jumlah Kelas dalam 1 file</h3>
            <p>
              Kelas model di Seme Framework hanya boleh menampung <b>1 kelas model</b> dalam <b>1 file</b> model.
              Contoh untuk tabel <code>b_user</code> pada file model <code>b_user_model.php</code> hanya memiliki kelas <code>B_User_Model</code>, tidak ada kelas model lainnya dalam satu file yang sama.
            </p>

            <h3 id="turunan_kelas">Turunan Kelas</h3>
            <p>
              Model harus menurunkan kelas dengan kode <code>extends</code> dari kelas <code>SENE_Model</code>.
              Begitupun juga ketika menggunakan fitur <DocLink to="/4.0/core/model/">Core <i class="fa fa-window-restore"></i></DocLink>, kelas model core harus menurunkan dengan cara yang sama.
            </p>

            <h4>Konstruktor</h4>
            <p>
              Setiap kelas model wajib mendeklarasikan <code>konstruktor kelas</code> dan <code>costructor parent</code>-nya.
            </p>

            <CodeSnippet src="4.0/model/index/5" />

            <h2 id="SENE_Model">Kelas SENE_Model</h2>
            <p>
              Kelas SENE_Model merupakan kelas dasar yang telah memiliki berbagai fungsi (metode) didalamnya untuk keperluan komunikasi dengan sistem databse untuk pembangunan aplikasi berbasis web menggunakan Seme Framework.
              Ada banyak metode dan properti yang telah tersedia pada kelas SENE_Model ini.
            </p>

            <h3 id="SENE_Model_sinopsis">Sinopsis Kelas SENE_Model</h3>
  					<p>
              Berikut ini adalah sinopsis atau gambaran isi kelas SENE_Model.
            </p>

            <CodeSnippet src="4.0/model/index/3" />

  					<h3 id="properti_db">Properti $db</h3>
  					<p>
              Properti <code>$db</code> pada kelas SENE_Model berisikan properti dan metode untuk berinteraksi dengan sistem database.
              Adapun tujuan dari properti kelas ini adalah menghasilkan kode <code>SQL</code> yang cocok terhadap sistem database tertentu tanpa perlu menghafal kode <code>SQL</code>.
              Didalam properti ini juga ada kumpulan metode untuk melakukan proses Query Builder.
            </p>

  					<h2 id="query_builder">Query Builder</h2>
            <p>
              Query Builder merupakan <b>kumpulan metode</b> yang ada pada properti <code>$db</code> di dalam kelas <code>SENE_Model</code> yang dapat digunakan untuk menyusun kode <code>SQL</code>.
              Metode ini dapat digunakan secara berantai, dan diakhiri oleh <b>metode pengakhiran</b> seperti <DocLink to="/4.0/model/get/" target="_blank">get <i class="fa fa-window-restore"></i></DocLink>, atau <DocLink to="/4.0/model/get_first/" target="_blank">get_first <i class="fa fa-window-restore"></i></DocLink>, atau <DocLink to="/4.0/model/insert/" target="_blank">insert <i class="fa fa-window-restore"></i></DocLink>, atau <DocLink to="/4.0/model/insert/" target="_blank">update <i class="fa fa-window-restore"></i></DocLink>, atau <DocLink to="/4.0/model/delete/" target="_blank">delete <i class="fa fa-window-restore"></i></DocLink>.
            </p>

            <h3 id="kelebihan">Kegunaan Query Builder</h3>
            <p>Berikut ini adalah beberapa kegunaan dengan menggunakan query builder:</p>
              <ul>
                <li>
                  Mempercepat dan mempermudah proses pembuatan kelas model di Seme Framework.
                </li>
                <li>
                  Tidak usah menghafal urutan pengkodisian kode SQL. Query Builder urutan kondisinya bebas, selama diakhiri oleh metode pengakhiran.
                </li>
                <li>
                  Tidak usah ganti kode ketika ganti sistem database. Kode <code>SQL</code> untuk setiap sistem database berbeda. Dengan Query Builder ini akan otomatis memilihkan kode SQL yang cocok dengan sistem database yang dipakai.
                </li>
              </ul>
            <h3 id="kekurangan">Kelemahan Query Builder</h3>
            <p>Berikut ini adalah beberapa kelemahan dengan menggunakan query builder:</p>
              <ul>
                <li>
                  Query Builder terbatas, tidak sebebas query <code>SQL</code> secara manual.
                </li>
                <li>
                  Query Builder tidak dapat menjalankan query yang sangat kompleks.
                </li>
              </ul>
            <p>
              Meskipun ada kelemahannya, Seme Framework telah menyediakan metode khusus sebagai alternatif untuk mengeksekusi kode <code>SQL</code> secara manual, yaitu dengan menggunakan metode <DocLink to="/4.0/model/query/">Query <i class="fa fa-window-restore"></i></DocLink>.
            </p>

            <h3 id="cara_pengunaan">Cara Menggunakan Query Builder</h3>
            <p>
              Berikut ini adalah beberapa cara penggunaan untuk Query Builder.
            </p>
            <CodeSnippet src="4.0/model/index/4" />

  					<h3 id="debug_sql">Debug SQL</h3>
  					<p>
              Seme Framework memiliki fitur atau penanda (<em>flag</em>) untuk melakukan debug terhadap query atau kode <code>SQL</code> yang dilakukan. Cukup menambahkan penanda 1 pada akhir parameter dari setiap metode yang digunakan.
            </p>
  					<ul>
  						<li>$this-&#x3E;db-&#x3E;get(&#x27;object&#x27;,<code>1</code>)</li>
  						<li>$this-&#x3E;db-&#x3E;get_first(&#x27;object&#x27;,<code>1</code>)</li>
  						<li>$this-&#x3E;db-&#x3E;insert($this-&#x3E;table,$di,0,<code>1</code>)</li>
  						<li>$this-&#x3E;db-&#x3E;update($this-&#x3E;table,<code>1</code>);</li>
  						<li>$this-&#x3E;db-&#x3E;delete($this-&#x3E;table,<code>1</code>);</li>
  					</ul>

  <div class="nav-bottom">
        <div class="nav-bottom-left">
          <DocLink to="/4.0/globals/" class="btn">
          <i class="fa fa-chevron-left"></i>
            Variabel Global
          </DocLink>
        </div>
        <div class="nav-bottom-right">
          <DocLink to="/4.0/model/between/" class="btn">
            Metode between
            <i class="fa fa-chevron-right"></i>
          </DocLink>
        </div>
      </div>
</template>

<script>
export const meta = {
  title: 'Kelas Model',
  description: 'Pelajari selengkapnya tentang Kelas Model of melalui dokumentasi Seme Framework versi 4.0.0.'
}
</script>
