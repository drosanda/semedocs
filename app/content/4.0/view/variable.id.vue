<template>
              <h1 class="">Variabel pada View dan Template</h1>
              <p>Beberapa variabel telah disediakan untuk memudahkan dalam penggunaan view dan template di Seme Framework.</p>
                <ul>
                  <li><code>&#123;&#123;base_url&#125;&#125;</code>, digunakan untuk mengganti nilai base_url pada theme.json dan script.json.</li>
                  <li><code>&#123;&#123;cdn_url&#125;&#125;</code> digunakan untuk mengganti nilai base_url pada theme.json dan script.json.</li>
                  <li><code>$__forward</code> isi data dari variabel view sebelumnya akan diteruskan pada halaman baru.</li>
                </ul>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/view/" class="btn">
              <i class="fa fa-chevron-left"></i>
              View
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/view/base_url" class="btn">
              base_url
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Variabel pada View dan Template',
  description: 'Pelajari selengkapnya tentang penggunaan Variabel pada View dan Template di Seme Framework 4.'
}
</script>
