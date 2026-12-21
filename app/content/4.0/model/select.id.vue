<template>
  <h1 class="">Metode Select</h1>
  <p>
    Metode select merupakan metode untuk melaksanakan perintah <code>SELECT</code> dari SQL (<em>Structure Query Language</em>) melalui SENE_Model.
    Metode ini merupakan salah satu pembangun query SQL <b>Query Builder</b> untuk memilih nama kolom yang akan ditarik datanya dari tabel.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum metode <code>select</code> dari properti <code>$db</code> yang ada di kelas <code>SENE_Model</code>.
  </p>
  <CodeSnippet src="4.0/model/select/4" />

  <h3>Parameter</h3>
  <p>
    Metode ini memiliki 1 parameter wajib.
  </p>

  <h4>$col_name</h4>
  <p>
    Nilai dari <code>$col_name</code> dapat berisi nama kolom dari tabel yang digunakan melalui metode <DocLink to="/4.0/model/from/">from</DocLink> maupun metode <DocLink to="/4.0/model/join/">join</DocLink>.
  </p>

  <h2>Contoh penggunaan</h2>
  <p>
    Dalam contoh ini akan menunjukan penggunaan metode <code>select</code> dalam sebuah kelas model.
  </p>
  <CodeSnippet src="4.0/model/select/5" />

  <h2>Referensi Luar</h2>
  <p>Berikut ini adalah referensi luar yang digunakan dalam dokumen ini:</p>
    <ul>
      <li>
        <a href="https://www.mysqltutorial.org/mysql-select-statement-query-data.aspx" target="_blank">MySQL SELECT <i class="fa fa-external-link"></i></a>
      </li>
    </ul>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/select_as/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Metode Select AS
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/update_as/" class="btn">
        Metode Update AS
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode Select',
  description: 'Pelajari metode select dari properti $db pada kelas SENE_Model di Seme Framework 4.'
}
</script>
