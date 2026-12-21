<template>
  <h1 class="">Metode Union Order By</h1>
  <p>
    Metode <code>union_order_by</code> digunakan untuk menyusun hasil tarikan data berdasarkan nama kolom dan arah susunan dengan cara mengeksekusi perintah SQL <code>ORDER BY <em>expression</em> <em>direction</em></code> dan menyimpannya pada Union Query Buffer.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum metode <code>union_order_by</code> dari properti <code>$db</code> yang ada di kelas <code>SENE_Model</code>.
  </p>
  <CodeSnippet src="4.0/model/union_order_by/1" />
  <h3>Parameter</h3>
  <p>Metode ini terdiri dari 2 parameter wajib.</p>
  <h3>$column_name</h3>
  <p>Nilai dari <b>$column_name</b> dapat diisi dengan nama kolom atau fungsi database.</p>
  <h3>$sort_direction</h3>
  <p>Nilai dari <b>$sort_direction</b> dapat berupa:</p>
    <ul>
      <li><code>asc</code> untuk pengurutan dari nilai terkecil,</li>
      <li><code>desc</code> untuk pengurutan dari nilai terbesar</li>
    </ul>

  <h2>Contoh</h2>
  <p>
    Berikut adalah implementasi kode sumber dari metode <code>union_order_by</code> di kelas model.
  </p>
  <CodeSnippet src="4.0/model/union_order_by/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/union_limit/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Union Limit Method
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/union_select/" class="btn">
        Union Select Method
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode Union Order By',
  description: 'Pelajari metode union_order_by dari properti $db pada kelas SENE_Model di Seme Framework 4.'
}
</script>
