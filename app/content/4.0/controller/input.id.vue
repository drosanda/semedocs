<template>
              <h1 class="">Properti Input</h1>
              <p>
                Seme Framework memiliki properti untuk menerima atau memproses hasil pengiriman nilai melalui <code>$_POST</code>, <code>$_GET</code>, dan <code>$_REQUEST</code>.
                Properti ini berisikan object dari kelas <code>SENE_Input</code>.
              </p>

              <h2>Metode <code>SENE_Input::post()</code></h2>
              <p>
                Metode <code>SENE_Input::post()</code> akan menerima isi nilai dari tag <code>form</code> HTML dengan atribut <code>method</code> berisikan <code>post</code> dan atribut <code>enctype</code> berisikan <code>multipart/form-data</code>.
              </p>

              <p>
                Berikut ini adalah bentuk umum dari metode <code>SENE_Input::post()</code>.
              </p>
              <CodeSnippet src="4.0/controller/input/12" />

              <h3>Parameter</h3>
              <p>
                Metode <code>SENE_Input::post</code> terdiri atas 2 parameter yaitu <code>$keyname</code> dan <code>$default_value</code>.
              </p>
              <p>
                Parameter <code>$keyname</code> wajib diisi dan harus sesuai dengan isi dari atribut <code>name</code> yang ada dalam tag <code>input</code>, <code>select</code>, dan komponen form html lainnya.
              </p>
              <p>
                Sementara parameter <code>$default_value</code> tidak wajib diisi.
              </p>

              <h3>Contoh Kode</h3>
              <p>
                Berikut ini adalah contoh potongan kode HTML form.
              </p>
              <CodeSnippet src="4.0/controller/input/13" />

              <p>
                Berikut ini adalah contoh kode di Controller Seme Framework.
              </p>
              <CodeSnippet src="4.0/controller/input/14" />

              <h2>Metode <code>SENE_Input::get()</code></h2>
              <p>
                Metode <code>SENE_Input::get()</code> akan menerima isi nilai dari tag <code>form</code> HTML dengan atribut <code>method</code> berisikan <code>get</code>.
                Metode ini juga akan menerima input <code>GET</code>, yang dilewatkan melalui <code>alamat URL</code>.
              </p>

              <p>
                Berikut ini adalah bentuk umum dari metode <code>SENE_Input::get()</code>.
              </p>
              <CodeSnippet src="4.0/controller/input/15" />

              <h3>Parameter</h3>
              <p>
                Metode <code>SENE_Input::get</code> terdiri atas 2 parameter yaitu <code>$keyname</code> dan <code>$default_value</code>.
              </p>
              <p>
                Parameter <code>$keyname</code> wajib diisi dan harus sesuai dengan isi dari atribut <code>name</code> yang ada dalam tag <code>input</code>, <code>select</code>, dan komponen form html lainnya.
              </p>
              <p>
                Sementara parameter <code>$default_value</code> tidak wajib diisi.
              </p>

              <h3>Contoh Kode melalui FORM</h3>
              <p>
                Berikut ini adalah contoh potongan kode HTML form.
              </p>
              <CodeSnippet src="4.0/controller/input/16" />

              <p>
                Berikut ini adalah contoh kode di Controller Seme Framework.
              </p>
              <CodeSnippet src="4.0/controller/input/17" />

              <h3>Contoh Kode melalui URL</h3>
              <p>
                Berikut ini adalah alamat URL, dengan <code>https://example.com/</code> sebagai <code>BASE_URL</code>.
              </p>
              <CodeSnippet src="4.0/controller/input/18" />

              <p>
                Berikut ini adalah contoh kode di Controller Seme Framework.
              </p>
              <CodeSnippet src="4.0/controller/input/19" />

              <h2>Metode <code>SENE_Input::request()</code></h2>
              <p>
                Metode <code>SENE_Input::request()</code> akan menerima isi nilai baik dari metode <code>GET</code> maupun <code>POST</code>.
                Jadi, metode ini mengizinkan untuk memproses input baik dari proses pengiriman FORM maupun URL.
              </p>

              <p>
                Berikut ini adalah bentuk umum dari metode <code>SENE_Input::request()</code>.
              </p>
              <CodeSnippet src="4.0/controller/input/20" />

              <h3>Parameter</h3>
              <p>
                Metode <code>SENE_Input::request</code> terdiri atas 2 parameter yaitu <code>$keyname</code> dan <code>$default_value</code>.
              </p>
              <p>
                Parameter <code>$keyname</code> wajib diisi dan harus sesuai dengan isi dari atribut <code>name</code> yang ada dalam tag <code>input</code>, <code>select</code>, dan komponen form html lainnya.
              </p>
              <p>
                Sementara parameter <code>$default_value</code> tidak wajib diisi.
              </p>

              <h3>Contoh Kode</h3>
              <p>
                Berikut ini adalah contoh potongan kode HTML form.
              </p>
              <CodeSnippet src="4.0/controller/input/21" />

              <p>
                Berikut ini adalah contoh kode di Controller Seme Framework.
              </p>
              <CodeSnippet src="4.0/controller/input/22" />

              <h2>Menangani Upload File (<code>$_FILES</code>)</h2>
              <p>Untuk menangani <code>$_FILES</code> Anda harus membuatnya <b>secara manual</b> sesuai dengan kebutuhan aplikasi Anda.</p>
              <h3>Ngoding untuk penanganan upload FILE</h3>
              <p>
                Pertama-tama kita harus membuat metode <code>__uploadImage()</code> secara <code>private</code>, supaya tidak bisa diakses langsung melalui rute default Seme Framework.
                Berikut ini adalah contoh potongan kode untuk pembuatan metode <code>__uploadImage()</code> di Controller.
              </p>
              <CodeSnippet src="4.0/controller/input/23" />

              <h3>Penggunaan Kode Pustaka (<em>Library</em>)</h3>
              <p>Berikut ini adalah daftar pustaka yang digunakan oleh potongan kode diatas:</p>
              <ul>
                <li><DocLink to="/4.0/library/seme_log/">Library/Seme_Log</DocLink></li>
                <li><DocLink to="/4.0/library/wideimage/">Library/WideImage</DocLink></li>
                <li>Direktori <code>media/upload/</code> dengan hak akses <code>write</code> sehingga web server dapat memindahkan file yang diupload kedalam susunan direktori Seme Framework.</li>
              </ul>

              <CodeSnippet src="4.0/controller/input/24" />

              <h3>Cara Penggunaan Kode Penanganan Upload File</h3>
              <p>Berikut ini adalah contoh penggunaan kode didalam sebuah metode yang ada di kelas Controller.</p>

              <CodeSnippet src="4.0/controller/input/25" />

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/controller/getkey/" class="btn">
              <i class="fa fa-chevron-left"></i>
              metode Get Title
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/controller/lib/" class="btn">
              Metode Lib
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Properti Input',
  description: 'Pelajari selengkapnya tentang properti Input dari kelas SENE_Controller dalam SEME Framework versi 4.0.0 digunakan untuk memanggil variabel yang tersimpan didalam $_SESSION.'
}
</script>
