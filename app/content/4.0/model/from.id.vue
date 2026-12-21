<template>
              <h1 class="">Metode From</h1>
              <p>
                Metode <code>from</code> digunakan untuk menandai tabel yang akan diambil datanya.
                Metode ini bagian dari <b>Query Builder</b> yang dapat digunakan untuk menyusun kode <code>SQL FROM</code>.
              </p>
              <h2>Bentuk Umum</h2>
              <p>
                Berikut ini adalah bentuk metode <code>from</code> dari properti <code>$db</code> di <code>SENE_Model</code>.
              </p>
              <CodeSnippet src="4.0/model/from/1" />

              <h3>Parameters</h3>
              <p>
                Metode ini memiliki 1 parameter wajib yaitu $table_name.
              </p>

              <h4>$table_name</h4>
              <p>
                Nilai dari parameter <b>$table_name</b> dapat berisi nama tabel yang akan diambil datanya.
              </p>

              <h4>$table_alias</h4>
              <p>
                Nilai dari parameter <b>$table_alias</b> dapat berisi nama alias tabel.
                Dalam Seme Framework alias ini wajib diisi ketika akan menggunakan metode <DocLink to="/4.0/model/join/">join</DocLink>.
              </p>

              <h2>Contoh Penggunaan</h2>
              <p>
                Berikut ini adalah contoh penggunaan untuk metode from pada file model <code>blog_model.php</code>.
              </p>

              <CodeSnippet src="4.0/model/from/2" />

              <h2>Referensi Luar</h2>
              <p>Berikut ini adalah referensi luar yang digunakan dalam dokumen ini:</p>
                <ul>
                  <li>
                    <a href="https://www.mysqltutorial.org/mysql-select-statement-query-data.aspx">MySQL SELECT <i class="fa fa-external-link"></i></a>
                  </li>
                  <li>
                    <a href="https://www.mysqltutorial.org/mysql-alias/">MySQL ALIAS <i class="fa fa-external-link"></i></a>
                  </li>
                </ul>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/model/exec/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Metode exec
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/model/get_first/" class="btn">
              Metode get_first
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Metode From',
  description: 'Pelajari selengkapnya tentang metode from dari properti $db di SENE_Model pada Seme Framework 4.'
}
</script>
