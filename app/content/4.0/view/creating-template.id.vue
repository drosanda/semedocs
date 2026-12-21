<template>
  <h1 class="">Creating Template</h1>
  <p>For creating template we have to create directories structure of template with its file.</p>
  <p>The structures will be like:</p>
  <ul>
    <li>
      app
      <ul>
        <li>
          view
          <ul>
            <li>
              <code>TEMPLATE_NAME</code>
              <ul>
                <li>
                  page
                  <ul>
                    <li>
                      html
                      <ul>
                        <li>header.php</li>
                        <li>topbar.php</li>
                        <li>sidebar.php</li>
                        <li>footer.php</li>
                      </ul>
                    </li>
                    <li>notfound.php</li>
                    <li>col-1.php</li>
                  </ul>
                </li>
                <li>theme.json</li>
                <li>script.json</li>
              </ul>
            </li>
          </ul>
        </li>
      </ul>
    </li>
  </ul>
  <h2>TEMPLATE_NAME</h2>
  <p>TEMPLATE_NAME is a directory have no special character except underscore. This directory name will be used as template if we loaded at controller using <DocLink to="/4.0/controller/settheme">setTheme</DocLink>.</p>
</template>

<script>
export const meta = {
  title: 'Membuat template',
  description: 'Pelajari selengkapnya tentang membuat view template di Seme Framework versi 4.0.0'
}
</script>
