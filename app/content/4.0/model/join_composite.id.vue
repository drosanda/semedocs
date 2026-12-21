<template>
  <h1 class="">Metode Join Composite</h1>
  <p>
    Metode <code>join_composite</code> digunakan untuk menggabungkan hasil query dari dua tabel atau lebih dengan syarat join lebih dari 1 kunci.
    Metode ini akan mengeksekusi perintah SQL <code>JOIN</code> dan juga bagian dari <code>Query Builder</code>.
    Metode ini juga cocok untuk digunakan dalam proses join dengan kondisi <b>PRIMARY KEY</b> lebih dari satu.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini adalah bentuk umum metode <code>join_composite</code> dari properti <code>$db</code> di kelas <DocLink to="/4.0/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink>.
  </p>

  <CodeSnippet src="4.0/model/join_composite/3" />

  <h3>Parameter</h3>
  <p>Metode ini membutuhkan 4 parameter wajib dan 1 parameter opsional.</p>

  <h4>$table2_name</h4>
  <p>Nama tabel yang akan dijoinkan.</p>

  <h4>$table2_alias</h4>
  <p>Nama alias tabel yang akan dijoinkan.</p>

  <h4 id="compositeObjects">$compositeObjects</h4>
  <p>
    Array yang berisi objek komposit, isi nilai ini dibuat oleh metode <DocLink to="/4.0/model/composite_create/">composite_create <i class="fa fa-external-link"></i></DocLink>.
  </p>

  <h4>$join_method</h4>

  <p>Cara yang digunakan untuk menjoinkan tabel, nilai defaultnya adalah string kosong <code>&#x22;&#x22;</code>.
    Berikut ini adalah beberapa nilai yang cocok untuk isi dari parameter <code>join_method</code>:</p>
    <ul>
      <li><code>left</code> untuk left join</li>
      <li><code>right</code> untuk right join</li>
      <li><code>inner</code> untuk inner join</li>
      <li><code>outer</code> untuk outer join</li>
    </ul>

  <h2>Contoh Penggunaan</h2>
  <p>
    Berikut ini adalah contoh penggunaan metode <code>join_composite</code> pada file <code>d_sales_model.php</code>.
  </p>
  <CodeSnippet src="4.0/model/join_composite/4" />

  <h3>Hasil Perintah SQL</h3>
  <p>
    Berikut ini adalah perintah SQL yang dihasilkan oleh metode yang ada pada contoh kelas <code>D_Sales_Model</code>.
  </p>
  <CodeSnippet src="4.0/model/join_composite/5" />

  <div class="message is-info">
    <div class="message-body">
      <p><b>Info</b></p>
      <p>Metode ini ada dari mulai Seme Framework versi >= 3.2.1</p>
    </div>
  </div>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/insert/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Metode insert
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/join/" class="btn">
        Metode join
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode Join Composite',
  description: 'Pelajari selengkapnya tentang metode join_composite dari properti $db di SENE_Model untuk Seme Framework 4'
}
</script>
