<template>
              <h1 class="">Fase Development</h1>
              <p>Fase development adalah tahapan dimana aplikasi dibangun di komputer masing-masing. Biasanya pengaturan fase development ini sangat bervariasi. Ada yang standar ada juga yang sudah tidak standar, tergantung dari pembangunan aplikasi.</p>
              <p>
                Dengan menggunakan Seme Framework memungkinkan untuk memiliki 3 jenis lingkungan pengembangan, yaitu fase <i>development</i>, fase <i>staging</i>, dan fase <i>production</i>. Pada fase development pengaturan disimpan di <code>app/config/development.php</code>.
              </p>
              <p>
                Pengaturan lingkungan yang terpisah untuk fase development memungkinkan  seperti koneksi database, base url, dan pengaturan tambahan lainnya bisa berbeda dari lingkungan <i>staging</i> maupun <i>production</i>.
              </p>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/configuration/environment/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Pengaturan Environment
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/configuration/staging/" class="btn">
              Fase Staging
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Pengaturan untuk Fase Development',
  description: 'Pelajari selengkapnya tentang Pengaturan Seme Framework untuk Fase Development'
}
</script>
