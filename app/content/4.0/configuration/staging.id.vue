<template>
              <h1 class="">Fase Staging</h1>
              <p>Fase staging adalah tahapan dimana aplikasi belum naik ke tahap production, tapi sudah di <i>upload</i> dengan lingkungan yang sama dengan lingkungan production.</p>
              <p>
                Dengan menggunakan Seme Framework memungkinkan untuk memiliki 3 jenis lingkungan pengembangan, yaitu fase <i>development</i>, fase <i>staging</i>, dan fase <i>production</i>. Pada fase staging pengaturan disimpan di <code>app/config/staging.php</code>.
              </p>
              <p>
                Pengaturan lingkungan yang terpisah untuk fase staging memungkinkan untuk memiliki pengaturan yang berbeda dari fase development seperti koneksi database, base url, dan pengaturan tambahan lainnya.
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
                </div>
              </div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/configuration/development/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Fase Development
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/configuration/production/" class="btn">
              Fase Production
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Pengaturan Fase Staging',
  description: 'Pelajari selengkapnya tentang Pengaturan Seme Framework untuk Fase Staging'
}
</script>
