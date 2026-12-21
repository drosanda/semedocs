<template>
              <h1 class="">Perpustakaan (Library)</h1>
              <p>Library adalah file kumpulan file yang dapat Anda gunakan di dalam Seme Framework. Anda dapat menemukan perpustakaan kami di <code>kero/lib/</code>. Seme Framework memiliki 3 metode untuk memuat pustaka.</p>
              <ol>
                <li>membuat instance objek perpustakaan secara otomatis,</li>
                <li>membuat instance objek perpustakaan dengan menggunakan nama yang berbeda</li>
                <li>hanya menyertakan file library, sehingga Anda dapat membuat instance dengan menggunakan nama kelasnya.</li>
              </ol>
              <hr>
              <h2>Memuat Perpustakaan</h2>
              <p>Anda dapat memuat pustaka dari pengontrol dengan menggunakan metode lib. Metode lib memiliki 3 parameter yang diperlukan:</p>
              <ul>
                <li>Lokasi file library relatif terhadap <code>kero/lib/</code>.</li>
                <li>Nama objek, nama default adalah nama kelas dengan format <strong>huruf kecil (<em>lowercase</em>)</strong>.</li>
                <li>Metode sertakan. anda dapat menggunakan nilai inc jika Anda hanya <code>require_once</code> hanya lib Anda. Jika tidak, perpustakaan akan membuat instance secara otomatis.</li>
              </ul>
              <p>Contoh memuat perpustakaan json di kelas <code>app/controller/home.php</code>:</p>

              <CodeSnippet src="4.0/library/index/1" />
           <p>Setelah itu Anda dapat membuka base_url Anda di browser dan melihat apa yang Anda dapatkan.</p>
           <h2>Daftar Perpustakaan</h2>
           <p>Berikut adalah daftar library yang saat ini ada di Seme Framework:</p>
            <ul>
              <li><DocLink to="/4.0/library/seme_log/">Seme Log - Logger</DocLink></li>
              <li><DocLink to="/4.0/library/seme_email/">Seme Email - Email Sender</DocLink></li>
              <li><DocLink to="/4.0/library/wideimage/">WideImage - Manipulasi File Image</DocLink></li>
            </ul>

  <div class="nav-bottom">
        <div class="nav-bottom-left">
          <DocLink to="/4.0/controller/" class="btn">
          <i class="fa fa-chevron-left"></i>
            Controller
          </DocLink>
        </div>
        <div class="nav-bottom-right">
          <DocLink to="/4.0/cli/" class="btn">
            CLI
            <i class="fa fa-chevron-right"></i>
          </DocLink>
        </div>
      </div>
</template>

<script>
export const meta = {
  title: 'Perpustakaan',
  description: 'Pelajari selengkapnya tentang Perpustakaan (library) di Seme Framework versi 4.0.0'
}
</script>
