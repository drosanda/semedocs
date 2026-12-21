<template>
  <h1 class="">Metode getTitle</h1>
  <p>
    Metode getTitle digunakan untuk mengambil judul halaman berdasarkan metode <DocLink to="/4.0/controller/settitle/">setTitle</DocLink>.
  </p>

  <h2>Bentuk Umum</h2>
  <p>Berikut ini adalah bentuk umum metode <code>getTitle</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink></p>
  <CodeSnippet src="4.0/controller/gettitle/1" />

  <h3>Parameter</h3>
  <p>
    Metode ini tidak memiliki parameter.
  </p>

  <h2>Contoh Penggunaan</h2>
  <p>
    Biasanya metode ini hanya dipanggil didalam file layout atau didalam view component.
    Berikut ini adalah contoh penggunaanya pada file layout <code>col-1.php</code>.
  </p>
  <CodeSnippet src="4.0/controller/gettitle/2" />

  <p>
    Sementara, untuk struktur file dan direktorinya.
  </p>
  <CodeSnippet src="4.0/controller/gettitle/3" />

  <p>
    Ini adalah contoh kode untuk penggunaan di controllernya.
  </p>
  <CodeSnippet src="4.0/controller/gettitle/4" />

  <p>
    Sementara untuk judulnya sekarang berisi <code>Hello World!</code>.
  </p>
  <img width="674" height="158" src="/img/controller/browser-title-example.png" alt="Browser title example" />

  <br>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/getkey/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Metode getKey
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/input/" class="btn">
        Properti Input
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode getTitle',
  description: 'Pelajari selengkapnya tentang metode getTitle dari SENE_Controller di Seme Framework 4.'
}
</script>
