<template>
              <h1 class="">URL Configuration</h1>
              <p>URL or Uniform Resource Locator settings are in the Seme Framework because they relate to how the Seme Framework will be opened or run.</p>
              <h2>Base URL</h2>
              <p>
                Base URL settings are needed to determine the base URL of a Web built on Seme Framework. 
                This Base URL will be a reference for each URL that will be placed in the resulting response.
              </p>
              <p>
                This base URL setting is in <code>app/config/development.php</code> in the <code>$site</code> variable section.
              </p>
              <div class="message is-danger">
                <div class="message-body">
                  <p><b>Caution</b></p>
                  <p>Starting from Seme Framework version 3.0.0, the content of the <code>$site</code> value must be terminated (suffix) with a slash &#x22;/&#x22;.</p>
                </div>
              </div>
              <p>
                Here is some examples for <code>$site</code> value:
              </p>
              <CodeSnippet src="4.0/configuration/url/1" />

              <div class="message is-info">
                <div class="message-body">
                  <p><b>Base URL with custom port</b></p>
                  <p>if using <code>$_SERVER[&#x27;HTTP_HOST&#x27;]</code> there is no necessary to add suffix port after it.</p>
                </div>
              </div>

              <div class="message is-info">
                <div class="message-body">
                  <p><b>Accessing base URL (<code>$site</code>) value</b></p>
                  <p>The <DocLink to="/4.0/globals/functions/">base_url()</DocLink> global function is for returning value of <code>$site</code>.</p>
                </div>
              </div>

              <h2>Special URL for Admin</h2>
              <p>The special base url configuration for admin that point to  <code>app/controller/admin/*</code>.</p>
              <p>The default value is <code>$admin_secret_url = &#x27;admin&#x27;;</code>.</p>
              <p>This is will relative to <code>$site</code> value.</p>
              <p>
                Example:
              </p>
              <CodeSnippet src="4.0/configuration/url/2" />

              <div class="message is-info">
                <div class="message-body">
                  <p><b>Accessing the secret admin URL (<code>$admin_secret_url</code>) value</b></p>
                  <p>The <DocLink to="/4.0/globals/functions/">base_url_admin()</DocLink> global function is for returning value of <code>$site.$admin_secret_url</code>.</p>
                </div>
              </div>

              <h2>URL Routing Method</h2>
              <p>
                The url routing method existed on <code>$method</code>, same as version 3.x.x the value consists of <code>REQUEST_URI</code>,<code>PATH_INFO</code>, and <code>ORIG_PATH_INFO</code>.
              </p>

              <h3>REQUEST_URI</h3>
              <p>
                The REQUEST_URI value suitable for NGINX, Apache on deployment server, LiteSpeed, etc.
              </p>

              <h3>PATH_INFO</h3>
              <p>
                The PATH_INFO value suitable for XAMPP development environtment.
              </p>

              <h3>ORIG_PATH_INFO</h3>
              <p>
                The ORIG_PATH_INFO value is for another server configuration.
              </p>

              <h2>CDN URL</h2>
              <p>The special base url for Content Delivery Network url.</p>
              <p>The default value is <code>$cdn_url = &#x27;&#x27;;</code></p>
              <p>
                Example:
              </p>
              <CodeSnippet src="4.0/configuration/url/3" />

              <div class="message is-info">
                <div class="message-body">
                  <p><b>Accessing the CDN URL (<code>$cdn_url</code>) value</b></p>
                  <p>The <DocLink to="/4.0/globals/functions/">$this->cdn_url()</DocLink> method form <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> class is for returning value of <code>$cdn_url</code> value.</p>
                </div>
              </div>

              <hr>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/configuration/db-connection/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Database Connection Configuration
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/configuration/session/" class="btn">
              Session Configuration
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'URL Configuration',
  description: 'Learn more about Uniform Resource Locator (URL) Configuration on Seme Framework 4.'
}
</script>
