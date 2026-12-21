<template>
              <h1 class="">Metode Where AS</h1>
              <p>
                Metode <code>where_as</code> digunakan untuk melakukan penyaringan data dengan kondisi tertentu tapi tidak otomatis di <DocLink to="/4.0/model/esc/">Escape</DocLink>.
                Metode ini akan mengeksekusi perintah SQL <code>WHERE</code>.
                Metode ini juga bagian dari <code>Query Builder</code>.
              </p>

              <h2>Bentuk Umum</h2>
              <p>
                Berikut ini adalah bentuk umum metode <code>where_as</code> dari properti <code>$db</code> di kelas <DocLink to="/4.0/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink>.
              </p>
              <CodeSnippet src="4.0/model/where_as/1" />

              <h3>Parameter</h3>
              <p>
                Metode where_as terdiri dari 2 parameter wajib yaitu <b>$column_name</b> dan <b>$filter_value</b>.
              </p>

              <h4>$column_name</h4>
              <p>Dapat berisi nama kolom yang akan di filter.
                Nilai parameter ini <b>tidak otomatis</b> di <code>escape</code>. Berikut ini adalah contoh isi nilai dari parameter ini:</p>
                <ul>
                  <li><code>DATE(column_name)</code></li>
                  <li><code>COALESCE(column_name, 0)</code></li>
                  <li>dan seterusnya.</li>
                </ul>

              <h4>$filter_value</h4>
              <p>Nilai filter terhadap kolom terpilih.
                Bisa di isi juga dengan kombinasi nilai juga function bawaan dari database.
                Nilai parameter ini <b>tidak otomatis</b> di <code>escape</code>. Berikut ini adalah contoh isi nilai dari parameter ini:</p>
                <ul>
                  <li><code>NOW()</code></li>
                  <li><code>CURRENT_DATE()</code></li>
                  <li><code>DATE('2021-08-09')</code></li>
                  <li><code>IS NULL</code></li>
                  <li><code>IS NOT NULL</code></li>
                  <li>dan seterusnya.</li>
                </ul>

              <h4>$operator</h4>
              <p>Nilai operator yang dilakukan terhadap kondisi <code>WHERE</code> selanjutnya, berikut ini nilai yang cocok untuk nilai dari parameter ini.</p>
                <ul>
                  <li><code>AND</code></li>
                  <li><code>OR</code></li>
                </ul>

              <h4>$operator_relational</h4>
              <p>Nilai operator relasional yang dilakukan terhadap kondisi filter dengan nama kolom.</p>
                <ul>
                  <li><code>=</code></li>
                  <li><code>!=</code> atau <code>&#x3C;&#x3E;</code></li>
                  <li><code>&#x3E;</code></li>
                  <li><code>&#x3C;</code></li>
                  <li><code>&#x3E;=</code></li>
                  <li><code>&#x3C;=</code></li>
                  <li><code>like</code></li>
                  <li><code>like%</code></li>
                  <li><code>%like</code></li>
                  <li><code>%like%</code> atau <code>like%%</code></li>
                  <li><code>notlike</code></li>
                  <li><code>notlike%</code></li>
                  <li><code>%notlike</code></li>
                  <li><code>%notlike%</code> atau <code>notlike%%</code></li>
                </ul>

              <h4>$open_bracket</h4>
              <p>
                Menambahkan kurung buka pada awal perintah <code>SQL</code> sebelum isi perintah kondisi <code>WHERE</code> selanjutnya.
              </p>

              <h4>$close_bracket</h4>
              <p>
                Menambahkan kurung tutup pada akhir perintah <code>SQL</code> sebelum isi perintah kondisi <code>WHERE</code> selanjutnya.
              </p>

              <h2>Contoh penggunaan</h2>
              <p>
                Berikut ini adalah contoh penggunaan metode where_as pada file <code>d_order_model.php</code>.
              </p>
              <CodeSnippet src="4.0/model/where_as/2" />

              <h3>Hasil Perintah SQL</h3>
              <p>
                Berikut ini adalah perintah SQL yang dihasilkan oleh metode yang ada pada contoh kelas <code>D_Order_Model</code>.
              </p>
              <CodeSnippet src="4.0/model/where_as/4" />

  <div class="nav-bottom">
            <div class="nav-bottom-left">
              <DocLink to="/4.0/model/update/" class="btn">
                <i class="fa fa-chevron-left"></i>
                Metode update
              </DocLink>
            </div>
            <div class="nav-bottom-right">
              <DocLink to="/4.0/model/where_in/" class="btn">
                Metode where
                <i class="fa fa-chevron-right"></i>
              </DocLink>
            </div>
          </div>
</template>

<script>
export const meta = {
  title: 'Metode Where AS',
  description: 'Pelajari metode where_as dari properti $db di kelas SENE_Model untuk Seme Framework 4'
}
</script>
