<template>
              <h1 class="">Constructor Kelas Controller</h1>
              <p>
                Metode Constructor dibutuhkan oleh kelas SENE_Controller maupun turunannya, yang digunakan untuk memanggil kelas <i>parent</i>-nya.
              </p>
              <p>
                Metode ini penting dan tidak untuk dilewatkan dalam penggunaan kelas Controller di Seme Framework.
                Biasanya metode ini ditempatkan setelah deklarasi properti, dan ada pada urutan pertama sebelum metode lainnya.
              </p>

              <div class="message is-danger">
                <div class="message-body">
                  <p><b>Perhatian</b></p>
                  <p>Jika constructor kelas lupa digunakan atau tidak digunakan, mungkin akan menimbulkan hasil yang tidak diharapkan.</p>
                </div>
              </div>

              <h2>Penggunaan Dasar</h2>
              <p>Berikut ini adalah contoh penggunaan dasar metode Constructor dalam bentuk kode</p>

              <CodeSnippet src="4.0/controller/constructor/1" />

              <p>Kemudian, ini adalah contoh utuhnya:</p>
              <CodeSnippet src="4.0/controller/constructor/2" />

              <div class="message is-info">
                <div class="message-body">
                  <p><b>Tips</b></p>
                  <p>Apabila menurunkan kelas untuk <DocLink to="/4.0/core/controller/">Core Controller</DocLink>, pastikan juga untuk mendeklarasikan metode Constructor.</p>
                </div>
              </div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/controller/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Kelas Controller
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/controller/getkey/" class="btn">
              Metode getKey
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Constructor Kelas Controller',
  description: 'Pelajari selengkapnya tentang __construct Method dari SENE_Controller di Seme Framework versi 4.0.0'
}
</script>
