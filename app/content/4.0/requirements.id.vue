<template>
              <h1 class="">Persyaratan</h1>
              <p>Seme Framework mendukung PHP versi 8.3 sampai 8.5. Dukungan untuk PHP 7 dan yang lebih lama sudah dihentikan.</p>
              <p>Adapun extensi PHP yang dibutuhkan yaitu:</p>
              <ul>
                <li>MySQLi</li>
                <li>JSON</li>
                <li>Session</li>
              </ul>
              <h2>Dukungan Sistem Database</h2>
              <p>Database diperlukan untuk sebagian besar pemrograman aplikasi web. Database yang didukung saat ini adalah:</p>
              <ul>
                <li>MySQL 5.1+ melalui driver MySQLi</li>
                <li>MariaDB version 5.5.x melalui driver MySQLi</li>
                <li>MariaDB version 10.x.x melalui driver MySQLi</li>
              </ul>
              <p>Koneksi ke database tidak akan berjalan dengan lancar sebelum pengaturan database dilakukan dengan benar.</p>

              <h2>IDE atau Text Editor</h2>
              <p>IDE atau Editor Teks diperlukan untuk mengimplementasikan kode ke dalam Seme Framework. Anda dapat memilih IDE apa pun tetapi Seme Framework dibangun dengan menggunakan:</p>
              <ul>
                <li><a href="https://notepad-plus-plus.org/downloads/">Notepad++ <i class="fa fa-external-link"></i></a> Editor Teks Sederhana tetapi dengan fitur yang lebih baik</li>
                <li><a href="https://atom.io/">Atom <i class="fa fa-external-link"></i></a> Hackable Text editor</li>
                <li><a href="https://code.visualstudio.com/download">VSCode <i class="fa fa-external-link"></i></a> Lebih ringan dari pada atom</li>
              </ul>

              <h2>Lingkungan</h2>
              <p>Seme Framework berjalan dengan baik dengan menggunakan jenis lingkungan ini:</p>
              <ul>
                <li><a href="https://www.apachefriends.org/download">XAMPP <i class="fa fa-external-link"></i></a> untuk Mac, Linux, dan Windows</li>
                <li><a href="https://hub.docker.com/r/drosanda/seme_webstack">Seme WebStack Docker Container <i class="fa fa-external-link"></i></a></li>
                <li>Nginx dengan PHP-FPM 8.3 atau lebih baru berjalan di Ubuntu/Debian</li>
              </ul>

              <h2>Persyaratan tambahan</h2>
              <p>Seme Framework lebih kuat dan fleksibel apabila didukung dengan aplikasi ini:</p>
              <ul>
                <li><a href="https://git-scm.com/downloads">GIT <i class="fa fa-external-link"></i></a> untuk Mac, Linux, dan Windows</li>
                <li><a href="https://cmder.net/">CMDER <i class="fa fa-external-link"></i></a> Console / terminal emulator untuk Windows saja</li>
                <li><a href="https://ohmyz.sh/">Oh My ZSH <i class="fa fa-external-link"></i></a> Console / terminal for Mac dan Linux saja</li>
              </ul>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0" class="btn">
            <i class="fa fa-chevron-left"></i>
              Bahasa Indonesia
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/downloads" class="btn">
              Download &amp; Instal
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Persyaratan',
  description: 'Pelajari selengkapnya tentang Persyaratan penggunaan Seme Framework untuk versi 4.0.0'
}
</script>
