<template>
  <h1 class="">Metode getJsContent</h1>
  <p>
    Metode <code>getJsContent</code> digunakan untuk menampilkan output (<em>echo</em>) isi javascript yang telah disimpan oleh metode <DocLink to="/4.0/controller/putjscontent">putJsContent  <i class="fa fa-window-restore"></i></DocLink>.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum metode <code>getJsContent</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/getjscontent/1" />

  <h3>Parameter</h3>
  <p>
    Metode ini tidak memiliki parameter.
  </p>

  <h2>Contoh</h2>
  <p>
    Biasanya metode ini hanya dipanggil didalam file layout atau didalam view component.
    Berikut ini adalah contoh penggunaanya pada file layout <code>col-1.php</code>.
  </p>
  <CodeSnippet src="4.0/controller/getjscontent/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/geticon" class="btn">
        <i class="fa fa-chevron-left"></i>
        Metode Get Icon
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/getjsfooter" class="btn">
        Metode Get JS Footer
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode getJsContent',
  description: 'Pelajari selengkapnya tentang metode getJsContent dari SENE_Controller di Seme Framework versi 4.'
}
</script>
