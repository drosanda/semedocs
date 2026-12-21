<template>
  <h1 class="">Metode loadCss</h1>
  <p>Metode loadCss ada di SENE_Controller yang berguna untuk memanggil CSS dengan URL tertentu melalui controller.</p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini bentuk umum penggunaan metode loadCss dari kelas SENE_Controller.
  </p>
  <CodeSnippet src="4.0/controller/loadcss/1" />

  <h3>Parameters</h3>
  <p>Metode loadCss miliki 2 parameter, yakni $src dan $utype.</p>

  <h3>$src</h3>
  <p>Nilai dari $src ini bisa menggunakan URL relatif dengan memanfaatkan fungsi <DocLink to="/4.0/globals/#fungsi_base_url">base_url()</DocLink> atau <DocLink to="/4.0/controller/cdn_url/">cdn_url()</DocLink>.</p>

  <h3>$utype</h3>
  <p>Nilai dari $utype ini bisa berisi <code>'before'</code> atau <code>'after'</code> atau <code>''</code> (string kosong).</p>
  <p>Before berarti css akan ditambahkan sebelum list yang ada di <code>app/view/NAMA_TEMA/theme.json</code>.</p>
  <p>After berarti css akan ditambahkan setelah list yang ada di <code>app/view/NAMA_TEMA/theme.json</code>.</p>

  <h3>Contoh Penggunaan</h3>
  <p>
    Berikut ini adalah contoh lengkap untuk penggunaan metode loadCss dari SENE_Controller.
  </p>

  <h3>CSS Eksternal</h3>
  <p>
    Berikut ini adalah contoh kode untuk penggunaan CSS Eksternal.
  </p>
  <CodeSnippet src="4.0/controller/loadcss/2" />


  <h3>CSS Relative</h3>
  <p>
    Berikut ini adalah contoh pemanggilan CSS yang lokasinya relatif terhadap alamat framework.
  </p>
  <CodeSnippet src="4.0/controller/loadcss/3" />


  <h3>Contoh Lengkap</h3>
  <p>
    Berikut ini adalah contoh kode penggunaan loadCss di controller pada file blog.php.
  </p>

  <CodeSnippet src="4.0/controller/loadcss/4" />

  <div class="message is-warning">
    <div class="message-body">
      <p><b>Perhatian</b></p>
      <p>Supaya metode loadCss dapat berjalan dengan baik, pastikan sudah memanggil:</p>
      <ul>
        <li>&#x3C;?php $this-&#x3E;getAdditionalBefore()?&#x3E;</li>
        <li>&#x9;&#x3C;?php $this-&#x3E;getAdditional()?&#x3E;</li>
        <li>&#x9;&#x3C;?php $this-&#x3E;getAdditionalAfter()?&#x3E;</li>
      </ul>
      <p>Didalam templat header tema.</p>
    </div>
  </div>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/load/" class="btn">
        <i class="fa fa-chevron-left"></i>
        load
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/loadlayout/" class="btn">
        loadLayout
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode loadCss',
  description: 'Pelajari selengkapnya tentang metode loadCss dari kelas SENE_Controller di Seme Framework 4'
}
</script>
