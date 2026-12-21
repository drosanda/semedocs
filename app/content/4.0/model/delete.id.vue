<template>
  <h1 class="">Metode Delete</h1>
  <p>
    Metode Delete digunakan untuk menghapus data dalam tabel dengan menjalankan perintah SQL <code>DELETE</code>.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum dari metode delete.
  </p>
  <CodeSnippet src="4.0/model/delete/1" />

  <h3>Parameter</h3>
  <p>
    Metode delete terdiri dari 1 parameter wajib yaitu <b>$table_name</b> dan 1 parameter tidak wajib yaitu <b>$is_debug</b>.
  </p>

  <h4>$table_name</h4>
  <p>
    Dapat berisi nama tabel yang akan dihapus isi datanya.
  </p>

  <h4>$is_debug</h4>
  <p>
    Dapat berisi nilai 1 atau 0. Jika nilai 1 maka proses akan terhenti dan akan menampilkan query yang nantinya akan diproses.
  </p>

  <h2>Contoh penggunaan</h2>
  <p>
    Berikut ini adalah contoh penggunaan metode delete pada file d_blog_model.php.
  </p>
  <CodeSnippet src="4.0/model/delete/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/between/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Metode composite_create
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/esc/" class="btn">
        Metode esc
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode delete',
  description: 'Pelajari selengkapnya tentang metode delete dari SENE_Model di Seme Framework versi 4.0.0'
}
</script>
