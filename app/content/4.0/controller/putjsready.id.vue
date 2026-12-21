<template>
  <h1 class="">Metode putJsReady</h1>
  <p>
    Metode <code>putJsReady</code> digunakan untuk mengisikan javascript dari <DocLink to="/4.0/view/theme#spesifik_js">view komponen<i class="fa fa-window-restore"></i></DocLink>  yang berisi kode javascript kedalam blok <a href="https://stackoverflow.com/questions/3698200/window-onload-vs-document-ready#answer-3698214" target="_blank">document ready <i class="fa fa-external-link"></i></a>.
    Metode ini dapat dipanggil di dalam controller maupun didalam komponen view sekalipun.
    Supaya metode ini dapat digunakan dengan baik, pastikan metode <DocLink to="/4.0/controller/getjsready">getJsReady <i class="fa fa-window-restore"></i></DocLink> sudah diletakan pada <DocLink to="/4.0/view/layout" target="_blank">View Layout <i class="fa fa-window-restore"></i></DocLink> di dalam block document ready.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini bentuk umum penggunaan metode <code>putJsReady</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/putjsready/1" />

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
    Berikut ini adalah contoh untuk metode <code>putJsReady</code> pada sebuah kelas controller.
  </p>
  <CodeSnippet src="4.0/controller/putjsready/8" />
  <h3>Struktur File dan Directory</h3>
  <p>
    Jadi tema <code>front</code>, kemudian layout <code>col-1</code> layout serta <code>home_bottom.php</code> harus ada didalam struktur direktori.
  </p>

  <CodeSnippet src="4.0/controller/putjsready/9" />

  <h3>Contoh home_bottom.php</h3>
  <p>
    Berikut ini adalah contoh source code untuk file <code>home_bottom.php</code> yang berisi javascript.
  </p>
  <CodeSnippet src="4.0/controller/putjsready/10" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/putjscontent" class="btn">
        <i class="fa fa-chevron-left"></i>
        putJsContent
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/putthemecontent" class="btn">
        putThemeContent
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode putJsReady',
  description: 'Pelajari tentang metode putJsReady dari kelas SENE_Controller untuk Seme Framework versi 4'
}
</script>
