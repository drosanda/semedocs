<template>
  <h1 class="">Metode Update AS</h1>
  <p>
    Metode <code>update_as</code> seperti <DocLink to="/4.0/model/update/">metode update <i class="fa fa-window-restore"></i></DocLink> tetapi dengan array key value tida di <b>escaped</b>.
    Metode ini cocok untuk memperbarui kolom ke kolom dalam tabel atau cocok untuk operasi <code>UPDATE</code> SQL lanjutan lainnya.
    Metode ini tersedia dari SEME Framework versi 4.0.2.
  </p>

  <div class="message is-warning">
    <div class="message-body">
      <p><b>Perhatian</b></p>
       <p>
         Metode <i>escape</i> (<code>$this-&#x3E;db-&#x3E;esc(&#x27;VALUE&#x27;)</code>) mungkin diperlukan untuk mencegah <a href ="https://en.wikipedia.org/wiki/SQL_injection" target="_blank">SQL Injection<i class="fa fa-external-link"></i></a>.
       </p>
    </div>
  </div>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum metode <code>update_as</code> dari properti <code>$db</code> di kelas <DocLink to="/4.0/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/model/update_as/1" />

  <h3>Parameter</h3>
  <p>
    Metode ini memiliki2 parameter wajib dan 1 parameter opsional.
  </p>

  <h4>$table_name</h4>
  <p>
    Parameter <code>$table_name</code> dapat berisi nama tabel yang akan diupdate.
  </p>

  <h4>$data_update</h4>
  <p>Nilai <code>$data_update</code> bertipe data <code>array</code> yang mana kunci array-nya merujuk pada nama kolom dari tabel terpilih.
    Dan nilai array-nya berisi data yang akan dimasukan ke dalam tabel.
    Setiap isi nilai ini dapat diisi fungsi bawaan dari MySQL, seperti:</p>
    <ul>
      <li><code>NOW()</code></li>
      <li><code>NULL</code></li>
    </ul>

  <h4>$is_debug</h4>
  <p>
    Nilai <code>$is_debug</code> dapat berisi nilai 1 dan 0. Apabila nilai sama dengan 1 (satu), proses akan terhenti dan akan menampilkan query yang digunakan oleh metode ini.
    Meskipun query ditampilkan, tidak ada proses yang tereksekusi ketika nilai <code>$is_debug</code> sama dengan 1.
  </p>

  <h2>Contoh Penggunaan</h2>
  <p>
    Berikut ini adalah contoh penggunaan metode <code>update_as</code> pada sebuah model.
  </p>
  <CodeSnippet src="4.0/model/update_as/2" />

  <h3>Contoh pada Kelas Controller</h3>
  <p>Kemudian contoh penggunaannya ketika didalam kelas Controller.</p>
  <CodeSnippet src="4.0/model/update_as/3" />

  <h3>Hasil Perintah SQL</h3>
  <p>
    Berikut ini adalah perintah SQL yang dihasilkan oleh metode yang ada pada contoh kelas <code>D_Order_Model</code>.
  </p>
  <CodeSnippet src="4.0/model/update_as/4" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/update_as/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Metode update_as
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/where_as/" class="btn">
        Metode where_as
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode Update AS',
  description: 'Pelajari metode update_as dari properti $db di kelas SENE_Model untuk Seme Framework 4.'
}
</script>
