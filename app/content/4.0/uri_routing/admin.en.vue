<template>
              <h1 class="">URI Routing for Admin Pages</h1>
              <p>Seme Framework has default feature to overide all routes below <b>app/controller/admin</b>. This feature comes when user need some extra security for securing admin pages. Not only re-routes, Seme Framework has another base_url function for compatibilty routing between admin page. The function is <b>base_url_admin()</b>.</p>
              <h2>Condition</h2>
              <p>For using this feature, Seme Framework has some condition to meet such as:</p>
              <ol>
                <li><code>$site_url</code> have to fill correclty on each file configurations, e.g. <code>app/config/development.php</code>.</li>
                <li><code>$admin_secret_url</code> on admin routing section in each file configuration is set. Default value <b>admin</b>.</li>
                <li>Only work on controller below <code>app/controller/admin</code> folder.</li>
                <li>If there is a controller folder match with <code>$admin_secret_url</code> value, the controller under matched will be ignored.</li>
                <li>Use <code>base_url_admin</code> respectively instead of <code>base_url()</code>.</li>
              </ol>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/uri_routing/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Uri Routing
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/view/" class="btn">
              View
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'URI Routing for Admin',
  description: 'Learn more about URI Routing for Admin on Seme Framework 4.'
}
</script>
