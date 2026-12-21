<template>
  <h1 class="">Order By Method</h1>
  <p>Metode <code>order_by</code> adalah bagian dari pembuat kelas database untuk menyortir hasil kueri.</p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum dari metode <code>order_by</code> dari properti <code>$db</code> yang ada di dalam kelas <code>SENE_Model</code>.
  </p>
  <CodeSnippet src="4.0/model/order_by/1" />
  <h2>Parameter</h2>
  <p>Metode ini membutuhkan 2 parameter wajib.</p>
  <h3>$column_name</h3>
  <p>Parameter <b>$column_name</b> dapat berisi nama kolom atau fungsi SQL.</p>

  <h3>$sort_direction</h3>
  <p>Parameter <b>$sort_direction</b> dapat berisi:</p>
    <ul>
      <li><code>asc</code> untuk pengurutan dari nilai terkecil,</li>
      <li><code>desc</code> untuk pengurutan dari nilai terbesar.</li>
    </ul>

  <h2>Contoh</h2>
  <p>
    Dalam contoh ini metode <code>order_by</code> akan digunakan untuk mengambil artikel terbaru dari sebuah model.
  </p>
  <CodeSnippet src="4.0/model/order_by/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/limit/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Metode Limit
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/page/" class="btn">
        Metode Page
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode Order By',
  description: 'Pelajari tentang metode order_by dari properti $db di SENE_Model pada Seme Framework 4.'
}
</script>
