<template>
  <h1 class="">Metode Limit </h1>
  <p>
    Metode <code>limit</code> adalah bagian dari Query Builder untuk membatasi hasil query dengan mengeksekusi perintah SQL <code>LIMIT [A],[B]</code>.
    Metode ini juga cocok untuk membuat <em>pagination</em> dengan datatables pagination.
  </p>
  <div class="message is-success">
    <div class="message-body">
      <p>Limit method ini cocok untuk diaplikasikan dengan DataTable.</p>
    </div>
  </div>
  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum dari metode <code>limit</code> dari properti <code>$db</code> yang ada di dalam kelas <code>SENE_Model</code>.
  </p>
  <CodeSnippet src="4.0/model/limit/1" />

  <h3>Parameters</h3>
  <p>
    Metode ini memiliki 2 parameter wajib.
  </p>

  <h4>$offset</h4>
  <p>
    Nilai dari parameter <b>$offset</b> dapat berisi integer positif dengan nilai mulai dari <code>0</code> untuk batas awal data.
  </p>

  <h4>$count</h4>
  <p>
    Nilai dari parameter <b>$count</b> dapat berisi integer positif dengan nilai mulai dari <code>0</code> untuk batas akhir data.
  </p>

  <h2>Contoh Penggunaan</h2>
  <p>
    Berikut ini adalah contoh penggunaan untuk metode <code>limit</code> pada file model <code>blog_model.php</code>.
  </p>
  <CodeSnippet src="4.0/model/limit/4" />

  <div class="message is-info">
    <div class="message-body">
      <p><b>Metode Page v.s. Metode Limit</b></p>
      <p>Metode Page digunakan untuk membatasi dengan jumlah data perhalaman.</p>
      <p>Metode Limit digunakan untuk membatasi dengan batas awal tarikan dan batas akhir tarikan data.</p>
    </div>
  </div>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/last_id/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Metode Last ID
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/order_by/" class="btn">
        Metode Order By
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode Limit',
  description: 'Pelajari tentang metode limit dari properti $db di SENE_Model pada Seme Framework 4.'
}
</script>
