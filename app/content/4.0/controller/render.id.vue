<template>
  <h1 class="">Metode render</h1>
  <p>
    Metode render memungkinkan untuk menampilkan tampilan view yang telah ter-buffer sebelumnya oleh yang dikumpulkan melalui metode <code>putThemeContent</code> dan <code>putJsContent</code>.
  </p>
  <div class="message is-info">
    <div class="message-body">
      <p><b>Info</b></p>
      <p>Pastikan metode render ini dipanggil di ujung akhir didalam suatu metode controller yang dibuat.</p>
      <p>Jika metode __construct dan metode view buffer tidak dipanggil sebelumnya, maka hanya akan menampilkan tampilan kosong (blank).</p>
    </div>
  </div>

  <h2>Bentuk umum</h2>
  <p>Berikut ini adlaah bentuk umum dari metode <code>render</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.</p>
  <CodeSnippet src="4.0/controller/render/1" />

  <h3>Parameter</h3>
  <p>
    Metode render memiliki 1 parameter opsional yaitu $cacheable.
  </p>

  <h4>$cacheable</h4>
  <p>
    Nilai dari parameter $cacheable memungkinkan untuk view disimpan dalam cache dalam kurun waktu tertentu.
    Adapun satuan dari nilai dari parameter ini adalah dalam detik.
  </p>

  <h2>Contoh Penggunaan</h2>
  <p>Berikut ini adalah contoh penggunaan dari metode render.</p>
  <CodeSnippet src="4.0/controller/render/2" />

  <div class="message is-info">
    <div class="message-body">
      <p><b>Info</b></p>
      <p>
        Metode <DocLink to="/4.0/controller/putthemecontent/">putThemeContent <i class="fa fa-window-restore"></i></DocLink>, <DocLink to="/4.0/controller/putjscontent/">putJsContent <i class="fa fa-window-restore"></i></DocLink> dan <DocLink to="/4.0/controller/loadlayout/">loadLayout <i class="fa fa-window-restore"></i></DocLink> memiliki kemampuan untuk mem-buffer view, sehingga view ditampung terlebih dahulu sebelum ditampilkan browser melalui metode <code>render</code>.
      </p>
    </div>
  </div>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/putthemecontent/" class="btn">
        <i class="fa fa-chevron-left"></i>
        putThemeContent
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/resetthemecontent/" class="btn">
        resetThemeContent
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode render',
  description: 'Pelajari selengkapnya tentang metode render dari kelas SENE_Controller di Seme Framework 4'
}
</script>
