<template>
  <h1 class="">Metode Union Group By </h1>
  <p>
    Metode <code>union_group_by</code> berguna untuk melakukan perintah SQL <code>GROUP BY</code> khusus untuk Union Query Buffer.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum metode <code>union_group_by</code> dari properti <code>$db</code> yang ada di kelas <code>SENE_Model</code>.
  </p>
  <CodeSnippet src="4.0/model/union_group_by/1" />
  <h3>Parameter</h3>
  <p>
    Metode ini terdiri dari 1 parameter wajib.
  </p>

  <h3>$expression</h3>
  <p>
    Nilai <b>$expression</b> dapat berupa nama kolom tunggal atau dapat berupa Fungsi SQL yang kompatibel dengan perintah <code>Union Group By</code>.
  </p>

  <h2>Contoh</h2>
  <p>
    Berikut adalah implementasi kode sumber dari metode <code>union_group_by</code> di kelas model.
  </p>
  <CodeSnippet src="4.0/model/union_group_by/2" />


  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/union_get/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Metode Union Get
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/union_limit/" class="btn">
        Metode Union Limit
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode Union Group By',
  description: 'Pelajari metode union_group_by dari properti $db pada kelas SENE_Model di Seme Framework 4.'
}
</script>
