<template>
  <h1 class="">Metode View</h1>
  <p>
    Metode <code>view</code> digunakan untuk memanggil file <code>view</code> dan langsung ditampilkan ke browser.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum metode <code>view</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller" target="_blank">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/view/1" />
  <h3>Parameter</h3>
  <p>
    Metode ini memiliki 1 paremeter wajib yaitu $file_location.
  </p>
  <h4>$file_location</h4>
  <p>
    Nilai dari parameter <code>$file_location</code> merupakan sebuah string yang merujuk pada lokasi file view didalam direktori <code>app/view</code>.
    Isi dari nilai ini tidak perlu diberi akhiran <code>.php</code>.
  </p>

  <h4>$data</h4>
  <p>
    Nilai dari parameter <code>$data</code> dapat berisi <code>array of array</code> untuk dilemparkan ke dalam view dari controller.
    <code>Kunci array</code> dari isi parameter ini akan dipecah menjadi variabel biasa ketika dipanggil pada view.
  </p>

  <h2>Contoh</h2>
  <p>
    Berikut ini adalah contoh penggunaan metode <code>view</code>.
  </p>
  <CodeSnippet src="4.0/controller/view/2" />

  <h3>Contoh Pada File Viewnya</h3>
  <p>
    Berikut ini adalah contoh isi dari  file <code>app/view/contoh.php</code>.
    Dari contoh ini kita akan melihat bagaimana isi dari parameter <code>$data</code> array key-nya akan dipecah menajdi variabel biasa.
  </p>
  <CodeSnippet src="4.0/controller/view/3" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/settitle/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Set Title
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/cli" class="btn">
        CLI
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode putThemeContent',
  description: 'Pelajari cara penggunaan metode putThemeContent dari kelas SENE_Controller di Seme Framework 4.'
}
</script>
