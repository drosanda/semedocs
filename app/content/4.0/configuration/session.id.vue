<template>
              <h1 class="">Pengaturan Session</h1>
              <p>
                Konfigurasi kunci sesi memerlukan untuk mengisolasi sesi yang digunakan oleh aplikasi lain.
                Nilai ini bersifat wajib, nilai pengisiannya bisa acak atau nilai yang diinginkan asalkan memiliki nilai unik.
                Kunci sesi ini akan di tambahkan sebagai array index pada <code>$_SESSION</code> secara otomatis.
              </p>
              <p>
                Contoh <code>$saltkey = &#x27;s3mEFr4&#x27;;</code>.
              </p>
              <p>
                Pengaturan nilai <code>$saltkey</code> ini ada didalam setiap file pengaturan. Lihat potongan contoh kode pengaturan dibawah ini
              </p>
              <CodeSnippet src="4.0/configuration/session/1" />
              <p>Kunci sesi ini akan ditambahkan ke <code>$_SESSION</code> secara otomatis. Pelajari tentang <code>$_SESSION</code> di <a href="https://www.php.net/manual/en/reserved.variables.session" target="_blank">situs PHP dalam bahasa inggris <i class="fa fa-external-link"></i></a>.</p>
              <p>Untuk informasi lebih lanjut bagaimana menggunakan sesi menggunakan Seme Framework, silakan baca <DocLink to="/4.0/controller/session/">cara menggunakan Session di Controller</DocLink>.</p>

              <div class="message is-info">
                <div class="message-body">
                  <p><b>Perhatian</b></p>
                  <p>Pastikan pengaturan <code>$saltkey</code> telah diubah dan bersifat unik antara 1 projek dengan projek lainnya.</p>
                </div>
              </div>

              <div class="message is-success">
                <div class="message-body">
                  <p><b>Tips</b></p>
                  <p>Jika bingung menentukan <code>$saltkey</code>, gunakan nama singkat proyek dan akhiri dengan tahun.</p>
                </div>
              </div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/configuration/url/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Pengaturan URL
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/configuration/routes/" class="btn">
              Pengaturan Rute
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Pengaturan Sesi',
  description: 'Pelajari selengkapnya tentang Pengaturan Sesi (Session Configuration) di Seme Framework versi 4.0.0.'
}
</script>
