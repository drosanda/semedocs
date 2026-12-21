<template>
  <h1 class="">Attribute Based Access Control (ABAC)</h1>
  <p>
      ABAC atau <i>Attribute Based Access Control</i> merupakan model kontrol akses yang menentukan izin berdasarkan atribut yang terkait dengan pengguna, sumber daya, dan lingkungan.
      Atribut - atribut ini digunakan untuk membuat aturan yang menentukan apakah pengguna akan diberikan atau ditolak hak aksesnya ke sumber daya tertentu. 
      Sebagai contoh, seorang pengguna dapat diberikan hak akses ke suatu data, apabila mereka adalah bagian dari departemen X.
  </p>
  <img width="874" height="804" src="/abac.png" alt="abac" />

  <h2>Komponen ABAC</h2>
  <p>
    ABAC dilengkapi dengan berbagai komponen yang diantaranya sebagai berikut :
  </p>
  <p>
    Pengaturan base URL ini ada di <code>app/config/development.php</code> dibagian variabel <code>$site</code>.
  </p>
  <hr>
</template>

<script>
export const meta = {
  title: 'URL',
  description: 'Pelajari selengkapnya tentang Pengaturan Rute URL dalam dokumentasi Seme Framework versi 4.0.0.'
}
</script>
