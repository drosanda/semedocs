<template>
  <h1 class="">Metode setTheme</h1>
  <p>
    Metode <code>setTheme</code> merupakan sebuah metode untuk menyetel <u>tema tampilan</u> yang digunakan dalam sebuah kelas Controller.
  </p>

  <h2>Bentuk Umum</h2>
  <p>
    Berikut ini bentuk umum penggunaan metode <code>setTheme</code> dari kelas <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/settheme/5" />

  <h3>Parameter</h3>
  <p>
    Metode ini membutuhkan 1 parameter wajib.
  </p>

  <h4>$theme_name</h4>
  <p>
    Nilai dari <code>$theme_name</code> dapat berupa sebuah string yang menunjuk pada sebuah folder didalam <code>app/view</code>.
    Hanya tema tampilan yang valid yang dapat dipanggil oleh metode ini.
    Pelajari tentang <DocLink to="/4.0/view/theme/#requirement">syarat tema tampilan <i class="fa fa-window-restore"></i></DocLink>.
  </p>

  <h2>Contoh</h2>
  <p>
    Berikut ini adalah contoh penggunaan metode <code>setTheme</code> didalam sebuah kelas controller.
  </p>
  <CodeSnippet src="4.0/controller/settheme/3" />
  <p>
    Dengan demikian, nama tema <code>homepage</code> harus sudah terstruktur seperti dalam ilustrasi direktori dan file dibawah ini.
  </p>
  <CodeSnippet src="4.0/controller/settheme/6" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/setshortcuticon/" class="btn">
        <i class="fa fa-chevron-left"></i>
        setShortcutIcon
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/settitle/" class="btn">
        setTitle
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Metode setTheme',
  description: 'Pelajari selengkapnya tentang setTheme Method from SENE_Controller on Seme Framework versi 4.0.x'
}
</script>
