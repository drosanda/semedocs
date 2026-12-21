<template>
  <h1 class="">Metode Insert Multi</h1>
  <p>
    Metode <code>insert_multi</code> berguna untuk menyisipkan beberapa baris data ke dalam suatu tabel.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum metode <code>insert_multi</code> dari properti <code>$db</code> di kelas <DocLink to="/4.0/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/model/insert_multi/1" />
  <h3>Parameters</h3>
  <p>
    Metode ini memiliki 2 parameter wajib dan 1 parameter opsional.
  </p>
  <h4>$table_name</h4>
  <p>
    Parameter <code>$table_name</code> dapat berisi nama tabel yang akan disisipkan datanya.
  </p>
  <h4>$data_inserts</h4>
  <p>Nilai <code>$data_inserts</code> dapat berisi array 2 dimensi.
    Array dimensi pertama merepresentasikan jumlah baris data. Setiap baris data berisi array dengan konsep <code>key value pair</code>.
    Setiap <code>array key</code> akan mengacu pada nama kolom, sementara <code>array value</code> akan berisi nilai yang akan disimpan.
    Setiap isi nilai ini dapat diisi fungsi bawaan dari MySQL, seperti:</p>
    <ul>
      <li><code>NOW()</code></li>
      <li><code>NULL</code></li>
    </ul>

  <h2>Contoh</h2>
  <p>
    Contoh ini akan menunjukkan implementasi metode <code>insert_multi</code> pada kelas model dan kemudian bagaimana mengeksekusi metode tersebut pada kelas controller.
  </p>

  <h3>Contoh Kelas Model</h3>
  <p>
    Berikut adalah contoh kode sumber untuk kelas <code>Blog_Model</code>.
  </p>
  <CodeSnippet src="4.0/model/insert_multi/2" />

  <h3>Contoh Kelas Controller</h3>
  <p>
    Berikut adalah source code untuk contoh kelas controller yang menggunakan metode <code>insert_multi</code>.
  </p>
  <CodeSnippet src="4.0/model/insert_multi/3" />

  <h3>Hasil Perintah SQL</h3>
  <p>
    Berikut ini adalah perintah SQL yang dihasilkan oleh metode yang ada pada contoh kelas <code>Blog</code> ketika mengeksekusi metode <code>insert_multi</code>.
  </p>
  <CodeSnippet src="4.0/model/insert_multi/4" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/insert_batch/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Metode Insert Batch
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/insert/" class="btn">
        Metode insert
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode Insert Multi',
  description: 'Pelajari selengkapnya tentang metode insert_multi dari properti $db di kelas SENE_Model untuk Seme Framework 4.'
}
</script>
