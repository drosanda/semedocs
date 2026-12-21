<template>
                <h1 class="">Metode <code>redir</code> (Redirect)</h1>
                <p>Metode <code>redir</code> digunakan untuk mengalihkan halaman web pada suatu halaman yang sama atau halaman lain.
                  Pada metode ini terdiri dari 3 parameter yaitu:</p>
                  <ul>
                      <li><code>target_url</code> *wajib diisi, dimana berisi alamat url lengkap.</li>
                      <li><code>waiting_time</code> default: 0, berisi waktu tunggu dalam satuan detik.</li>
                      <li><code>redirect_method</code> default: 0, jenis atau metode untuk melakukan proses redirect. Jika nilainya 0 maka akan menggunakan redirect header PHP selain itu akan menggunakan redirect meta http.</li>
                  </ul>

                <h2 class="">Contoh</h2>
                <p>
                  Berikut ini adalah contoh penggunaan dari metode redir
                </p>
                <CodeSnippet src="4.0/view/redir_method/1" />

  <div class="nav-bottom">
            <div class="nav-bottom-left">
              <DocLink to="/4.0/view/cdn_url" class="btn">
                <i class="fa fa-chevron-left"></i>
                cdn_url
              </DocLink>
            </div>
            <div class="nav-bottom-right">
              <DocLink to="/4.0/view/" class="btn">
                View
                <i class="fa fa-chevron-right"></i>
              </DocLink>
            </div>
          </div>
</template>

<script>
export const meta = {
  title: 'Metode Redir',
  description: 'Pelajari selengkapnya tentang penggunaan kode Metode Redir pada Seme Framework 4.'
}
</script>
