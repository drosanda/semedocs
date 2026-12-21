<template>
  <h1 class="">Seme Log</h1>
  <p>Seme Log adalah library untuk mencatat beberapa teks atau hasil ke dalam file log. Seme log akan membuat dan meletakkan file baru <code>seme.log</code> di proyek root atau di <code>app/cache/seme.log</code> tergantung akses direktori pada skrip Anda.</p>
  <hr>
  <h2>Cara Pengunaan</h2>
  <p>Pertama kita harus memuat perpustakaan dengan menggunakan perpustakaan yang dimuat:</p>
  <p><code>$this-&#x3E;lib('seme_log');</code></p>
  <p>Anda dapat menempatkan pemuat perpustakaan di <u>konstruktor kelas controller</u> atau pada setiap <u>metode di kelas controller</u>.</p>

  <h2>Penggunaan Dasar</h2>
   <p>Seme Log hanya memiliki satu metode yang disebut <b>write</b> untuk menulis log ke dalam file log. Ini contohnya:</p>

  <CodeSnippet src="4.0/library/seme_log/4" />
    <p>Dan inilah hasilnya jika kita membuka file <code>seme.log</code></p>

    <CodeSnippet src="4.0/library/seme_log/3" />
    <h3>Hasil Lanjutan</h3>
    <p>Jika Anda menggunakan Sistem Operasi *nix, Anda dapat menjalankan perintah <code>tail -f seme.log</code> untuk menampilkan log yang berjalan.</p>

    <div class="nav-bottom">
      <div class="nav-bottom-left">
        <DocLink to="/4.0/library/seme_email/" class="btn">
          <i class="fa fa-chevron-left"></i>
          Seme_Email
        </DocLink>
      </div>
      <div class="nav-bottom-right">
        <DocLink to="/4.0/library/wideimage/" class="btn">
          WideImage
          <i class="fa fa-chevron-right"></i>
        </DocLink>
      </div>
    </div>
</template>

<script>
export const meta = {
  title: 'Perpustakaan Seme Log',
  description: 'Pelajari selengkapnya tentang Perpustakaan (library) Seme_Log di Seme Framework versi 4.0.0'
}
</script>
