<template>
              <h1 class="">Kirim Email</h1>
              <p>
                Mengirim email merupakan salah satu langkah yang sudah umum ada pada aplikasi berbasis web digunakan untuk membuat fitur lupa password, verifikasi email, dan notifikasi.
                Di Seme Framework sudah ada library untuk mengirim email. Namun, pastikan juga aplikasi sudah terinstall <code>send_mail</code> pada server.
                Pada library Seme Email ini juga tidak ada dukungan untuk menggunakan SMTP custom maupun library lainnya.
                Jadi yang harus di setting itu nanti akan ada di aplikasi send_mailnya, bukan di level code.
              </p>

              <div class="message is-info">
                <div class="message-body">
                  <p>Aplikasi biasa diinstall aplikasi untuk mengirim email di server.</p>
                   <ul>

                   </ul>
                </div>
              </div>

              <img width="1656" height="594" src="/img/tutorial/notfound/notfound-page-example.png" alt="Notfound page example" />

              <h2>Membuat layout</h2>
              <p>
                Pertama-tama kita akan membuat layout khusus untuk <code>notfound</code>.
                Biasanya, halaman notfound ini memiliki struktur HTML yang berbeda dengan halaman lainnya, sehingga harus memiliki layout khusus.
                Buat file baru di <code>app/view/front/page/notfound.php</code> untuk layout notfound.
              </p>
              <CodeSnippet src="4.0/tutorial/send-email/1" />

              <h2>Menyesuaikan Controller Notfound</h2>
              <p>
                Setelah layoutnya selesai, tinggal penyesuaian di <code>app/controller/notfound.php</code>.
              </p>
              <CodeSnippet src="4.0/tutorial/send-email/2" />


              <h2>Mencoba halaman notfound</h2>
              <p>
                Untuk mencoba halaman notfound, cukup ketikan sembarang URL setelah base_url-nya. Lihat contoh dibawah ini
              </p>
              <CodeSnippet src="4.0/tutorial/send-email/3" />

              <hr>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/notfound-page/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Tutorial: Not Found
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/static-page/" class="btn">
              Tutorial: Halaman Statis
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Kirim Email',
  description: 'Pelajari tutorial pembuatan untuk kirim email di Seme Framework 4',
  name: 'Seme Framework 4 Tutorial'
}
</script>
