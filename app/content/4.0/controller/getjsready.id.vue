<template>
  <h1 class="">Metode getJsReady</h1>
  <p>
    Metode <code>getJsReady</code> digunakan untuk mengambil view component javascript yang tersimpan dari metode <DocLink to="/4.0/controller/putjsready">putJsReady <i class="fa fa-window-restore"></i></DocLink>.
    Pastikan untuk memanggil metode ini hanya didalam block <a href="https://stackoverflow.com/questions/3698200/window-onload-vs-document-ready#answer-3698214" target="_blank">document ready <i class="fa fa-external-link"></i></a> javascript.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum metode <code>getJsReady</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/getjsready/1" />

  <h3>Parameter</h3>
  <p>
    Metode ini tidak memiliki parameter.
  </p>

  <h2>Contoh</h2>
  <p>
    Biasanya metode ini hanya dipanggil didalam file layout atau didalam view component.
    Berikut ini adalah contoh penggunaanya pada file layout <code>col-1.php</code>.
  </p>
  <CodeSnippet src="4.0/controller/getjsready/2" />

  <h3>Contoh struktur file dan direktori</h3>
  <p>
    Sementara, untuk struktur file dan direktorinya.
  </p>
  <CodeSnippet src="4.0/controller/getjsready/3" />

  <h3>Contoh source code pada kelas Controller</h3>
  <p>
    Ini adalah contoh kode untuk penggunaan di controllernya.
  </p>
  <CodeSnippet src="4.0/controller/getjsready/4" />
  <h3>Contoh isi home_bottom.php</h3>
  <p>
    Berikut ini adalah contoh isi source code untuk <code>home_bottom.php</code> yang berisi kode JavaScript.
  </p>
  <CodeSnippet src="4.0/controller/getjsready/5" />
  <br>
  <p>
    Variabel <code>$data</code> yang diteruskan ke metode <code>putJsContent</code>, telah diekstraksi menjadi variabel asli tergantung pada nama kunci array.
    Dalam hal ini, <code>$data[&#x27;admin_name&#x27;]</code> diubah menjadi <code>$admin_name</code> jika dipanggil di dalam file <code>home_bottom.php</code>.
  </p>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/getjsfooter" class="btn">
        <i class="fa fa-chevron-left"></i>
        Metode Get JS Footer
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/getkey" class="btn">
        Metode Get Key
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode getJsReady',
  description: 'Pelajari selengkapnya tentang metode getJsReady dari SENE_Controller di Seme Framework versi 4.'
}
</script>
