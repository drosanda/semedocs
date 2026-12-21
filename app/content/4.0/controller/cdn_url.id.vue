<template>
  <h1 class="">Metode cdn_url</h1>
  <p>
    Metode cdn_url ada di SENE_Controller yang berguna untuk memanggil file aset dengan URL awalan dari Content Delivery Network (CDN).
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini bentuk umum penggunaan metode <code>cdn_url</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/cdn_url/1" />

  <h3>Parameter</h3>
  <p>Metode cdn_url miliki 1 parameter, yakni $location.</p>

  <h4>$location</h4>
  <p>Nilai dari $location bisa diisi dengan alamat URL lanjutan dari awalan CDN.</p>

  <h2>Pengaturan</h2>
  <p>
    Nilai dari CDN URL diambil dari pengaturan Seme Framework, berikut ini adalah contoh pengaturan dari file development.php.
  </p>
  <CodeSnippet src="4.0/controller/cdn_url/2" />

  <h2>Contoh Penggunaan</h2>
  <p>
    Berikut ini adalah contoh potongan kode untuk penggunaan metode cdn_url pada templat view.
  </p>

  <CodeSnippet src="4.0/controller/cdn_url/3" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Controller
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/constructor/" class="btn">
        Constructor
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode CDN URL',
  description: 'Pelajari metode cdn_url dari kelas SENE_Controller untuk Seme Framework 4'
}
</script>
