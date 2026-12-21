<template>
  <h1 class="">Metode Union Create</h1>
  <p>
    Metode <code>union_create</code> berguna untuk membuat kueri dari Query Builder yang ada dan disimpan pada <b>Union Query Buffer</b>.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum metode <code>union_create</code> dari properti <code>$db</code> yang ada di kelas <code>SENE_Model</code>.
  </p>
  <CodeSnippet src="4.0/model/union_create/1" />
  <h3>Parameter</h3>
  <p>Tidak ada parameter untuk metode ini.</p>

  <h2>Contoh</h2>
  <p>
    Pada contoh ini akan ditampilkan implementasi metode <code>union_create</code>.
  </p>
  <CodeSnippet src="4.0/model/union_create/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/select/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Metode Select
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/union_flush/" class="btn">
        Metode Union Flush
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode Union Create',
  description: 'Pelajari metode union_create dari properti $db pada kelas SENE_Model di Seme Framework 4.'
}
</script>
