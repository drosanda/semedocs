<template>
  <h1 class="">Metode getThemeElement</h1>
  <p>
    Metode <code>getThemeElement</code> digunakan untuk menaggil html elemen atau komponen html yang sudah kita buat sebelumnya kedalam suatu file yang ada didalam <em>view</em>.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini bentuk umum penggunaan metode <code>getThemeElement</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/getthemeelement/1" />

  <h3>Parameter</h3>
  <p>
    Metode ini terdiri 2 parameter wajib dan 1 parameter opsional.
  </p>

  <h4>$view_location</h4>
  <p>
    Lokasi file html berekstensi php yang sudah kita definisikan. File ini relatif terhadap tema yang di definisikan pada controller.
  </p>

  <h4>$__forward</h4>
  <p>
    Variable global yang sudah terdefinisi dan bisa diteruskan ke html view yang akan dipanggil.
  </p>

  <h4>$cacheable</h4>
  <p>
    Parameter opsional untuk menentukan bahwa komponen html yang dipanggil sudah dalam kondisi ter<em>cache</em>.
  </p>

  <h2>Contoh Penggunaan</h2>
  <p>
    Metode ini dapat digunakan di dalam layout file seperti didalam file <code>page/col-1.php</code>.
  </p>
  <CodeSnippet src="4.0/controller/getthemeelement/2" />

  <p>
    Ini adalah struktur <em>file</em> dan direktori untuk <code>page/html/head</code>.
  </p>
  <CodeSnippet src="4.0/controller/getthemeelement/3" />
  <p>
    Kemudian ini adalah contoh kode dari <code>page/html/head.php</code>
  </p>

  <CodeSnippet src="4.0/controller/getthemeelement/4" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/getshortcuticon/" class="btn">
        <i class="fa fa-chevron-left"></i>
        getShortcutIcon
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/gettitle/" class="btn">
        getTitle
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode getThemeElement',
  description: 'Pelajari selengkapnya tentang metode getThemeElement dari SENE_Controller di Seme Framework versi 4.'
}
</script>
