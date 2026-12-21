<template>
  <h1 class="">Configuration: config.php</h1>
  <p>In general configuration, you can change the default value of base url.</p>
  <CodeSnippet src="3.2/configuration/config/1" />

  <p>The <code>$site</code> variable should have trailing slash on last char to work properly.</p>
  <p>The <code>$sene_method</code> variable PATH_INFO value used on Localhost environment like on XAMPP. REQUEST_URI value used on Server Production like Nginx, Apache2, or Litespeed. This configuration also depend on <b>.htaccess</b> file and server configuration.</p>

  <h2 class="">The .htaccess</h2>
  <p>Here is the example of .htaccess file if used on root folder.</p>
  <CodeSnippet src="3.2/configuration/config/2" />
  <hr>
  <h3>Sub Directory</h3>
  <p>The .htaccess on subfolder if the default one not working, you can use this option.</p>
  <CodeSnippet src="3.2/configuration/config/3" />
  <hr>
  <h2>Nginx Configuration</h2>
  <p>If you using nginx, you can just add this code to <b>location /</b>. Before that, you have to define index first and then ad try_files on location /.</p>
  <CodeSnippet src="3.2/configuration/config/4" />
</template>

<script>
export const meta = {
  title: 'Configuration: config.php',
  description: 'File config.php for Seme Framework version 3.2.x basic setting'
}
</script>
