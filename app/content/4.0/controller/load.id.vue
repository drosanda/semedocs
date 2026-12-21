<template>
              <h1 class="">Metode Load</h1>
              <p>
                Metode <code>load</code> digunakan untuk memanggil file model atau file library pada saat dalam konteks Controller.
                Di metode ini juga mengizinkan untuk menginstansiasi file yang dipanggil menjadi sebuah object.
                Secara default, nama dari object yang telah terinstansiasi akan sama dengan nama file dengan huruf kecil.
                Bisa juga diganti nama object dengan nama yang diinginkan atau diberikan alias.
              </p>

              <h2>Bentuk Umum</h2>
              <p>
                Berikut ini adalah bentuk umum metode <code>load</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
              </p>
              <CodeSnippet src="4.0/controller/load/1" />

              <h3>Parameter</h3>
              <p>
                Metode load terdiri dari 3 parameter yaitu <code>filename_location</code>, <code>$alias</code>, dan jenis pemanggilan <code>$load_type</code>.
              </p>

              <h4>$filename_location</h4>
              <p>
                Contains the name of the file to be called without the <code>.php</code> ending.
              </p>

              <h3>$alias</h3>
              <p>
                Nama alias dari object yang telah dipanggil kedalam controller.
                Jika diberi string kosong, maka akan menggunakan nama file tanpa akhiran <code>.php</code> sebagai nama object.
              </p>

              <h3>$load_type</h3>
              <p>
                Jenis pemanggilan dari file yang akan dipanggil yaitu "model", "lib" atau "". Jika string kosong, maka akan memanggil library tapi tanpa di instansiasi menjadi sebuah object.
              </p>

              <h2>Contoh Penggunaan</h2>
              <p>Berikut ini adalah contoh lengkap penggunaan metode <code>load</code> dalam sebuah kelas controller.</p>
              <CodeSnippet src="4.0/controller/load/5" />
              <div class="message is-info">
                <div class="message-body">
                  <p><b>Perhatian</b></p>
                  <p>Pastikan untuk selalu memakai alias yang unik untuk setiap pemanggilan model.</p>
                  <p>Apabila ada alias yang sama, maka bisa menyebabkan akan mendapatkan hasil yang tidak diinginkan.</p>
                </div>
              </div>

              <div class="message is-success">
                <div class="message-body">
                  <p><b>Tips</b></p>
                  <p>Jika bingung menentukan alias, gunakan alias dengan awalan nama kelasnya masing-masing.</p>
                  <p>Dan, apabila ada yang sama, berikan akhiran nomor pada akhir aliasnya.</p>
                  <p>Contoh, <code>app/model/api/hello_detail_model2.php</code> dan aliasnya akan lebih baik jika dinamakan <code>hdm2</code>.</p>
                </div>
              </div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/controller/lib" class="btn">
              <i class="fa fa-chevron-left"></i>
              Metode lib
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/controller/loadcss" class="btn">
              Metode loadCss
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Metode Load',
  description: 'Pelajari tentang metode load dari kelas SENE_Controller untuk Seme Framework 4'
}
</script>
