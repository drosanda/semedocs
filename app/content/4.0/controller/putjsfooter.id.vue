<template>
  <h1 class="">Metode putJsFooter</h1>
  <p>
    Metode <code>putJsFooter</code> digunakan untuk memanggil file JavaScript kedalam sebuah <DocLink to="/4.0/view/theme">Tema Tampilan <i class="fa fa-window-restore"></i></DocLink> dengan cara menambahkan HTML tag <code>SCRIPT</code> kedalamnya.
    For this method to work properly, the <DocLink to="/4.0/controller/getjsfooter">getJsFooter<i class="fa fa-window-restore"></i></DocLink> method must be called on <DocLink to="/4.0/view/layout">Theme layout<i class="fa fa-window-restore"></i></DocLink> or on the theme view component.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini bentuk umum penggunaan metode <code>putJsFooter</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/putjsfooter/1" />

  <h3>Parameters</h3>
  <p>
    Metode ini membutuhkan 1 parameter wajib dan 1 parameter opsional.
  </p>

  <h4>$content_location</h4>
  <p>
    Nilai dari <code>$content_location</code> dapat berupa sebuah string yang merujuk pada lokasi file dibawah terhadap direktori <code>app/view/THEME/</code>.
    Nilai ini juga dapat berisi juga awalan untuk sub direktori sebelum lokasi file.
  </p>

  <h4>$data</h4>
  <p>
    Nilai dari <code>$data</code> dapat berupa <code>array</code> yang berisi 1 atau lebih pasang <em>array key value</em>.
  </p>

  <h2>Contoh</h2>
  <p>
    Berikut ini adalah contoh untuk metode <code>putJsFooter</code> pada sebuah kelas controller.
  </p>
  <CodeSnippet src="4.0/controller/putjsfooter/2" />


  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/putjscontent" class="btn">
        <i class="fa fa-chevron-left"></i>
        putJsContent
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/putjsready" class="btn">
        putJsReady
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode putJsFooter',
  description: 'Pelajari tentang metode putJsFooter dari kelas SENE_Controller untuk Seme Framework versi 4'
}
</script>
