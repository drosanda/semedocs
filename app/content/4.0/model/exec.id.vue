<template>
              <h1 class="">Metode Exec</h1>
              <p>
                Metode <code>exec</code> berguna untuk menjalankan sebuah perintah SQL mentah.
              </p>

              <h2>Bentuk Umum</h2>
              <p>
                Berikut ini adalah bentuk umum metode <code>exec</code> dari properti <code>$db</code> pada kelas <DocLink to="/4.0/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink>.
              </p>
              <CodeSnippet src="4.0/model/exec/1" />

              <h3>Parameter</h3>
              <p>Metode ini membutuhkan 1 parameter wajib.</p>

              <h4>$sql</h4>
              <p>Nilai dari <b>$sql</b> dapat berisi satu perintah SQL lengkap.</p>

              <h2>Contoh Penggunaan</h2>
              <p>
                Berikut ini contoh penggunaan untuk metode <code>exec</code> pada sebuah kelas model.
              </p>
              <CodeSnippet src="4.0/model/exec/2" />

              <div class="message is-warning">
                <div class="message-body">
                  <p><b>Perhatian</b></p>
                  <p>Metode ini hanya dapat digunakan untuk melakukan perintah INSERT, UPDATE, DELETE, TRUNCATE, DROP, dan perintah DDL lainnya.</p>
                  <p>Gunakan <DocLink to="/4.0/model/query/">Metode Query <i class="fa fa-window-restore"></i></DocLink> untuk mengambil data dari SQL mentah.</p>
                </div>
              </div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/model/esc/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Metode esc
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/model/from/" class="btn">
              Metode from
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Metode Exec',
  description: 'Pelajari metode exec dari properti $db di kelas SENE_Model untuk Seme Framework 4'
}
</script>
