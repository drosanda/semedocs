<template>
  <h1 class="">Panduan Lengkap Cara Menampilkan QR Code</h1>
  <p>
    QR Code atau Quick Response Code adalah kode matriks 2D yang bisa menyimpan informasi dalam bentuk visual.
    QR Code sering digunakan untuk menyimpan berbagai informasi seperti informasi URL website, Wi-Fi, pembayaran digital, aplikasi, dan lainnya.
    Penggunaan QR Code sangatlah mudah, cukup dengan menggunakan kamera ponsel atau aplikasi pembaca QR Code untuk memindai, maka secara otomatis informasi
    yang ada di dalamnya akan ditampilkan. Di bawah ini merupakan panduan untuk menampilkan QR Code.
  </p>
  <h2>Membuat Controller</h2>
  <p>
    Kali ini Kita akan membuat qrcode untuk otorisasi perusahaan. Sebagai contoh, buat file baru di dalam folder
    <code>app/controller/admin/perusahaan/masterdata.php</code>. Kemudian, tuliskan kode ini didalam file <code>masterdata.php</code> dan simpan.
    Pastikan Anda menyimpan kode di dalam file yang sesuai dengan kebutuhan Anda, tidak perlu sama dengan contoh yang diberikan.
  </p>
  <CodeSnippet src="4.0/tutorial/qrcode/1" />

  <h2>Membuat Controller API</h2>
  <p>
    Kemudian, buat file di dalam API untuk menyimpan logic yang diperlukan. Buat file di dalam folder
    <code>app/controller/api_admin/perusahaan/masterdata.php</code>. Kemudian, tuliskan kode ini didalam file <code>masterdata.php</code> dan simpan.
    Pastikan Anda menyimpan kode di dalam file yang sesuai dengan kebutuhan Anda, tidak perlu sama dengan contoh yang diberikan.
  </p>
  <CodeSnippet src="4.0/tutorial/qrcode/2" />

  <h2>Menambahkan Kode pada JI_Controller</h2>
  <p>
    Karena pada file API function otorisasi memakai kode <code>json_out2</code>, yang berarti kode <code>json_out2</code> digunakan
    untuk mengirimkan data dalam format JSON sebagai respons dari API, maka Kita harus memasukkan kode tersebut ke dalam <code>ji_controller</code>. Simpan kode di bawah ini
    ke dalam <code>app/core/ji_controller.php</code>
  </p>
  <CodeSnippet src="4.0/tutorial/qrcode/3" />

  <p>
    Tambahkan kode ini juga dibawah kode <code>class JI_Controller extends \SENE_Controller</code>.
  </p>
  <CodeSnippet src="4.0/tutorial/qrcode/4" />

  <h2>Membuat Model</h2>
  <p>
    Sekarang Kita akan membuat model yang digunakan untuk menyimpan, mengambil, dan menampilkan data. Kita akan membuat dua model,
    satu untuk admin dan satu untuk API. Pertama, buat file di <code>app/model/admin/a_company_model.php</code>.
    Perlu diingat kembali, untuk penamaan file dan lokasi penyimpanan kode harus disesuaikan dengan kebutuhan sendiri.
  </p>
  <CodeSnippet src="4.0/tutorial/qrcode/5" />
  <p>
    Selanjutnya, buat file di dalam <code>app/model/api_admin/a_company_model.php</code>.
  </p>
  <CodeSnippet src="4.0/tutorial/qrcode/6" />

  <h2>Membuat View</h2>
  <p>
    Langkah selanjutnya adalah membuat view yang akan terbagi menjadi 3 bagian, yaitu file <code>home.php</code>, <code>home_modal.php</code>, 
    dan <code>home_bottom.php</code>. Pertama, buatlah file di dalam <code>app/view/admin/perusahaan/masterdata/home.php</code>. 
    Selalu pastikan Anda menyimpan kode di dalam file yang sesuai dengan kebutuhan Anda, tidak perlu sama dengan contoh yang diberikan.
  </p>
  <CodeSnippet src="4.0/tutorial/qrcode/7" />

  <p>
    Lalu yang kedua, buat file di dalam <code>app/view/admin/perusahaan/masterdata/home_modal.php</code>.
  </p>
  <CodeSnippet src="4.0/tutorial/qrcode/8" />

  <p>
    Ketiga, buat file di dalam <code>app/view/admin/perusahaan/masterdata/home_bottom.php</code>.
  </p>
  <CodeSnippet src="4.0/tutorial/qrcode/9" />

  <p>
    Terakhir, buatlah file di dalam folder <code>kero/lib/seme_qrcode.php</code> dan download composer untuk memasukkan serta
    menampilkan qrcode. Download bisa melalui link berikut <a href="https://getcomposer.org/download/">composer <i class="fa fa-external-link"></i></a>. Dan jangan lupa untuk membuat
    folder <code>media/company</code> seperti yang diarahkan pada kode <code>public $media = 'media/company/';</code> di bawah ini.
  </p>
  <CodeSnippet src="4.0/tutorial/qrcode/10" />

  <p> 
    Hasil dari langkah-langkah di atas akan ditampilkan seperti pada  <i>screenshot</i> di bawah ini.
  </p>
  <div class="" style="padding: 7%;">
    <img width="1024" height="675" src="/img/tutorial/qrcode-id.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
  </div>
</template>

<script>
export const meta = {
  title: 'Panduan Lengkap Cara Menampilkan QRCode',
  description: 'Tutorial belajar singkat cara menampilkan qrcode',
  name: 'Seme Framework 4 Tutorial'
}
</script>
