<template>
  <h1 class="">Fungsi Global</h1>
  <p>
    Ada beberapa fungsi yang ada sudah tersedia secara global pada Seme Framework.
    Fungsi ini akan mempermudah pada saat pengkodean aplikasi.
  </p>
  <h2>Fungsi Base URL</h2>
  <p>
    Fungsi global <code>base_url()</code> digunakan untuk mengeluarkan nilai URL dasar yang telah di setel pada <DocLink to="/4.0/configuration/url">pengaturan URL Seme Framework <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/globals/functions/1" />

  <h2>Fungsi Base URL Admin</h2>
  <p>
    Fungsi global <code>base_url_admin()</code> digunakan untuk mengeluarkan nilai URL dasar yang telah di setel pada <DocLink to="/4.0/configuration/url">pengaturan URL Seme Framework <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/globals/functions/2" />


  <h2 id="fungsi_dd">Fungsi dd(mixed $data)</h2>
  <p>
    Fungsi global sama seperti <code>debug()</code> yang akan meng-<code>echo</code>-kan nilai dari suatu variabel yang dilewatkan kedalam fungsi ini sehingga mudah dibaca oleh developer.
    Fungsi global ini hanya tersedia untuk Seme Framework versi 4.x.
  </p>
  <CodeSnippet src="4.0/globals/functions/3" />

  <h2 id="fungsi_redir" class="">Metode <code>redir</code> (Redirect)</h2>
    <p>Metode <code>redir</code> digunakan untuk mengalihkan halaman web pada suatu halaman yang sama atau halaman lain.
      Pada metode ini terdiri dari 3 parameter yaitu:</p>
      <ul>
          <li><code>target_url</code> *wajib diisi, dimana berisi alamat url lengkap.</li>
          <li><code>waiting_time</code> default: 0, berisi waktu tunggu dalam satuan detik.</li>
          <li><code>redirect_method</code> default: 0, jenis atau metode untuk melakukan proses redirect. Jika nilainya 0 maka akan menggunakan redirect header PHP selain itu akan menggunakan redirect meta http.</li>
      </ul>

    <h3 class="">Contoh Penggunaan metode <code>redir</code></h3>
    <p>
      Berikut ini adalah contoh penggunaan dari metode <code>redir</code>:
    </p>
    <CodeSnippet src="4.0/globals/functions/4" />
</template>

<script>
export const meta = {
  title: 'Fungsi Global',
  description: 'Pelajari selengkapnya tentang Fungsi Global Seme Framework versi 4.x'
}
</script>
