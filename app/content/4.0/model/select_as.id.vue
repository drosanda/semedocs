<template>
  <h1 class="">Metode Select AS</h1>
  <p>
    Metode select merupakan metode untuk melaksanakan perintah <code>SELECT</code> dari SQL (<em>Structure Query Language</em>) melalui SENE_Model.
    Metode ini merupakan salah satu pembangun query SQL <b>Query Builder</b> untuk memilih nama kolom yang akan ditarik datanya dari tabel.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum dari metode <code>select</code> dari properti <code>$db</code> yang ada di kelas <code>SENE_Model</code>.
  </p>
  <CodeSnippet src="4.0/model/select_as/1" />

  <h3>Parameter</h3>
  <p>
    Metode ini memiliki 2 parameter wajib dan 1 parameter opsional.
  </p>

  <h4>$col_name</h4>
  <p>
    Nilai dari <code>$col_name</code> dapat berisi nama kolom dari tabel yang digunakan melalui metode <DocLink to="/4.0/model/from/">from</DocLink> maupun metode <DocLink to="/4.0/model/join/">join</DocLink>.
  </p>

  <h4>$alias</h4>
  <p>
    Nilai dari <code>$alias</code> dapat berisi nama lain atau yang lebih singkat dari <code>$col_name</code>.
  </p>

  <h4>$is_esc</h4>
  <p>
    Flag <code>$is_esc</code> jika berisi 1 akan dipaksa untuk di escape, selain itu akan dibiarkan saja.
  </p>

  <h2>Contoh penggunaan</h2>
  <p>
    Dalam contoh ini akan menunjukan penggunaan metode <code>select_as</code> dalam sebuah kelas model.
  </p>
  <CodeSnippet src="4.0/model/select_as/2" />

  <h2>Referensi Luar</h2>
  <p>Berikut ini adalah referensi luar yang digunakan dalam dokumen ini:</p>
    <ul>
      <li>
        <a href="https://www.mysqltutorial.org/mysql-select-statement-query-data.aspx" target="_blank">MySQL SELECT <i class="fa fa-external-link"></i></a>
      </li>
    </ul>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/query/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Metode Query
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/select/" class="btn">
        Metode Select
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode Select AS',
  description: 'Pelajari tentang metode select_as dari properti $db pada kelas SENE_Model di Seme Framework 4.'
}
</script>
