<template>
              <h1 class="">URI Routing</h1>
              <p>
                Typically there is a <b>one-to-one</b> relationship between a URL string and its corresponding controller class/method.
                The segments in a URI normally follow this pattern:
              </p>
              <CodeSnippet src="4.0/uri_routing/index/1" />

              <p>
                However in some instances, you may want to remap this relationship so that a different class/function can be called instead of the one corresponding to the URL.
                For example, lets say you want your URLs to have like this:
              </p>
              <CodeSnippet src="4.0/uri_routing/index/2" />

              <p>
                Normally the second segment of the URL is reserved for the function name, but in the example above it instead has a product ID.
                To overcome this, Seme Framework allows you to remap the URI handler.
              </p>
              <hr>
              <h2>Setting custom URI Routing</h2>
              <p>
                Routing rules are defined in your <code>app/config/</code>.
                You can set this routing applied into production, staging, or development depend on your requirements.
                On each configuration files, Seme Framework has created the commented section for rewriting URI in the routing section.
                And then if you opened the configuration file, you'll see an array called <code>$routes</code> that permits you to specify your own routing criteria.
                Routes can either be specified using wildcards.
              </p>
              <hr>
              <h2>Wildcards</h2>
              <p>
                A typical wildcard route might look something like this:
              </p>
              <CodeSnippet src="4.0/uri_routing/index/3" />

              <p>
                In a route, the array key contains the URI to be matched.
                While the array value contains the destination it should be re-routed to.
                In the above example, if the literal word <code>product</code> is found in the first segment of the URL.
                And a number is found in the second segment of the url, so the <code>catalog</code> class and the <code>product_lookup</code> method are instead used.
              </p>

              <p>You can match literal values or you can use two wildcard types:</p>
              <ul>
                <li><code>(:num)</code> will match a segment containing only numbers.</li>
                <li><code>(:any)</code> will match a segment containing any character.</li>
              </ul>

              <div class="message is-danger">
                <div class="message-body">
                  <p><b>Note</b></p>
                  <p>
                    Routes will run in the order they are defined.
                    Higher routes will always take precedence over lower ones.
                  </p>
                </div>
              </div>

              <h3>Examples</h3>
              <p>Here are a few routing examples:</p>
              <CodeSnippet src="4.0/uri_routing/index/4" />
              <p>
                An URL containing the word <code>produk</code> in the first segment will be remapped to the <code>products</code> class or to the <code>directory</code> in a controller with same name.
              </p>

              <CodeSnippet src="4.0/uri_routing/index/5" />

              <p>
                An URL containing the segments <code>produk/ojan</code> will be remapped to the <code>products</code> class and the <code>detail</code> method.
                And then the ID will be set to <code>15</code>.
              </p>

              <CodeSnippet src="4.0/uri_routing/index/6" />
              <p>An URL with <code>product</code> as the first segment and <code>any</code>thing in the second will be remapped to the <code>catalog</code> class and the <code>product_lookup</code> method.</p>
              <CodeSnippet src="4.0/uri_routing/index/7" />
              <p>
                An URL with <code>product</code> as the first segment, and a number in the second will be remapped to the <code>catalog</code> class and the <code>product_lookup_by_id</code> method passing in the match as a variable to the function.
              </p>

              <div class="message is-danger">
                <div class="message-body">
                  <p><b>Important</b></p>
                  <p>Do not use leading/trailing slashes in routes key or value.</p>
                </div>
              </div>
              <hr>
              <h3>Reserved Routes</h3>
              <p>There are two reserved routes:</p>
              <CodeSnippet src="4.0/uri_routing/index/8" />
              <br>
              <p>
                This route indicates which controller class should be loaded if the URI contains no data, which will be the case when people load your root URL. In the above example, the "welcome" class would be loaded. You are encouraged to always have a default route otherwise a 404 page will appear by default.
              </p>
              <CodeSnippet src="4.0/uri_routing/index/9" />
              <br>
              <p>
                This route indicates which controller class should be loaded if the requested controller is not found.
                By default it will executed <code>app/controller/notfound.php</code>.
                You can change it if necessary.
              </p>
              <div class="message is-danger">
                <div class="message-body">
                  <p><b>Important</b></p>
                  <p>
                    The reserved routes must come before any wildcard routes.
                  </p>
                </div>
              </div>
              <p>
                Another reserved route is admin <b>secret</b> route. Please refer to <DocLink to="/4.0/uri_routing/admin/">this docs</DocLink> for using admin secret routing.
              </p>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/static-page/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Tutorial: Static Page
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/uri_routing/admin/" class="btn">
              Uri Routing: Admin
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'URI Routing',
  description: 'Learn more about URI Routing on Seme Framework 4.'
}
</script>
