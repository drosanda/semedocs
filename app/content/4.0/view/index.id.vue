<template>
              <h1 class="">View</h1>
              <p>
                Dengan konsep MVC pada Seme Framework, semua kode view ini harus dipisah dari Controller maupun model untuk membuat penyusunan kode menjadi rapi.
                View atau tampilan digunakan oleh Seme Framework untuk menampilkan sebuah tampilan yang berasal dari HTML.
                Biasanya file untuk tampilan yang berisi HTML ini disimpan di dalam direktori <code>app/view/</code> dengan akhiran file <code>.php</code>.
              </p>

              <h2>Struktur File dan Direktori untuk View</h2>
              <p>
                Sebelum melanjutkan ke pembahasan selanjutnya, alangkah lebih baik kita mempelari contoh struktur file direktori untuk vew.
              </p>

              <CodeSnippet src="4.0/view/index/7" />


    					<h2>Cara Memanggil File View</h2>
    					<p>
                Seme Framework telah menyediakan metode untuk memanggil file view <b>secara manual</b> (tanpa tema) yakni dengan metode <DocLink to="/4.0/controller/view">View <i class="fa fa-window-restore"></i></DocLink> dari kelas <code>SENE_Controller</code>.
                Untuk selengkapnya mari kita lihat contoh 1.
              </p>

    					<h3>Contoh 1</h3>
              <p>
                Sebelum memulai contoh, pastikan bahwa Seme Framework telah di <DocLink to="/4.0/downloads">instal <i class="fa fa-window-restore"></i></DocLink> sesuai dengan panduan.
                Pertama-tama buat file baru di <code>app/view/template.php</code>.
                Kemudian isikan <i>source code</i> seperti ini pada file tersebut:
              </p>
              <CodeSnippet src="4.0/view/index/1" />

              <p>Kemudian, setelah itu edit controller Home yang ada di <code>app/controller/home.php</code> dan ganti isiinya menjadi seperti <i>source code</i> seperti ini:</p>
              <CodeSnippet src="4.0/view/index/8" />
    					<p>Jika telah selesai, cobalah buka alamat <code>http://localhost/seme_framework/</code> apakah akan muncul seperti HTML yang sudah disetel sebelumnya?</p>

              <hr>
    					<h2>Mengirim Data ke View</h2>
              <p>
                Seme Framework memiliki kemampuan untuk mengirim data yang telah dipanggil atau dibuat di controller kedalam view.
                Tapi, hanya mengizinkan satu <code>variabel</code> saja yang dapat dilemparkan kedalam view.
                Oleh karena itu, kita harus membuat variabel tersebut bertipe data <code>array</code> supaya dapat menampung banyak nilai.
                Pada view, <code>kunci array</code> dari array yang dilemparkan dari controller, akan menjadi variabel baru.
                Untuk selengkapnya mari kita lihat contoh 2.
              </p>

    					<h3>Contoh 2</h3>
              <p>
                Sebelum memulai contoh, pastikan bahwa Seme Framework telah di <DocLink to="/4.0/downloads">instal <i class="fa fa-window-restore"></i></DocLink> sesuai dengan panduan.
                Pertama-tama buat file view didalam direktori <code>app/view/template2.php</code>.
                Kemudian tambahkan <i>source code</i> seperti ini:
              </p>
              <CodeSnippet src="4.0/view/index/9" />

              <p>
                Kemudian, setelah itu edit controller Home yang ada di <code>app/controller/home.php</code> dan ganti isiinya menjadi seperti <i>source code</i> seperti ini:
              </p>
              <CodeSnippet src="4.0/view/index/10" />
    					<p>
                Jika telah selesai, cobalah buka alamat <code>http://localhost/seme_framework/</code> apakah akan muncul seperti HTML yang sudah disetel sebelumnya?
              </p>
              <hr>
              <p>Demikian pembahasan tentang konsep View pada Seme Framework, mari kita pelajari selengkapnya tentang:</p>
                <ul>
                  <li><DocLink to="/4.0/view/theme">Tema <i class="fa fa-window-restore"></i></DocLink></li>
                  <li><DocLink to="/4.0/tutorial/introduction/#part2">Tutorial Pembuatan Tema <i class="fa fa-window-restore"></i></DocLink></li>
                </ul>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/model/where" class="btn">
            <i class="fa fa-chevron-left"></i>
              Model Where
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/view/variable" class="btn">
              Variabel
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'View',
  description: 'Pelajari selengkapnya konsep dan penggunaan View di Seme Framework versi 4.'
}
</script>
