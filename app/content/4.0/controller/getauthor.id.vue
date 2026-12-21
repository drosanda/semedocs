<template>
  <h1 class="">Metode getAuthor</h1>
  <p>
    Metode <code>getAuthor</code> digunakan untuk mengambil nilai string yang disetel melalui metode <DocLink to="/4.0/controller/setauthor/">setAuthor <i class="fa fa-window-restore"></i></DocLink>.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini bentuk umum penggunaan metode <code>getAdditionalBefore</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/getauthor/1" />

  <h3>Parameter</h3>
  <p>
    Metode ini tidak membutuhkan parameter apapun.
  </p>

  <h2>Contoh</h2>
  <p>
    Berikut ini adalah contoh penggunaan untuk metode <code>getAuthor</code> yang diimplementasikan pada file layout <code>col-1.php</code>.
  </p>
  <CodeSnippet src="4.0/controller/getauthor/2" />

  <p>
    Kemudian ini adalah ilustrasi struktur direktorinya.
  </p>
  <CodeSnippet src="4.0/controller/getauthor/3" />

  <p>
    Kemudian ini adalah isi dari controller <code>home.php</code>.
  </p>
  <CodeSnippet src="4.0/controller/getauthor/4" />

  <p>
    Sehingga hasil dari getAuthor akan bernilai <code>Daeng R</code>.
  </p>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/getadditionalbefore/" class="btn">
        <i class="fa fa-chevron-left"></i>
        getAdditionalBefore
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/getcanonical/" class="btn">
        getCanonical
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode getAuthor',
  description: 'Pelajari selengkapnya tentang metode getAuthor dari SENE_Controller di Seme Framework 4.'
}
</script>
