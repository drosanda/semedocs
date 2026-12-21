<template>
  <h1 class="">Metode Update</h1>
  <p>
    Metode <code>update</code> bagian dari metode Query Builder untuk menjalankan perintah SQL <code>UPDATE</code>.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum metode <code>update</code> dari properti <code>$db</code> di kelas <DocLink to="/4.0/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/model/update/1" />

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
    </ul><p>Setiap kunci dan nilai dari parameter ini telah otomatis di <code>escape</code>.</p>


  <h4>$is_debug</h4>
  <p>
    Nilai <code>$is_debug</code> dapat berisi nilai 1 dan 0. Apabila nilai sama dengan 1 (satu), proses akan terhenti dan akan menampilkan query yang digunakan oleh metode ini.
    Meskipun query ditampilkan, tidak ada proses yang tereksekusi ketika nilai <code>$is_debug</code> sama dengan 1.
  </p>

  <h2>Contoh Penggunaan</h2>
  <p>
    Berikut ini adalah contoh penggunaan metode <code>update</code> pada sebuah model.
  </p>
  <CodeSnippet src="4.0/model/update/2" />

  <h3>Contoh pada Kelas Controller</h3>
  <p>Kemudian contoh penggunaannya ketika didalam kelas Controller.</p>
  <CodeSnippet src="4.0/model/update/3" />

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
  title: 'Metode Update',
  description: 'Pelajari metode update dari properti $db di kelas SENE_Model untuk Seme Framework 4.'
}
</script>
