<template>
  <h1 class="">Metode getCanonical</h1>
  <p>
    Metode <code>getCanonical</code> digunakan untuk mengambil URL canonical untuk halaman pada metode controller yang sedang digunakan. Metode ini digunakan dengan <DocLink to="/4.0/controller/setauthor/">setCanonical <i class="fa fa-window-restore"></i></DocLink>.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini bentuk umum penggunaan metode <code>getAdditionalBefore</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/getcanonical/1" />

  <h3>Parameters</h3>
  <p>
    Metode ini tidak membutuhkan parameter apapun.
  </p>

  <h2>Contoh</h2>
  <p>
    Berikut ini adalah contoh penggunaan untuk metode <code>getCanonical</code> yang diimplementasikan pada file layout <code>col-1.php</code>.
  </p>
  <CodeSnippet src="4.0/controller/getcanonical/2" />

  <p>
    Contoh diatas merupakan pembuatan URL canonical untuk halaman non-AMP.
  </p>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/constructor/" class="btn">
        <i class="fa fa-chevron-left"></i>
        __construct
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/getjscontent/" class="btn">
        getJsContent
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode getCanonical',
  description: 'Learn more about getCanonical method on SENE_Controller class Seme Framework.'
}
</script>
