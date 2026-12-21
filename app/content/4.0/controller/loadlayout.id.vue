<template>
  <h1 class="">Metode loadLayout</h1>
  <p>
    Metode <code>loadLayout</code> digunakan untuk memanggil view layout dalam suatu tema.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini bentuk umum penggunaan metode <code>loadLayout</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/loadlayout/5" />

  <h3>Parameter</h3>
  <p>
    Metode ini memiliki 1 parameter wajib dan 1 parameter opsional.
  </p>

  <h4>$layout</h4>
  <p>
    Nilai dari <code>$layout</code> dapat berisi string dari layout yang ingin digunakan.
    Pelajari tentang persyaratan file layout di <DocLink to="/4.0/view/theme/#requirement_layout">Tema Tampilan <i class="fa fa-window-restore"></i></DocLink> Seme Framework.
  </p>

  <h4>$data</h4>
  <p>
    Nilai dari parameter <code>$data</code> dapat berisi <code>array of array</code> untuk dilemparkan ke dalam view component dari controller.
    <code>Kunci array</code> dari isi parameter ini akan dipecah menjadi variabel biasa ketika dipanggil pada view.
  </p>

  <h2>Contoh Penggunaan</h2>
  <p>Berikut ini adalah contoh penggunaan dari metode loadLayout.</p>
  <CodeSnippet src="4.0/controller/loadlayout/6" />
  <p>
    Dalam potongan kode contoh tersebut, tema yang digunakan bernama <code>front</code> dan layout yang digunakan <code>col-1</code>.
    Kedua direktori dan file ini harus sudah ada baik secara struktur file maupun direktori.
    Untuk lebih lengkapnya lihat ilustrasi
  </p>
  <CodeSnippet src="4.0/controller/loadlayout/7" />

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

  <div class="message is-success">
    <div class="message-body">
      <p><b>Penamaan file layout</b></p>
      <p>Jika sulit menentukan penamaan file layout, berikut ini adalah contoh nama file dan tipsnya:</p>
        <ul>
          <li><b>col-1.php</b> satu halaman penuh, tidak ada menu samping.</li>
          <li><b>col-2-left.php</b> halaman dibagi 2 bagian kolom, menu samping ada di sebelah kiri.</li>
          <li><b>col-2-right.php</b> halaman dibagi 2 bagian kolom, menu samping ada di sebelah kanan.</li>
          <li><b>col-3.php</b> halaman dibagi tiga bagian kolom.</li>
          <li><b>login.php</b> layout khusus untuk login.</li>
          <li><b>homepage.php</b> layout khusus untuk homepage / halaman utama.</li>
        </ul>
    </div>
  </div>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/loadcss/" class="btn">
        <i class="fa fa-chevron-left"></i>
        loadCss
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/putjscontent/" class="btn">
        putJsContent
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode loadLayout',
  description: 'Pelajari selengkapnya tentang metode loadLayout dari kelas SENE_Controller di Seme Framework 4'
}
</script>
