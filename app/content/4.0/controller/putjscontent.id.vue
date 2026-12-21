<template>
  <h1 class="">Metode putJsContent</h1>
  <p>
    Metode putJsContent dari <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> digunakan untuk memanggil isi dari file javascript yang dibungkus dalam file php kedalam template html.
  </p>
  <p>
    Untuk pemanggilan di viewnya, metode ini membutuhkan <DocLink to="/4.0/controller/getjscontent/">getJsContent()</DocLink> yang diapit didalam tag script.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah contoh pengunaan dari metode putJsContent.
  </p>
  <CodeSnippet src="4.0/controller/putjscontent/1" />

  <h3>Parameter</h3>
  <p>Metode putJsContent memiliki 2 parameter, yakni $content_location dan $data. Metode ini mengembalikan objek controller saat ini (<code>$this</code>).</p>

  <h4>$content_location</h4>
  <p>
    Nilai dari <code>$content_location</code> diisi dengan alamat view js yang ada didalam file php, relatif dari lokasi tema yang digunakan.
  </p>

  <h4>$data</h4>
  <p>
    Nilai dari parameter <code>$data</code> dapat berisi <code>array of array</code> untuk dilemparkan ke dalam view component dari controller.
    <code>Kunci array</code> dari isi parameter ini akan dipecah menjadi variabel biasa ketika dipanggil pada view.
  </p>

  <h2>Contoh Penggunaan</h2>
  <p>Berikut ini adalah contoh penggunaan dari metode <code>putThemeContent</code> dalam controller.</p>
  <CodeSnippet src="4.0/controller/putjscontent/2" />
  <p>
    Sementara untuk file dan struktur direktorinya berdasarkan contoh kode diatas, yaitu:
  </p>
  <CodeSnippet src="4.0/controller/putjscontent/3" />

  <h3>Contoh isi dari home_bottom.php</h3>
  <p>Berikut ini adalah contoh isi kode dari home_bottom.php</p>
  <CodeSnippet src="4.0/controller/putjscontent/4" />

  <div class="message is-info">
    <div class="message-body">
      <p>
        <b>Info</b>
      </p>
      <p>
        Metode <DocLink to="/4.0/controller/putthemecontent/">putThemeContent <i class="fa fa-window-restore"></i></DocLink>, <DocLink to="/4.0/controller/putjscontent/">putJsContent <i class="fa fa-window-restore"></i></DocLink> dan <DocLink to="/4.0/controller/loadlayout/">loadLayout <i class="fa fa-window-restore"></i></DocLink> memiliki kemampuan untuk mem-buffer view, sehingga view ditampung terlebih dahulu sebelum ditampilkan ke browser melalui metode <DocLink to="/4.0/controller/render/">render <i class="fa fa-window-restore"></i></DocLink>.
      </p>
    </div>
  </div>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/loadlayout/" class="btn">
        <i class="fa fa-chevron-left"></i>
        loadLayout
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/putjsfooter/" class="btn">
        putJsFooter
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode putJsContent',
  description: 'Pelajari selengkapnya tentang metode putJsContent dari kelas SENE_Controller di Seme Framework 4'
}
</script>
