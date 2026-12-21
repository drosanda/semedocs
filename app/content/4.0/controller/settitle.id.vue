<template>
  <h1 class="">Metode setTitle</h1>
  <p>
    Metode <code>setTitle</code> digunakan untuk menyetel nilai title, sehingga ketika dipanggil oleh metode <DocLink to="/4.0/controller/gettitle/">getTitle</DocLink> tidak kosong.
  </p>
  <img width="674" height="158" src="/img/controller/browser-title-example.png" alt="Browser title example" />

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum metode <code>setTitle</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/settitle/1" />

  <h3>Parameter</h3>
  <p>
    Metode setTitle method memiliki 1 parameter wajib.
  </p>

  <h4>$page_title</h4>
  <p>
    Nilai dari parameter ini berjenis string dan dapat digunakan untuk memberi judul pada suatu halaman
  </p>

  <h2>Contoh Penggunaan</h2>
  <p>Berikut ini adalah contoh kode penggunaan untuk metode <code>setTitle</code>.</p>
  <CodeSnippet src="4.0/controller/settitle/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/putthemecontent/" class="btn">
        <i class="fa fa-chevron-left"></i>
        putThemeContent
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/resetthemecontent/" class="btn">
        resetThemeContent
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode setTitle',
  description: 'Pelajari selengkapnya tentang metode setTitle dari SENE_Controller di Seme Framework 4.'
}
</script>
