<template>
  <h1 class="">Install</h1>
  <p>Clone the repository to your directory, or Download framework on github as ZIP and then extract from archive.</p>
  <hr>
  <h2>Configuring</h2>
  <p>Go to <code>app/config/config.php</code> and edit the file to suitable your choice.</p>
  <h3>File: config.php</h3>
  <p>There is default example for config.php in Seme Framework.</p>
  <CodeSnippet src="3.2/install/1" />
  <h3>$site</h3>
  <p>Change content of site variabel and then add slash on the last</p>
  <p>Default value is <code>&#x22;http://&#x22;.$_SERVER[&#x27;HTTP_HOST&#x27;].&#x22;/&#x22;</code>.</p>
  <h3>$sene_method</h3>
  <p>If under default XAMPP config PATH_INFO is your best choice. But if in your production server, usually use REQUEST_URI.</p>
  <p>This configuration will depend on .htaccess file.</p>
  <hr>
  <h2>Htaccess configuration</h2>
  <p>If you using apache web server, the apache configuration is the most important to working with this framework. Default configuration:</p>
  <CodeSnippet src="3.2/install/2" />
</template>

<script>
export const meta = {
  title: 'Install',
  description: 'Learn how to install Seme Framework 3.2.5.'
}
</script>
