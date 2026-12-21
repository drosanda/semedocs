<template>
  <h1>Metode Page</h1>
  <p>Metode <code>page</code> adalah bagian dari Query Builder untuk membatasi hasil kueri per halaman.</p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum dari metode <code>page</code> dari properti <code>$db</code> yang ada di dalam kelas <code>SENE_Model</code>.
  </p>
  <CodeSnippet src="4.0/model/page/1" />

  <h3>Parameters</h3>
  <p>
    Metode ini memiliki 2 parameter wajib.
  </p>
  <h3>$page</h3>
  <p>Parameter <code>$page</code> dapat berisi integer positif mulai dari 0, digunakan untuk menampilkan data per halaman.</p>

  <h3>$pagesize</h3>
  <p>Paremeter <code>$pagesize</code> dapat berisi integer positif mulai dari 0, digunakan untuk membatasi jumlah data per halaman.</p>

  <h2>Contoh Penggunaan</h2>
  <p>
    Berikut ini adalah contoh penggunaan untuk metode <code>page</code> pada file model <code>blog_model.php</code>.
  </p>
  <CodeSnippet src="4.0/model/page/2" />

  <div class="message is-info">
    <div class="message-body">
      <p><b>Metode Page v.s. Metode Limit</b></p>
      <p>Metode Page digunakan untuk membatasi dengan jumlah data perhalaman.</p>
      <p>Metode Limit digunakan untuk membatasi dengan batas awal tarikan dan batas akhir tarikan data.</p>
    </div>
  </div>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/order_by/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Metode Order By
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/query/" class="btn">
        Metode Query
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode Page',
  description: 'Pelajari tentang metode page dari properti $db di SENE_Model pada Seme Framework 4.'
}
</script>
