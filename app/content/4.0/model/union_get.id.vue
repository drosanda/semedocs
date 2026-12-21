<template>
              <h1 class="">Metode Union Get</h1>
              <p>
                Metode <code>union_get</code> berguna untuk mengeksekusi query dari <b>Union Query Buffer</b> dan mengembalikan data dari hasil query tersebut.
              </p>

              <h2>Bentuk Umum</h2>
              <p>
                Berikut ini adalah bentuk umum metode <code>union_get</code> dari properti <code>$db</code> yang ada di kelas <code>SENE_Model</code>.
              </p>
              <CodeSnippet src="4.0/model/union_get/1" />

              <h3>Parameter</h3>
              <p>
                Metode ini tediri dari 1 parameter opsional.
              </p>

              <h4>$is_debug</h4>
              <p>
                Parameter <code>$is_debug</code> merupakan sebuah penanda (<em>flag</em>) untuk mengaktifkan mode <i>debug</i>.
                Nilai dari parameter ini bisa diis dengan <code>int 1</code> untuk mengaktifkan mode debug dan menampilkan query yang akan diproses.
                Isi dengan nilai lainnya untuk tidak mengaktifkan mode debug.
                Pada mode debug, tidak akan ada proses eksekusi query ke sistem database.
              </p>

              <h2>Contoh</h2>
              <p>
                Pada contoh ini akan ditampilkan implementasi metode <code>union_get</code>.
              </p>
              <CodeSnippet src="4.0/model/union_get/2" />

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/model/union_flush/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Union Flush Method
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/model/union_group_by/" class="btn">
              Union Group By Method
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Metode Union Get',
  description: 'Pelajari metode union_get dari properti $db pada kelas SENE_Model di Seme Framework 4.'
}
</script>
