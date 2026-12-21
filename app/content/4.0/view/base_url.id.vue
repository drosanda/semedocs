<template>
              <h1 class="">Variabel <code>&#123;&#123;base_url&#125;&#125;</code></h1>
              <p>
                Variabel <code>&#123;&#123;base_url&#125;&#125;</code> digunakan untuk menggantikan nilai tersebut dengan nilai yang ada pada <DocLink to="/4.0/configuration/">Pengaturan Seme Framework</DocLink> dalam nilai variabel <code>$site</code>.
              </p>

              <h2 class="">Contoh Pengaturan</h2>
              <p>
                Nilai dari BASE URL diambil dari pengaturan Seme Framework, berikut ini adalah contoh pengaturan dari file development.php.
              </p>
              <CodeSnippet src="4.0/view/base_url/1" />

              <h2 class="">Cara Kerja</h2>
              <p>
                Kode <code>&#123;&#123;base_url&#125;&#125;</code> hanya akan diproses ketika digunakan dalam file <code>theme.json</code> dan <code>script.json</code>.
              </p>

              <h2 class="">Fallback</h2>
              <p>
                Apabila pengaturan gagal diambil, maka nilai akan digantikan dengan string kosong.
              </p>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/view/variable" class="btn">
              <i class="fa fa-chevron-left"></i>
              Variabel
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/view/cdn_url" class="btn">
              cdn_url
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Variabel {{base_url}}',
  description: 'Pelajari selengkapnya tentang penggunaan Variabel {{base_url}} pada theme.json atau script json di Seme Framework 4.'
}
</script>
