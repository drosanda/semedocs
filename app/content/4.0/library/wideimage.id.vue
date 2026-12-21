<template>
  <h1 class="">Library WideImage</h1>
  <p>
    WideImage dengan Seme Framework berjalan dengan baik, baca selengkapnya tentang <a href="http://wideimage.sourceforge.net/" target="_blank">WideImage <i class="fa fa-external-link"></i></a>.
  </p>

  <h2>Cara Install</h2>
  <p>
    Download library WideImage, buka direktori <code>app/kero/lib</code>, kemudian buat direktori baru bernama <code>wideimage</code>, setelah itu <em>copy paste</em> isi library-nya ke direktori tersebut.
  </p>
  <CodeSnippet src="4.0/library/wideimage/1" />

  <h2>Memanggil Library</h2>
  <p>
    Untuk memanggil library, gunakan metode <DocLink to="/4.0/controller/lib/">lib <i class="fa fa-window-restore"></i></DocLink> di kelas controller.
  </p>
  <CodeSnippet src="4.0/library/wideimage/2" />

  <h2>Contoh Pengguaan</h2>
  <p>
    Berikut ini adalah contoh metode private yang menggunakan <code>WideImage</code> untuk merubah ukuran gambar yang telah selesai diupload.
  </p>
  <CodeSnippet src="4.0/library/wideimage/3" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/library/seme_log/" class="btn">
      <i class="fa fa-chevron-left"></i>
        Seme_Log
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/cli/" class="btn">
        CLI
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Library WideImage',
  description: 'Pelajari penggunaan library WideImage dengan Seme Framework 4.'
}
</script>
