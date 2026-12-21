<template>
              <h1 class="">Metode Get First</h1>
              <p>
                Metode <code>get_first</code> merupakan salah satu bagian dari <code>query builder</code> yang berguna untuk menarik hasil <u>tunggal</u> dari query builder yang telah disusun.
                Metode ini hanya akan mengembalikan nilai hasil tarikan <b>maksimal 1 baris data per query</b>.
              </p>

              <h2>Bentuk Umum</h2>
              <p>
                Metode <code>get_first</code> merupakan bagian dari properti <code>$db</code> dari kelas <code>SENE_Model</code>.
              </p>

              <CodeSnippet src="4.0/model/get_first/1" />
              <h3>Parameter</h3>
              <p>
                Metode ini terdiri dari 2 parameter opsional.
              </p>
              <h4>$result_type</h4>
              <p>
                Nilai dari parameter <code>$result_type</code> untuk menentukan hasil keluaran dari metode get.
                Isi dengan <code>string &#x22;array&#x22;</code> untuk mengembalikan nilai hasil dengan tipe data <i>array</i>.
                Sementara isi nilai lainnya untuk mengembalikan nilai dengan tipe data <i>object</i>.
              </p>
              <h4>$is_debug</h4>
              <p>
                Parameter <code>$is_debug</code> merupakan sebuah penanda (<em>flag</em>) untuk mengaktifkan mode <i>debug</i>.
                Nilai dari parameter ini bisa diis dengan <code>int 1</code> untuk mengaktifkan mode debug dan menampilkan query yang akan diproses.
                Isi dengan nilai lainnya untuk tidak mengaktifkan mode debug.
                Pada mode debug, tidak akan ada proses eksekusi query ke sistem database.
              </p>

              <h2>Contoh Penggunaan</h2>
              <p>
                Berikut ini adalah contoh penggunaan pada file <code>blog_model.php</code>.
              </p>
              <CodeSnippet src="4.0/model/get_first/2" />

              <h3>Hasil Perintah SQL</h3>
              <p>
                Berikut ini adalah perintah SQL yang dihasilkan oleh metode yang ada pada contoh kelas <code>D_Blog_Model</code>.
              </p>
              <CodeSnippet src="4.0/model/get_first/3" />

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/model/from/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Metode from
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/model/get/" class="btn">
              Metode get
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Metode Get First',
  description: 'Pelajari selengkapnya tentang Metode get_first dari SENE_Model di Seme Framework 4.0.0'
}
</script>
