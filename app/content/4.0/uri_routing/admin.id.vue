<template>
              <h1 class="">Perutean URI (<em>URI Routing</em>) untuk admin</h1>
              <p>Seme Framework memiliki fitur default untuk mengganti semua rute di bawah <b>app/controller/admin</b>. Fitur ini hadir ketika pengguna membutuhkan keamanan ekstra untuk mengamankan halaman admin. Tidak hanya re-route, Seme Framework memiliki fungsi base_url lain untuk kompabilitas routing antar halaman admin. Fungsinya adalah <b>base_url_admin()</b>.</p>
              <h2>Kondisi</h2>
              <p>Untuk menggunakan fitur ini, Seme Framework memiliki beberapa syarat yang harus dipenuhi seperti:</p>
              <ol>
                <li><code>$site_url</code> harus diisi dengan benar pada setiap konfigurasi file, mis. <code>app/config/development.php</code>.</li>
                <li><code>$admin_secret_url</code> pada bagian perutean admin di setiap konfigurasi file disetel. Nilai default <b>admin</b>.</li>
                <li>Hanya bekerja pada pengontrol di bawah folder <code>app/controller/admin</code>.</li>
                <li>Jika ada folder pengontrol yang cocok dengan nilai <code>$admin_secret_url</code>, pengontrol di bawah yang cocok akan diabaikan.</li>
                <li>Gunakan <code>base_url_admin</code> masing-masing sebagai ganti <code>base_url()</code>.</li>
              </ol>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/uri_routing/" class="btn">
            <i class="fa fa-chevron-left"></i>
              Uri Routing
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/constants/" class="btn">
              Konstanta
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Perutean URI untuk Admin',
  description: 'Pelajari selengkapnya tentang the URI Routing of melalui dokumentasi Seme Framework versi 4.0.0.'
}
</script>
