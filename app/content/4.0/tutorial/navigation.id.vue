<template>
              <h1 class="">Membuat Navigation</h1>
              <p>
                Navigation digunakan dalam situs web untuk berpindah dari satu halaman ke halaman lainnya.
                Navigation ini biasanya terletak bagian atas halaman web.
                Pada tutorial kali ini kita akan membuat <code>view component</code> navigation bar dengan menggunakan tampilan materializeCSS.
                Jadi, pastikan untuk menyelesaikan tutorial <DocLink to="/4.0/tutorial/introduction/#part2">Pengenalan bagian 2</DocLink> sebelum melanjutkan tutorial ini.
                Sehingga pengaturan view, view component, beserta temanya sudah disetel dan berjalan dengan baik.
              </p>

              <img width="2356" height="624" src="/img/tutorial/navigation/navigation-bar.png" alt="Navigation bar example" />

              <h2>Membuat View Component</h2>
              <p>
                Pertama-tama kita akan membuat view component khusus untuk <code>navigation bar</code> di <code>app/view/layout/partials/navbar.php</code>.
                Berikut ini adalah kode sumbernya.
              </p>
              <CodeSnippet src="4.0/tutorial/navigation/1" />

              <h2>Panggil elemen navbar di layout <code>one_column</code></h2>
              <p>
                Setelah view component-nya selesai, sekarang panggil view component tersebut melaui layout <code>one_column.php</code>.
                Berikut ini adalah kode sumbernya
              </p>
              <CodeSnippet src="4.0/tutorial/navigation/2" />

              <h2>Mencoba tampilan navbar</h2>
              <p>
                Untuk mencoba halaman dengan view component navbar, cukup ketikan buka url seperti dibawah ini.
              </p>
              <CodeSnippet src="4.0/tutorial/navigation/3" />


              <h2>Referensi</h2>
              <p>
                Berikut ini adalah referensi fungsi yang digunakan dalam tutorial ini.
              </p>
              <ol>
                <li>
                  <a href="https://www.w3schools.com/bootstrap/bootstrap_navbar.asp" target="_blank">Navbar Bootstrap 3 <i class="fa fa-external-link"></i></a>
                </li>
                <li>
                  <DocLink to="/4.0/controller/getthemeelement/" target="_blank">getThemeElement <i class="fa fa-window-restore"></i></DocLink>
                </li>
                <li>
                  <DocLink to="/4.0/controller/loadlayout/" target="_blank">loadLayout <i class="fa fa-window-restore"></i></DocLink>
                </li>
                <li>
                  <DocLink to="/4.0/view/theme/" target="_blank">View Theme <i class="fa fa-window-restore"></i></DocLink>
                </li>
              </ol>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial" class="btn">
              <i class="fa fa-chevron-left"></i>
              Tutorial: Notfound Page
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/login-register" class="btn">
              Tutorial: Login Register
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Membuat Navigation',
  description: 'Mari kita pelajari tutorial pembuatan navigation bar menggunakan Seme Framework 4',
  name: 'Seme Framework 4 Tutorial'
}
</script>
