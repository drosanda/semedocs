<template>
              <h1 class="">Layout</h1>
              <p>
                Layout merupakan sebuah view yang ada didalam sebuah <DocLink to="/4.0/view/theme/" >Tema Tampilan</DocLink>.
                Layout ini akan berisikan kode yang menjadi bungkus dari tata letak tampilan web, seperti 1 kolom, 2 kolom, maupun 3 kolom tergantung dari kebutuhan.
              </p>

              <h2>Persyaratan Layout</h2>
              <p>Seme Framework hanya  file Layout dengan kondisi sebagai berikut:</p>
              <ol>
                <li>Lokasi file tata letak berada di bawah direktori halaman di dalam direktori tema.</li>
                <li>Nama file layout hanya berisi <b>huruf kecil</b>, tidak ada <b>spasi</b>, hanya boleh berisi <b>underscore</b> dan diakhiri dengan ekstensi <code>.php</code>.</li>
                <li>File Layout hanya dapat dipanggil oleh metode <DocLink to="/4.0/controller/loadlayout">loadLayout</DocLink> di dalam Controller.</li>
              </ol>

              <h2 id="contoh_view_layout">Contoh Source Code View Layout</h2>
              <p>Berikut ini adalah contoh umum untuk source code view layout yang terdiri 1 kolom dengan menggunakan <a href="https://getbootstrap.com/docs/3.3/css/#grid" target="_blank">Bootstrap 3</a>:</p>
              <div id="view_layout_example" class="macwindow">
                <div class="titlebar">
                  <div class="buttons">
                    <div class="close">
                      <a class="closebutton" href="#"><span><strong>x</strong></span></a>
                      <!-- close button link -->
                    </div>
                    <div class="minimize">
                      <a class="minimizebutton" href="#"><span><strong>&ndash;</strong></span></a>
                      <!-- minimize button link -->
                    </div>
                    <div class="zoom">
                      <a class="zoombutton" href="#"><span><strong>+</strong></span></a>
                      <!-- zoom button link -->
                    </div>
                  </div>
                </div>
                <div class="maccontent">
                  <highlight-code lang="html">
                    &#x3C;!DOCTYPE html&#x3E;
                    &#x3C;html lang=&#x22;en&#x22;&#x3E;
                    &#x3C;head&#x3E;
                      &#x3C;?php $this-&#x3E;getThemeElement(&#x22;page/html/head&#x22;,$__forward); ?&#x3E;
                    &#x3C;/head&#x3E;
                    &#x3C;body&#x3E;
                      &#x3C;?php $this-&#x3E;getThemeElement(&#x27;page/html/topbar&#x27;,$__forward); ?&#x3E;
                      &#x3C;div class=&#x22;container&#x22;&#x3E;
                        &#x3C;div class=&#x22;row&#x22;&#x3E;
                          &#x3C;div class=&#x22;col-md-12&#x22;&#x3E;
                            &#x3C;?php $this-&#x3E;getThemeContent(); ?&#x3E;
                          &#x3C;/div&#x3E;
                        &#x3C;/div&#x3E;
                      &#x3C;/div&#x3E;
                      &#x3C;?php $this-&#x3E;getThemeElement(&#x27;page/html/footer&#x27;,$__forward); ?&#x3E;

                      &#x3C;?php $this-&#x3E;getJsFooter(); ?&#x3E;
                      &#x3C;script&#x3E;
                        &#x3C;?php $this-&#x3E;getJsContent(); ?&#x3E;
                        $(document).ready(function(e){
                        &#x3C;?php $this-&#x3E;getJsReady(); ?&#x3E;
                        });
                      &#x3C;/script&#x3E;
                    &#x3C;/body&#x3E;
                    &#x3C;/html&#x3E;
                  </highlight-code>
                </div>
              </div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/view" class="btn">
            <i class="fa fa-chevron-left"></i>
              View
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/view/theme/" class="btn">
              Tema Tampilan
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'View layout',
  description: 'Pelajari selengkapnya tentang layout di Seme Framework versi 4'
}
</script>
