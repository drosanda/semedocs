<template>
  <h1 class="">Metode Union Select</h1>
  <p>
    Metode <code>union_select</code> berguna untuk melakukan pertinah SQL <code>SELECT</code> pada Union Query Buffer.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum metode <code>union_select</code> dari properti <code>$db</code> yang ada di kelas <code>SENE_Model</code>.
  </p>
  <CodeSnippet src="4.0/model/union_select/1" />
  <h3>Parameter</h3>
  <p>Metode ini terdiri dari 1 parameter wajib dan 1 parameter opsional.</p>
  <h4>$col_name</h4>
  <p>Nilai <code>$col_name</code> dapat berupa nama kolom dan fungsi database.</p>
  <h4>$alias</h4>
  <p>Nilai <code>$alias</code> dapat berupa string untuk pengaliasan kolom.</p>

  <h2>Contoh</h2>
  <p>
    Berikut adalah implementasi kode sumber dari metode <code>union_order_by</code> di kelas model.
  </p>
  <CodeSnippet src="4.0/model/union_select/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/union_order_by/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Metode Union Get
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/update_as/" class="btn">
        Metode Update AS
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode Union Select',
  description: 'Pelajari metode union_select dari properti $db pada kelas SENE_Model di Seme Framework 4.'
}
</script>
