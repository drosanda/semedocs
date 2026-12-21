<template>
              <h1 class="">Routes Configuration</h1>
              <p>Typically there is a one-to-one relationship between a URL string and its corresponding controller class/method. The segments in a URI normally follow this pattern:</p>
              <CodeSnippet src="4.0/configuration/routes/1" />

              <p>In some instances, however, you may want to remap this relationship so that a different class/function can be called instead of the one corresponding to the URL.</p>

              <p>For example, lets say you want your URLs to have this prototype:</p>
              <ul>
                <li>example.com/product/1/</li>
                <li>example.com/product/2/</li>
                <li>example.com/product/3/</li>
                <li>example.com/product/4/</li>
              </ul>

              <p>Normally the second segment of the URL is reserved for the function name, but in the example above it instead has a product ID. To overcome this, Seme Framework allows you to remap the URI handler.</p>
              <hr>
              <h2>Setting custom URI Routing</h2>
              <p>Routing rules are defined in your <code>app/config/</code>. You can set this routing applied into production, staging, or development depend on your requirements.</p>
              <p>On each configuration files, Seme Framework has created the commented section for rewriting URI in the routing section.</p>
              <p>And then if you opened the configuration file, you'll see an array called <code>$routes</code> that permits you to specify your own routing criteria. Routes can either be specified using wildcards </p>
              <hr>
              <h2>Wildcards</h2>
              <p>A typical wildcard route might look something like this:</p>
              <CodeSnippet src="4.0/configuration/routes/2" />

              <p>In a route, the array key contains the URI to be matched, while the array value contains the destination it should be re-routed to. In the above example, if the literal word "product" is found in the first segment of the URL, and a number is found in the second segment, the "catalog" class and the "product_lookup" method are instead used.</p>

              <p>You can match literal values or you can use two wildcard types:</p>
              <ul>
                <li><code>(:num)</code> will match a segment containing only numbers.</li>
                <li><code>(:any)</code> will match a segment containing any character.</li>
              </ul>

              <div class="message is-info">
                <div class="message-body">
                  <p><b>Note</b></p>
                  <p>Routes will run in the order they are defined. Higher routes will always take precedence over lower ones.</p>
                </div>
              </div>

              <h3>Examples Configuration</h3>
              <p>Here are a few URI - Controller route remapping configuration.</p>
              <CodeSnippet src="4.0/configuration/routes/3" />

              <p>
                A URL containing the word "produk" in the first segment will be remapped to the "products" class.
              </p>

              <CodeSnippet src="4.0/configuration/routes/4" />


              <p>A URL containing the segments produk/ojan will be remapped to the "products" class and the "detail" method. The ID will be set to "15".</p>

              <CodeSnippet src="4.0/configuration/routes/5" />

              <p>A URL with "product" as the first segment, and anything in the second will be remapped to the "catalog" class and the "product_lookup" method.</p>

              <CodeSnippet src="4.0/configuration/routes/6" />

              <p>A URL with "product" as the first segment, and a number in the second will be remapped to the "catalog" class and the "product_lookup_by_id" method passing in the match as a variable to the function.</p>

              <div class="message is-danger">
                <div class="message-body">
                  <p><b>Important</b></p>
                  <p>Do not use leading/trailing slashes.</p>
                </div>
              </div>

              <hr>
              <h3>Reserved Routes</h3>
              <p>There are two reserved routes:</p>
              <CodeSnippet src="4.0/configuration/routes/7" />

              <br>

              <p>This route indicates which controller class should be loaded if the URI contains no data, which will be the case when people load your root URL. In the above example, the "welcome" class would be loaded. You are encouraged to always have a default route otherwise a 404 page will appear by default.</p>
              <CodeSnippet src="4.0/configuration/routes/8" />

              <br>
              <p>This route indicates which controller class should be loaded if the requested controller is not found. By default it will executed <code>app/controller/notfound.php</code>. You can change it if necessary.</p>

              <div class="message is-danger">
                <div class="message-body">
                  <p><b>Important</b></p>
                  <p>The reserved routes must come before any wildcard routes.</p>
                </div>
              </div>

              <p>Another reserved route is admin secret route. Please refer to <DocLink to="/4.0/uri_routing/admin/">this docs</DocLink> for using admin secret routing.</p>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/configuration/session/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Session Configuration
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/configuration/environment/" class="btn">
              Environment Config
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Routes Configuration',
  description: 'Learn more about URI - Controller remapping (routes) configuration on Seme Framework 4.'
}
</script>
