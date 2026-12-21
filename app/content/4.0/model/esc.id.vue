<template>
              <h1 class="">Metode Esc</h1>
              <p>
                Metode <code>esc</code> digunakan untuk melakukan proses <a href="https://en.wikipedia.org/wiki/Escape_character" target="_blank">escape character <i class="fa fa-external-link"></i></a> pada nilai yang akan dilewatkan kedalam kode <code>SQL</code> dan akan menjalankan perintah PHP MySQLi::<a href="https://www.php.net/manual/en/mysqli.real-escape-string.php" target="_blank">real_escape_string <i class="fa fa-external-link"></i></a>.
              </p>

              <h2>Bentuk Umum</h2>
              <p>
                Berikut ini adalah bentuk umum metode <code>esc</code> dari properti <code>$db</code> di kelas <DocLink to="/4.0/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink>.
              </p>
              <CodeSnippet src="4.0/model/esc/1" />

              <h3>Parameter</h3>
              <p>
                Metode esc terdiri dari 1 parameter wajib yaitu <b>$val</b>.
              </p>

              <h4>$val</h4>
              <p>
                Dapat berisi <code>int</code> ataupun <code>string</code> yang akan di <code>escape</code>.
              </p>

              <h2>Contoh penggunaan</h2>
              <p>
                Berikut ini adalah contoh penggunaan metode esc pada file <code>d_order_model.php</code>.
              </p>
              <CodeSnippet src="4.0/model/esc/2" />

              <h3>Hasil Perintah SQL</h3>
              <p>
                Berikut ini adalah perintah SQL yang dihasilkan oleh metode yang ada pada contoh kelas <code>D_Order_Model</code>.
              </p>
              <CodeSnippet src="4.0/model/esc/3" />

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/model/delete/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Metode Delete
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/model/exec/" class="btn">
              Metode Exec
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Metode Esc',
  description: 'Pelajari selengkapnya tentang metode esc dari properti $db di kelas SENE_Model untuk Seme Framework 4.'
}
</script>
