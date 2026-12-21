<template>
  <h1 class="">Metode Insert</h1>
  <p>
    Insert merupakan sebuah metode dari properti <code>$db</code> yang ada didalam kelas <code>SENE_Model</code> untuk digunakan sebagai <strong>Query Builder</strong>.
    Kegunaan dari metode ini adalah untuk menambahkan data pada sebuah tabel.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum dari metode <code>insert</code> dari properti <code>$db</code> yang ada di dalam kelas <code>SENE_Model</code>.
  </p>
  <CodeSnippet src="4.0/model/insert/5" />

  <h3>Parameter</h3>
  <p>Metode insert memiliki 2 parameter wajib yaitu <b>$table_name</b> and <b>$values</b>.</p>

  <h4>$table_name</h4>
  <p>
    Nilai dari <code>$table_name</code> merujuk pada nama tabel yang akan ditambahkan datanya.
  </p>

  <h4>$data_insert</h4>
  <p>Nilai <code>$data_insert</code> bertipe data <code>array</code> yang mana kunci array-nya merujuk pada nama kolom dari tabel terpilih.
    Dan nilai array-nya berisi data yang akan dimasukan ke dalam tabel.
    Setiap isi nilai ini dapat diisi fungsi bawaan dari MySQL, seperti:</p>
    <ul>
      <li><code>NOW()</code></li>
      <li><code>NULL</code></li>
    </ul>

  <h4>$mass_insert</h4>
  <p>
    Nilai <code>$mass_insert</code> dapat berisi nilai 1 dan 0. Apabila nilai sama dengan 1 (satu), digunakan untuk menginsert data lebih dari satu baris dalam satu kali pemanggilan metode.
    Supaya metode ini dapat berjalan dengan baik, nilai dari <code>$data_insert</code> harus bertipe data <code>array of array</code>.
    Dimana array pertama berisikan sequence atau urutan baris, dengan key otomatis.
    Sementara untuk isinya dari setiap baris urutan array berisikan gabungan kunci dan nilai array seperti pada insert data pada umumnya.
  </p>

  <h4>$is_debug</h4>
  <p>
    Nilai <code>$is_debug</code> dapat berisi nilai 1 dan 0. Apabila nilai sama dengan 1 (satu), proses akan terhenti dan akan menampilkan query yang digunakan oleh metode ini.
    Meskipun query ditampilkan, tidak ada proses yang tereksekusi ketika nilai <code>$is_debug</code> sama dengan 1.
  </p>

  <h2>Contoh Penggunaan</h2>
  <p>
    Berikut ini adalah contoh penggunaan metode <code>insert</code> pada sebuah model.
  </p>
  <CodeSnippet src="4.0/model/insert/2" />

  <p>Sementara, contoh kode pada kelas controllernya</p>
  <CodeSnippet src="4.0/model/insert/6" />

  <h3>Contoh Penggunaan untuk insert massal</h3>
  <p>
    Berikut ini adalah contoh insert data secara massal dengan menggunakan metode insert.
  </p>
  <CodeSnippet src="4.0/model/insert/7" />

  <h2>Fungsi dan Nilai Bawaan MySQL / MariaDB</h2>
  <p>
    Seme Framework mendukung fungsi dan nilai bawaan dari sistem database, seperti:
  </p>
  <ul>
    <li><code>NOW()</code></li>
    <li><code>NULL</code></li>
  </ul>

  <h3>Contoh Penggunaan</h3>
  <p>Berikut ini contoh penggunaan fungsi dan nilai bawaan dari sistem database</p>
  <CodeSnippet src="4.0/model/insert/8" />

  <div class="message is-info">
    <div class="message-body">
      <p>Lihat kode lengkapnya dalam <DocLink to="/4.0/tutorial/basic-api/">Tutorial: Basic API</DocLink>.</p>
    </div>
  </div>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/insert_multi/" class="btn">
        <i class="fa fa-chevron-left"></i>
        insert_multi
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/join_composite/" class="btn">
        join_composite
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode Insert',
  description: 'Pelajari selengkapnya tentang metode insert dari properti $db di SENE_Model pada Seme Framework 4'
}
</script>
