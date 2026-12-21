<template>
  <h1 class="">Metode putThemeContent</h1>
  <p>
    Metode putThemeContent digunakan untuk memanggil file <code>view component</code> dari sebuah tema.
    Untuk memanggil view component yang lain, metode ini bisa digunakan berkali-kali.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum metode <code>putThemeContent</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller" target="_blank">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/putthemecontent/1" />
  <h3>Parameter</h3>
  <p>
    Metode ini memiliki 1 paremeter wajib yaitu $content_location.
  </p>
  <h4>$content_location</h4>
  <p>
    Nilai dari parameter <code>$content_location</code> merupakan sebuah string yang merujuk pada lokasi file view component didalam tema terpilih.
    Isi dari nilai ini tidak perlu diberi akhiran <code>.php</code>.
  </p>

  <h4>$data</h4>
  <p>
    Nilai dari parameter <code>$data</code> dapat berisi <code>array of array</code> untuk dilemparkan ke dalam view component dari controller.
    <code>Kunci array</code> dari isi parameter ini akan dipecah menjadi variabel biasa ketika dipanggil pada view.
  </p>

  <h3>Nilai Kembalian</h3>
  <p>Metode ini mengembalikan objek controller saat ini (<code>$this</code>), sehingga pemanggilannya dapat dirangkai.</p>

  <h2>Contoh</h2>
  <p>
    Berikut ini adalah contoh penggunaan metode putThemeContent.
  </p>

  <h3>Strukur File dan Direktori</h3>
  <p>
    Sebelum memahami penggunaan kode, pahami terlebih dahulu ilustrasi struktur file dan direktorinya.
  </p>
  <CodeSnippet src="4.0/controller/putthemecontent/2" />

  <h3>Contoh Controller</h3>
  <p>
    Berikut ini adalah contoh kode penggunaan metode <code>putThemeContent</code> pada controller home.
    Pada controller, ada variabel <code>$data</code> yang akan dikirim ke view.
  </p>
  <CodeSnippet src="4.0/controller/putthemecontent/3" />

  <h3>Contoh View Compoent</h3>
  <p>
    Berikut ini adalah contoh isi dari  file <code>home/slider.php</code>.
    Dari contoh ini kita akan melihat bagaimana isi dari parameter <code>$data</code> array key-nya akan dipecah menajdi variabel biasa.
  </p>
  <CodeSnippet src="4.0/controller/putthemecontent/4" />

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
      <DocLink to="/4.0/controller/putjsready/" class="btn">
        <i class="fa fa-chevron-left"></i>
        putJsReady
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/render/" class="btn">
        render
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
