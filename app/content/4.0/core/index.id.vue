<template>
              <h1 class="">Kelas Core</h1>
              <p>
                Seme Framework memiliki kemampuan untuk memperluas model atau kelas controller dari pada kelas bawaan dengan konsep pengembangan kelas core ini.
                Arti dari <code>core</code> disini bukan inti kode Seme Framework, melainkan merujuk pada konsep pengembangan kelas dari inti kelas Seme Framework.
              </p>

              <h2>Kapan saya harus menggunakan kelas Core?</h2>
              <p>
                Gunakan fitur ini hanya ketika anda membutuhkan metode atau properti yang diperluas dan digunakan secara menyeluruh.
              </p>

              <h2>Mengaktifkan Kelas Core</h2>
              <p>
                Kelas core pada bawaan framework dalam kondisi tidak aktif.
                Sekarang kita akan mempelajari cara mengaktfikannya.
              </p>

              <h3>Merubah Pengaturan</h3>
              <p>
                Asumsikan, nilai dari prefix kelas core adalah <code>ji_</code> dan nama kelas core untuk controllernya adalah <code>controller</code> serta nama kelas core modelnya adalah <code>model</code>.
                Maka, pada pengaturan corenya cukup diisi sesuai dengan nama filenya, tanpa akhiran <code>.php</code>.
                Untuk lebih jelasnya, lihat contoh kode pengaturan dibawah ini.
              </p>
              <CodeSnippet src="4.0/core/index/1" />

              <h3>Struktur file dan direktori</h3>
              <p>
                Setelah pengaturannya dibuat, kita akan membuat file core berdasarkan struktur file dan direktori seperti ini.
              </p>
              <CodeSnippet src="4.0/core/index/4" />

              <h3>File <code>JI_Controller.php</code></h3>
              <p>
                Pada contoh ini, kita akan menambahkan metode baru buatan sendiri yaitu metode <code>__json_out</code> kedalam kelas <code>JI_Controller</code>.
                Kemudian, jangan lupa juga untuk menambahkan metode <code>__construct</code> dan method <code>index</code>, karena diperlukan dari abstract class <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
              </p>
              <CodeSnippet src="4.0/core/index/2" />

              <h3>File <code>JI_Model.php</code></h3>
              <p>
                Sementara, contoh kode sumber untuk file <code>JI_Model.php</code> kita akan mencoba menambahkan 2 metode baru kedalam kelas <code>JI_Model</code> yaitu <code>__encrypt</code> dan <code>__decrypt</code>.
                Metode <code>__encrypt</code> digunakan untuk mengenkripsi data dengan AES_ENCRYPT.
                Sementara, metode <code>__decrypt</code> digunakan untuk mengenkripsi data dengan AES_DECRYPT.
              </p>
              <CodeSnippet src="4.0/core/index/3" />

              <h2>Referensi Luar</h2>
              <p>Berikut ini adalah referensi luar yang digunakan dalam dokumen ini:</p>
                <ul>
                  <li>
                    <DocLink to="/4.0/library/sene_json_engine/" target="_blank">SENE_JSON_Engine <i class="fa fa-window-restore"></i></DocLink>
                  </li>
                  <li>
                    <a href="https://www.w3schools.com/js/js_json_intro.asp" target="_blank">JSON <i class="fa fa-external-link"></i></a>
                  </li>
                  <li>
                    <a href="https://www.geeksforgeeks.org/mysql-aes_encrypt-function/" target="_blank">MySQL AES_ENCRYPT <i class="fa fa-external-link"></i></a>
                  </li>
                  <li>
                    <a href="https://www.geeksforgeeks.org/mysql-aes_decrypt-function/" target="_blank">MySQL AES_DECRYPT <i class="fa fa-external-link"></i></a>
                  </li>
                </ul>

  <div class="nav-bottom">
            <div class="nav-bottom-left">
              <DocLink to="/4.0/cli/" class="btn">
              <i class="fa fa-chevron-left"></i>
                CLI
              </DocLink>
            </div>
            <div class="nav-bottom-right">
              <DocLink to="/4.0/core/controller/" class="btn">
                Core: Controller
                <i class="fa fa-chevron-right"></i>
              </DocLink>
            </div>
          </div>
</template>

<script>
export const meta = {
  title: 'Kelas Core',
  description: 'Pelajari tentang konsep dan cara mengaktifkan kelas core untuk Seme Framework 4.'
}
</script>
