<template>
              <h1 class="">Halaman Notfound</h1>
              <p>
                Halaman not found merupakan halaman yang di desain untuk menangani <code>fallback</code> ketika URL yang diminta tidak ada atau tidak ditemukan dalam <code>app/controller</code>.
                Pada tutorial kali ini kita akan membuat Halaman notfound dengan menggunakan tampilan materializeCSS.
                Jadi, pastikan untuk menyelesaikan tutorial <DocLink to="/4.0/tutorial/introduction/#part2">Pengenalan bagian 2</DocLink> sebelum melanjutkan tutorial ini.
                Sehingga pengaturan view, view component, beserta temanya sudah disetel dan berjalan dengan baik.
              </p>

              <img width="1656" height="594" src="/img/tutorial/notfound/notfound-page-example.png" alt="Notfound page example" />

              <h2>Membuat layout</h2>
              <p>
                Pertama-tama kita akan membuat layout khusus untuk <code>notfound</code>.
                Biasanya, halaman notfound ini memiliki struktur HTML yang berbeda dengan halaman lainnya, sehingga harus memiliki layout khusus.
                Buat file baru di <code>app/view/front/layout/error_404.php</code> untuk layout notfound.
              </p>
              <CodeSnippet src="4.0/tutorial/notfound-page/1" />

              <h2>Menyesuaikan Controller Notfound</h2>
              <p>
                Setelah layoutnya selesai, tinggal penyesuaian di <code>app/controller/notfound.php</code>.
              </p>
              <CodeSnippet src="4.0/tutorial/notfound-page/2" />


              <h2>Mencoba halaman notfound</h2>
              <p>
                Untuk mencoba halaman notfound, cukup ketikan sembarang URL setelah base_url-nya. Lihat contoh dibawah ini:
              </p>
              <CodeSnippet src="4.0/tutorial/notfound-page/3" />

              <hr>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/introduction/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Tutorial: Introduction
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/navigation/" class="btn">
              Tutorial: Navigation
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Halaman Notfound',
  description: 'Pelajari tutorial pembuatan halaman 404 notfound untuk Seme Framework 4',
  name: 'Seme Framework 4 Tutorial'
}
</script>
