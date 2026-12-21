<template>
  <h1 class="">URI Routing for Admin Pages</h1>
  <p>Seme Framework has default feature to overide all routes below <code>app/controller/admin</code>. This feature comes when user need some extra security for securing admin pages. Not only re-routes, Seme Framework has another base_url function for compatibilty routing between admin page. The function is <code>base_url_admin()</code>.</p>
  <h2>Condition</h2>
  <p>For using this feature, Seme Framework has some condition to meet such as:</p>
  <ol>
    <li><code>$site_url</code> in app/config/config.php is set.</li>
    <li><code>$admin_secret_url</code> in index.php is set. Default value <i>admin</i>.</li>
    <li>Only work on controller below <code>app/controller/admin</code> folder.</li>
    <li>If there is a controller folder match with <code>$admin_secret_url</code> value, the controller under matched will be ignored.</li>
    <li>Use <code>base_url_admin</code> respectively instead of <code>base_url()</code>.</li>
  </ol>
</template>

<script>
export const meta = {
  title: 'URI Routing Admin',
  description: 'Learn more about URI Routing for Admin page on Seme Framework version 3.2.5'
}
</script>
