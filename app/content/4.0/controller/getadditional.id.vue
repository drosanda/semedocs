<template>
  <h1 class="">Metode getAdditional</h1>
  <p>
    Metode <code>getAdditional</code> digunakan untuk mengambil nilai array yang telah disetel dari <DocLink to="/4.0/view/theme_json/">theme.json <i class="fa fa-window-restore"></i></DocLink> untuk ditampilkan didalam tag HTML <code>head</code>.
    Metode ini biasanya dipanggil didalam sebuah file <DocLink to="/4.0/view/theme/#requirement_layout">layout <i class="fa fa-window-restore"></i></DocLink> atau didalam komponen layout-nya.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini bentuk umum penggunaan metode <code>getAdditional</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/getadditional/1" />

  <h3>Parameter</h3>
  <p>
    Metode ini tidak membutuhkan parameter apapun.
  </p>

  <h2>Contoh</h2>
  <p>
    Berikut ini adalah contoh penggunaan untuk metode <code>getAdditionalAfter</code> yang diimplementasikan pada file layout <code>col-1.php</code>.
  </p>
  <CodeSnippet src="4.0/controller/getadditional/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/constructor/" class="btn">
        <i class="fa fa-chevron-left"></i>
        __construct
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/getadditionalafter/" class="btn">
        getAdditionalAfter
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode getAdditional',
  description: 'Pelajari selengkapnya tentang metode getAdditional dari SENE_Controller di Seme Framework versi 4.'
}
</script>
