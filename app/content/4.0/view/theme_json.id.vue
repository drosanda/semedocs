<template>
              <h1 class="">File <code>theme.json</code></h1>
              <p>
                File theme.json berisikan kode untuk link tags untuk pemanggilan CSS yang akan digunakan untuk memanggil javascript pada tampilan tema.
                File ini dibutuhkan untuk membuat tema view di Seme Framework 4.
              </p>

              <h2>Lokasi</h2>
              <p>
                Lokasi file ini ada di dalam direktori tema.
              </p>
              <CodeSnippet src="4.0/view/theme_json/1" />

              <h2 class="">Cara kerja</h2>
              <p>
                File theme.json diproses oleh <DocLink to="/4.0/controller/constructor/">metode constructor dari kelas SENE_Controller</DocLink> dan dioutputkan oleh <DocLink to="/4.0/controller/getadditional/">metode getAdditional() dari SENE_Controller</DocLink>.
              </p>

              <h5>Cara Penggunaan dengan JSON String</h5>
              <p>
                Berikut ini adalah cara penggunaan file script.json dengan json string.
              </p>
              <CodeSnippet src="4.0/view/theme_json/2" />

              <h5>Cara penggunaan dengan JSON Object</h5>
              <p>
                Berikut ini adalah cara penggunaan dengan menggunakan JSON Object.
              </p>
              <p>
                Cara ini baru tersedia mulai dari versi Seme Framework 4.0.2.
              </p>
              <CodeSnippet src="4.0/view/theme_json/3" />

              <h2>Penggunaan kode <code>&#123;&#123;cdn_url&#125;&#125;</code> dan <code>&#123;&#123;base_url&#125;&#125;</code></h2>
              <p>
                File theme.json mendukung penggunaan kode <code>&#123;&#123;cdn_url&#125;&#125;</code> dan <code>&#123;&#123;base_url&#125;&#125;</code> untuk menggantikan base_url dan url untuk CDN (cdn_url).
              </p>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/view/script_json/" class="btn">
              <i class="fa fa-chevron-left"></i>
              script.json
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/view/theme/" class="btn">
              Tema
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'File theme.json',
  description: 'Pelajari cara penggunaan file theme.json dalam tema view Seme Framework 4'
}
</script>
