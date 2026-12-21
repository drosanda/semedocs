<template>
              <h1 class="">Metode Join</h1>
              <p>
                Metode <code>join</code> digunakan untuk menggabungkan hasil query dari dua tabel atau lebih dengan syarat hanya memiliki 1 kunci yang akan di joinkan.
                Metode ini akan mengeksekusi perintah SQL <code>JOIN</code> dan juga bagian dari <code>Query Builder</code>.
              </p>

              <h2>Bentuk Umum</h2>
              <p>
                Berikut ini adalah bentuk umum metode <code>join</code> dari properti <code>$db</code> di kelas <DocLink to="/4.0/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink>.
              </p>
              <CodeSnippet src="4.0/model/join/1" />

              <h3>Parameter</h3>
              <p>
                Metode <code>join</code> terdiri dari 5 parameter wajib dan 1 parameter opsional.
              </p>

              <h4>$table2</h4>
              <p>
                Dapat berisi <code>string</code> nama tabel yang akan dijoinkan.
              </p>

              <h4>$table2_alias</h4>
              <p>
                Dapat berisi <code>string</code> berisi nama alias tabel dari <code>$table2</code>.
              </p>

              <h4>$table2_column_to_joined</h4>
              <p>
                Dapat berisi <code>string</code> nama kolom patokan dari <code>$table2</code> untuk dijoinkan.
              </p>

              <h4>$table1_alias</h4>
              <p>
                Dapat berisi <code>string</code> nama alias dari tabel patokan.
              </p>

              <h4>$table1_column_to_joined</h4>
              <p>
                Dapat berisi <code>string</code> nama kolom patokan dari tabel <code>$table1_alias</code>.
              </p>

              <h4>$join_method</h4>
              <p>Cara yang digunakan untuk menjoinkan tabel, nilai defaultnya adalah string kosong <code>&#x22;&#x22;</code>.
                Berikut ini adalah beberapa nilai yang cocok untuk isi dari parameter <code>join_method</code>:</p>
                <ul>
                  <li><code>left</code> untuk left join</li>
                  <li><code>right</code> untuk right join</li>
                  <li><code>inner</code> untuk inner join</li>
                  <li><code>outer</code> untuk outer join</li>
                </ul>

              <h2>Contoh penggunaan</h2>
              <p>
                Berikut ini adalah contoh penggunaan metode <code>join</code> pada file <code>d_order_model.php</code>.
              </p>
              <CodeSnippet src="4.0/model/join/2" />

              <h3>Hasil Perintah SQL</h3>
              <p>
                Berikut ini adalah perintah SQL yang dihasilkan oleh metode yang ada pada contoh kelas <code>D_Order_Model</code>.
              </p>
              <CodeSnippet src="4.0/model/join/3" />

  <div class="nav-bottom">
            <div class="nav-bottom-left">
              <DocLink to="/4.0/model/join_composite/" class="btn">
                <i class="fa fa-chevron-left"></i>
                Metode join_composite
              </DocLink>
            </div>
            <div class="nav-bottom-right">
              <DocLink to="/4.0/model/last_id/" class="btn">
                Metode last_id
                <i class="fa fa-chevron-right"></i>
              </DocLink>
            </div>
          </div>
</template>

<script>
export const meta = {
  title: 'Metode Join',
  description: 'Pelajari metode join dari properti $db di kelas SENE_Model untuk Seme Framework 4'
}
</script>
