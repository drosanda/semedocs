<template>
              <h1 class="">Metode Group By</h1>
              <p>
                Metode <code>group_by</code> merupakan salah satu bagian dari Query Builder untuk mengelompokan kumpulan hasil query dengan mengeksekusi perintah SQL <code>GROUP BY</code>.
              </p>

              <h2>Bentuk Umum</h2>
              <p>
                Berikut ini adalah bentuk umum metode <code>group_by</code> dari properti <code>$db</code> di kelas <DocLink to="/4.0/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink>.
              </p>
              <CodeSnippet src="4.0/model/group_by/1" />
              <h3>Parameter</h3>
              <p>
                Metode ini memiliki 1 parameter wajib.
              </p>

              <h3>$expression</h3>
              <p>
                Parameter <b>$expression</b> dapat berisi nama kolom tunggal ataupun fungsi SQL yang cocok dengan notasi perintah <code>GROUP BY</code>.
              </p>

              <h2>Contoh</h2>
              <p>
                Berikut ini adalah contoh penggunaan metode <code>group_by</code> dalam sebuah kelas model.
              </p>
              <CodeSnippet src="4.0/model/group_by/2" />

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/model/get/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Metode get
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/model/insert_batch/" class="btn">
              Metode insert_batch
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Metode Group By',
  description: 'Pelajari tentang metode group_by dari properti $db di kelas SENE_Model untuk Seme Framework 4.'
}
</script>
