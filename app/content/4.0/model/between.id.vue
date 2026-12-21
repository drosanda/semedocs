<template>
              <h1 class="">Metode Between</h1>
              <p>
                Between adalah sebuah metode dari properti <code>$db</code> yang ada didalam kelas <code>SENE_Model</code> untuk digunakan sebagai <strong>Query Builder</strong>.
                Kegunaan dari metode ini adalah untuk memfilter data yang kompatibel dengan perintah <code>BETWEEN</code> pada SQL.
              </p>

              <h2>Bentuk Umum</h2>
              <p>
                Berikut ini adalah bentuk umum dari metode <code>between</code> dari properti <code>$db</code> yang ada di dalam kelas <code>SENE_Model</code>.
              </p>
              <CodeSnippet src="4.0/model/between/1" />

              <h3>Parameter</h3>
              <p>
                Metode ini memiliki 3 parameter wajib yaitu <b>$column_name</b>, <b>$value_from</b>, dan <b>$value_to</b>
              </p>

              <h3>$column_name</h3>
              <p>
                Nilai dari <code>$column_name</code> dapat berisi nama kolom yang diperlukan untuk memfilter data dari tabel.
              </p>
              <h3>$value_from</h3>
              <p>Rentang nilai yang diperlukan untuk dicocokkan dengan $column_name.</p>
              <h3>$value_to</h3>
              <p>Rentang nilai yang diperlukan untuk dicocokkan dengan $column_name.</p>

              <h2>Contoh Penggunaan</h2>
              <p>
                Berikut ini adalah contoh penggunaan metode between pada sebuah kelas model.
              </p>
              <CodeSnippet src="4.0/model/between/2" />

              <div class="message is-info">
                <div class="message-body">
                  <p><b>Info</b></p>
                  <p>
                    Metode mendukung metode berantai (<em>Chaining Method</em>) <b>Query Builder</b> lainnya, karena mengembalikan nilai objek (<em>return object</em>) yang sama dengan <code>$this-&#x3E;db</code> di dalam kelas Model.
                  </p>
                </div>
              </div>

  <div class="nav-bottom">
            <div class="nav-bottom-left">
              <DocLink to="/4.0/model" class="btn">
              <i class="fa fa-chevron-left"></i>
                Model
              </DocLink>
            </div>
            <div class="nav-bottom-right">
              <DocLink to="/4.0/model/composite_create/" class="btn">
                composite_create
                <i class="fa fa-chevron-right"></i>
              </DocLink>
            </div>
          </div>
</template>

<script>
export const meta = {
  title: 'Metode Between',
  description: 'Pelajari selengkapnya tentang metode between dari properti $db di SENE_Model pada Seme Framework 4'
}
</script>
