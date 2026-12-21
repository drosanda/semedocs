<template>
  <h1 class="">Metode Union Limit</h1>
  <p>
    Metode <code>union_limit</code> berfugsi menghasilkan perintah SQL <code>LIMIT [A],[B]</code> khusus untuk Union Query Buffer.
    Metode ini juga cocok untuk membuat <em>pagination</em>.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum metode <code>union_limit</code> dari properti <code>$db</code> yang ada di kelas <code>SENE_Model</code>.
  </p>
  <CodeSnippet src="4.0/model/union_limit/1" />

  <h3>Parameter</h3>
  <p>Metode ini terdiri dari 2 parameter wajib</p>

  <h4>$a</h4>
  <p>
    Nilai <code>$a</code> dapat berupa nol atau bilangan bulat positif untuk menentukan offset dari baris pertama yang akan dikembalikan.
  </p>
  <h4>$b</h4>
  <p>
    Nilai <code>$b</code> dapat berupa nol atau bilangan bulat positif untuk menentukan jumlah maksimum baris yang akan dikembalikan.
  </p>

  <h2>Contoh</h2>
  <p>
    Berikut adalah implementasi kode sumber dari metode <code>union_limit</code> di kelas model.
  </p>
  <CodeSnippet src="4.0/model/union_limit/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/union_group_by/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Metode Union Group By
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/union_order_by/" class="btn">
        Metode Union Order By
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode Union Limit',
  description: 'Pelajari metode union_limit dari properti $db pada kelas SENE_Model di Seme Framework 4.'
}
</script>
