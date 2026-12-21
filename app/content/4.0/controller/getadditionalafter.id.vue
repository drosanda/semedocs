<template>
  <h1 class="">Metode getAdditionalAfter</h1>
  <p>
    Metode <code>getAdditionalAfter</code> digunakan untuk menampilkan kumpulan header yang disetel oleh metode <DocLink to="/4.0/controller/loadcss/">loadCss <i class="fa fa-window-restore"></i></DocLink> dengan nilai dari parameter <code>$utype</code> sama dengan &#x22;after&#x22;.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini bentuk umum penggunaan metode <code>getAdditionalAfter</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/getadditionalafter/1" />

  <h3>Parameter</h3>
  <p>
    Metode ini tidak membutuhkan parameter apapun.
  </p>

  <h2>Contoh</h2>
  <p>
    Berikut ini adalah contoh penggunaan untuk metode <code>getAdditionalAfter</code> yang diimplementasikan pada file layout <code>col-1.php</code>.
  </p>
  <CodeSnippet src="4.0/controller/getadditionalafter/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/getadditional/" class="btn">
        <i class="fa fa-chevron-left"></i>
        getAdditional
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/getadditionalbefore/" class="btn">
        getAdditionalBefore
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode getAdditionalAfter',
  description: 'Pelajari selengkapnya tentang metode getAdditionalAfter dari SENE_Controller di Seme Framework versi 4.'
}
</script>
