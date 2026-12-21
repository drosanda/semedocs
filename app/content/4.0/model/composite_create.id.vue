<template>
              <h1 class="">Metode Composite Create</h1>
              <p>
                Metode <b>composite_create</b> digunakan untuk menghasilkan <code>array compositeObjects</code> untuk nilai parameter <DocLink to="/4.0/model/join_composite/#compositeObject">compositeObject <i class="fa fa-window-restore"></i></DocLink> dalam metode <DocLink to="/4.0/model/join_composite/">join_composite <i class="fa fa-window-restore"></i></DocLink>.
                Metode dapat digunakan berulang kali sebanyak kunci yang digunakan.
              </p>

              <h2>Bentuk Umum</h2>
              <p>
                Berikut ini adalah bentuk umum metode <code>composite_create</code> dari properti <code>$db</code> di kelas <DocLink to="/4.0/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink>.
              </p>
              <CodeSnippet src="4.0/model/composite_create/1" />

              <h3>Parameter</h3>
              <p>Metode composite_create terdiri dari 3 parameter wajib dan akan mengembalikan objek saat ini (<code>$this->db</code>) yang membawa pasangan kunci untuk <code>join_composite</code>.</p>

              <h4>$table1_column</h4>
              <p>Nama kolom pada tabel pertama yang akan dibuat composite-nya.</p>

              <h4>$operator</h4>
              <p>Dapat berisi nilai operator relasional, seperti:</p>
                <ul>
                  <li><code>=</code></li>
                  <li><code>&#x3C;&#x3E;</code></li>
                </ul>

              <h4>$table2_column</h4>
              <p>Nama kolom untuk tabel kedua.</p>

              <h2>Contoh Penggunaan</h2>
              <p>
                Berikut ini adalah contoh penggunaan metode composite_create dalam bentuk kode utuh d_sales_model.php.
              </p>
              <p>

              </p>
              <CodeSnippet src="4.0/model/composite_create/2" />

              <div class="message is-info">
                <div class="message-body">
                  <p><b>Info</b></p>
                  <p>Metode ini ada dari mulai Seme Framework versi >= 3.2.1</p>
                </div>
              </div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/model/between/" class="btn">
            <i class="fa fa-chevron-left"></i>
              Metode Between
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/model/delete/" class="btn">
              Metode Delete
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Metode composite_create',
  description: 'Pelajari selengkapnya tentang metode composite_create dari SENE_Model di Seme Framework versi 4.0.0'
}
</script>
