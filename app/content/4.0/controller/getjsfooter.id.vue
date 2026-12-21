<template>
  <h1 class="">Metode getJsFooter</h1>
  <p>
    Metode <code>getJsFooter</code> digunakan untuk mengambil list tag <code>script</code> yang diperoleh dari <DocLink to="/4.0/view/theme_json">theme.json</DocLink> untuk ditampilkan dalam layout.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum metode <code>getJsFooter</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/getjsfooter/1" />

  <h3>Parameter</h3>
  <p>
    Metode ini tidak memiliki parameter.
  </p>

  <h2>Contoh</h2>
  <p>
    Biasanya metode ini hanya dipanggil didalam file layout atau didalam view component.
    Berikut ini adalah contoh penggunaanya pada file layout <code>col-1.php</code>.
  </p>
  <CodeSnippet src="4.0/controller/getjsfooter/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/getjscontent" class="btn">
        <i class="fa fa-chevron-left"></i>
        Metode Get JS Content
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/getjsready" class="btn">
        Metode Get JS Ready
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode getJsFooter',
  description: 'Pelajari selengkapnya tentang metode getJsFooter dari SENE_Controller di Seme Framework versi 4.'
}
</script>
