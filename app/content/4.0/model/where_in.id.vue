<template>
  <h1 class="">Metode Where in</h1>
  <p>Metode <code>where_in</code> digunakan untuk menjalankan operasi WHERE IN clause on SQL. This method support chained as well.</p>
  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>where_in</code> method from <code>$db</code> property on <code>SENE_Model</code> class.
  </p>
  <CodeSnippet src="4.0/model/where_in/1" />
  <h3>Parameter</h3>
  <p>
    Metode ini memiliki 2 parameter wajib.
  </p>
  <h4>$column_name</h4>
  <p>
    <code>$column_name</code> dapat berisi nilai dengan nama kolom pada tabel.
  </p>
  <h4>$array_selector</h4>
  <p>
    Nilai <code>$array_selector</code> dapat berisi array dari nilai-nilai yang akan dibandingkan dengan nama kolom table.
  </p>
  <h4>$is_not</h4>
  <p>
    Jika nilai <code>$is_not</code> sama dengan 1, maka operasi <code>where not in</code> akan dijalankan.
  </p>

  <h2>Contoh penggunaan</h2>
  <p>
    Berikut ini adalah contoh penggunaan metode where_as pada file <code>where_in</code>.
  </p>
  <CodeSnippet src="4.0/model/where_in/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/where_as/" class="btn">
        <i class="fa fa-chevron-left"></i>
        where as method
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/where/" class="btn">
        where method
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode Where in',
  description: 'Pelajari tentang metode where_in dari properti $db di kelas SENE_Model untuk Seme Framework 4'
}
</script>
