<template>
              <h1 class="">Metode Last ID</h1>
              <p>
                Metode <code>last_id</code> digunakan untuk mengambil ID atau <code>PRIMARY KEY</code> terakhir data yang ditambahkan tabel dalam database, dengan catatan PRIMARY KEY sudah disetel sebagai <code>AUTO_INCREMENT</code>.
                Metode ini mengembalikan nilai berupa angka (integer) positif.
              </p>

              <h2>Bentuk Umum</h2>
              <p>
                Berikut ini adalah bentuk umum dari metode <code>last_id</code> dari properti <code>$db</code> yang ada di dalam kelas <code>SENE_Model</code>.
              </p>
              <CodeSnippet src="4.0/model/last_id/1" />

              <h3>Parameters</h3>
              <p>Metode ini tidak membutuhkan parameter apapun.</p>

              <h2>Contoh</h2>
              <p>
                Pada contoh ini, kita akan mencoba menambahkan data baru dan akan menambahkan data baru lainnya dari hasil metode <code>last_id</code>.
              </p>

              <h3>Contoh Kelas Model 1</h3>
              <p>Berikut ini adalah contoh penggunaan dalam bentuk kode untuk metode <code>last_id</code>.</p>
              <CodeSnippet src="4.0/model/last_id/2" />

              <h3>Contoh Kelas Model 2</h3>
              <p>Contoh model ke-2 untuk penunjang contoh model ke-1.</p>
              <CodeSnippet src="4.0/model/last_id/3" />

              <h3>Contoh Kelas Controller</h3>
              <p>
                Pada kelas controller ini, kita akan memasukan nilai dari hasil metode <code>last_id</code> ke model lainnya.
              </p>
              <CodeSnippet src="4.0/model/last_id/4" />

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/model/query/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Metode Join
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/model/limit/" class="btn">
              Metode Limit
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Metode Last ID',
  description: 'Pelajari selengkapnya tentang metode last_id dari properti $db di kelas SENE_Model untuk Seme Framework 4.'
}
</script>
