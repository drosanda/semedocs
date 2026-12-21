<template>
  <h1 class="">Properti Config</h1>
  <p>
    Properti <code>$config</code> merupakan sebuah properti yang berisi nilai-nilai dari file pengaturan yang dipakai.
    Setiap <em>variable</em> yang ada didalam file konfigurasi akan diubah menjadi object ketika dipanggil oleh properti ini.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum properti <code>$config</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/config/1" />

  <h4>$object_config_name</h4>
  <p>
    Nilai dari <code>$object_config_name</code> dapat berupa string, object, atau array tergantung ada apa saja didalam file konfigurasi.
  </p>

  <h2>Contoh</h2>
  <p>Berikut ini adalah cara untuk memanggil pengaturan <em>host</em> database.</p>

  <CodeSnippet src="4.0/controller/config/2" />

  <h3>Nilai Pengaturan yang Digunakan</h3>
  <p>
    Seme Framework mengizinkan 3 pengaturan yang berbeda yaitu development.php, staging.php, dan production.php.
    Apabila kita ingin mengetahui pengaturan mana yang sedang digunakan, dapat dilakukan dengan cara memanggil properti <code>$config</code> ini.
    Mari kita lihat contoh potongan kode dibawah ini, yang ada didalam sebuah kelas controller.
  </p>

  <CodeSnippet src="4.0/controller/config/3" />

  <h3>Properti Semevar</h3>
  <p>
    Properti <code>$this-&#x3E;config-&#x3E;semevar</code> merupakan sebuah object dari variabel <code>$semevar</code> yang ada didalam file pengaturan Seme Framework.
    Properti ini digunakan untuk mengambil nilai-nilai <em>hardcode</em> untuk kebutuhan pembangunan aplikasi.
  </p>
  <p>
    Pada contoh kali ini, kita akan mengetahui cara mengambil nilai <code>$semevar</code> dari file pengaturan kedalam properti <code>$this-&#x3E;config</code> didalam sebuah file controller.
    Berikut ini adalah contoh isi array <code>$semevar</code> yang ada didalam file pengaturan Seme Framework.
  </p>

  <CodeSnippet src="4.0/controller/config/4" />
  <p>
    Berikut ini adalah cara pengambilannya didalam sebuah controller dengan menggunakan properti <code>$config</code> dan properti <code>$semevar</code>.
  </p>

  <CodeSnippet src="4.0/controller/config/5" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/cdn_url/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Metode cdn_url
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/constructor/" class="btn">
        Metode Constructor
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Properti Config',
  description: 'Pelajari tentang properti $config dari kelas SENE_Controller untuk Seme Framework 4'
}
</script>
