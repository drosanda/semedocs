<template>
              <h1 class="">Fase Production</h1>
              <p>Fase production adalah tahapan dimana aplikasi dipakai secara nyata, tidak untuk diubah-ubah lagi atau dicoba-coba lagi. Ketika terjadi error atau bug di tahap production sudah menjadi kesalahan yang fatal.</p>
              <p>
                Dengan menggunakan Seme Framework memungkinkan untuk fase production ini memiliki pengaturannya tersendiri dan mungkin saja berbeda dengan pengaturan untuk yaitu fase <i>development</i> dan fase <i>staging</i>.
              </p>
              <p>
                Pengaturan khusus untuk fase <i>production</i> ini ada di <code>app/config/production.php</code>.
              </p>
              <div class="message is-success">
    <div class="message-body">
                <p><b>Tips</b></p>
                <p>Jika ingin melakukan auto deploy dengan git, pastikan <code>app/config/staging.php</code> dan <code>app/config/production.php</code> sudah dikecualikan di dalam file <code>.gitignore</code>.</p>
              </div></div>
              <div class="message is-warning">
    <div class="message-body">
                <p><b>Perhatian</b></p>
                <p>Hati-hati dalam penggunaan <code>.gitignore</code> karena dapat menyebabkan file tidak terindeks ke dalam repositori.</p>
                <p>Pastikan untuk selalu melakukan pengecekan ganda untuk penggunaan .gitignore di dalam repositori.</p>
              </div></div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/configuration/staging/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Fase Staging
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/" class="btn">
              Tutorial
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Pengaturan untuk Fase Production',
  description: 'Pelajari selengkapnya tentang Pengaturan Seme Framework untuk Fase Production'
}
</script>
