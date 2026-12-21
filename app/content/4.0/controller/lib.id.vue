<template>
              <h1 class="">Metode Lib</h1>
              <p>
                Metode lib dari kelas SENE_Controller digunakan untuk memanggil kelas pustaka (<em>library</em>) supaya dapat menjadi bagian dari kelas controller yang memanggilnya.
              </p>
              <p>
                Secara teknis, metode lib akan otomatis menginstansiasi kelas pustaka sehingga menjadi <b>properti</b> dari kelas yang memanggilnya.
              </p>
              <p>
                Terus apa nama propertinya kalau dibuat otomatis? Nama propertinya akan sama dengan nama filenya tapi tanpa akhiran <code>.php</code>.
              </p>
              <p>Untuk penjelasan lengkapnya mari kita lihat contoh kode.</p>

              <CodeSnippet src="4.0/controller/lib/5" />

              <div class="message is-warning">
                <div class="message-body">
                  <p>This <b>lib</b> method only affected for single file class library.</p>
                  <p>For using 3rd party library like from <code>composer</code> you can read it from <DocLink to="/4.0/library/3rd-party">3rd library section</DocLink>.</p>
                </div>
              </div>

              <h2>Bentuk Umum</h2>
              <p>
                Metode lib memiliki bentuk umum sebagai berikut.
              </p>
              <CodeSnippet src="4.0/controller/lib/6" />

              <h2>Parameter</h2>
              <p>Metode lib terdiri dari 3 parameter yaitu <code>$filename_location</code>, <code>$alias</code> dan <code>$embeeding_type</code>.</p>

              <h3>$filename_location</h3>
              <p>Lokasi dan nama file library yang akan digunakan <b>tanpa akhiran</b><code>.php</code>.</p>
              <p>Library yang digunakan oleh Seme Framework baik direktori maupun filenya harus selalu relatif terhadap direktori <code>kero/lib</code>.</p>
              <p>Jadi pastikan library sudah ada didalam direktori  <code>kero/lib</code> tersebut.</p>

              <h4>Contoh</h4>
              <p>Berikut ini adalah contoh pemanggilan library secara langsung</p>
              <CodeSnippet src="4.0/controller/lib/7" />
              <div class="message is-info">
                <div class="message-body">
                  <p>Saat memuat pustaka dari sub direktori, awalan jalur tidak akan digunakan sebagai nama model objek.</p>
                  <p>Jadi, berhati-hatilah dalam memilih perpustakaan kelas penamaan atau alias.</p>
                  <p>Jika perlu, Anda dapat menduplikasi kelas perpustakaan untuk menghindari konflik dengan sufiks tambahan dengan angka.</p>
                  <p>contoh <code>kero/lib/seme_email2.php</code> lalu nama kelas <code>Seme_Email2</code>.</p>
                </div>
              </div>

              <h3>$alias</h3>
              <p>Tujuan alias untuk menyingkat nama model yang kita buat menjadi SENE_Controller.</p>
               <p>Alias dapat berisi alfanumerik dan garis bawah apa pun.</p>
               <p>Ini contohnya:</p>
              <CodeSnippet src="4.0/controller/lib/8" />

              <p>Dengan contoh ini, seme_email akan menjadi bagian dari kelas SENE_Controller sebagai objek <code>eml</code></p>
               <p>Ini contoh lengkapnya:</p>
              <CodeSnippet src="4.0/controller/lib/3" />
              <div class="message is-success">
                <div class="message-body">
                  <p><b>Tips</b></p>
                  <p>Jika bingung cara mengisi nama alias, bisa diambil dari huruf depan setiap nama kelas.</p>
                  <p>contoh, <code>kero/lib/seme_email.php</code> lalu aliasnya menjadi <code>se</code>.</p>
                </div>
              </div>

              <h3>$embeeding_type</h3>
              <p>Tujuan embeeding_type adalah untuk mengaktifkan objek autoinstantiate atau tidak.</p>
               <p>Jika nilainya sama dengan <code>lib</code>, library akan dibuat instance-nya dengan nama yang sama dengan nama file library.</p>
               <p>Jika tidak, perpustakaan hanya akan disertakan tanpa membuat instance.</p>
              <p>Berikut adalah contohnya:</p>
              <CodeSnippet src="4.0/controller/lib/9" />
              <p>Dengan contoh ini, seme_email akan menjadi bagian dari kelas SENE_Controller sebagai objek <code>eml</code></p>
              <p>Here is the full example:</p>
              <CodeSnippet src="4.0/controller/lib/4" />
              <div class="message is-info">
                <div class="message-body">
                  <p>Jika nilai <code>$embeeding_type</code> tidak sama dengan <code>lib</code>, parameter kedua akan diabaikan.</p>
                </div>
              </div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/controller/input/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Properti Input
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/controller/load/" class="btn">
              Metode Load
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Metode lib',
  description: 'Pelajari selengkapnya tentang metode lib dari kelas SENE_Controller di Seme Framework versi 4.0.0'
}
</script>
