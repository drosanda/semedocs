<template>
              <h1 class="">Routing Basics</h1>
              <p>
                Seme Framework has what is called <em>Routing</em>.
                A route directs an address to a Controller class you have created.
                In short, routes are used to move between pages.
              </p>

              <p>
                This tutorial has no coding practice.
                It only covers the theory of how to create pages in Seme Framework, so you won't wonder how URLs relate to Controller classes in Seme Framework.
                This tutorial also covers how a page can receive <b>a Value</b> from parameters passed through the route address.
              </p>

              <p>
                After you have <DocLink to="/4.0/downloads/" target="_blank">downloaded and installed Seme Framework <i class="fa fa-window-restore"></i></DocLink> and can open it in the browser at <code>http://localhost/seme_framework/</code>,
                it is time to learn which classes are executed by Seme Framework when the browser opens that address.
              </p>

              <img width="660" height="294" src="/img/first-run.png" alt="Seme Framework on Localhost using XAMPP" />
              <h2>Other names for a Route Address</h2>
              <p>
                In the scope of web-based applications, a route address is often called a <code>URL</code> or <code>URI</code>.
                URL and URI are other names for the Route Address used by the browser.
                However, there is a difference between URI and URL. The differences are as follows.
              </p>
              <h3>What is a URL?</h3>
              <p>
                A URL or <em>Uniform Resource Locator</em> is an address used by the browser to identify a resource on the internet, written in a single line of text.
              </p>
              <p>
                A URL is part of a URI.
              </p>
              <p>
                A URL points to a web page without using a <code>scheme</code> and may omit the <code>code fragment</code>.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-routing/1" />

              <h3>What is a URI?</h3>
              <p>
                A URI or <em>Uniform Resource Identifier</em> is used by the browser to identify a single document, written in a single line of text.
              </p>
              <p>
                A URI is used to identify a <em>resource</em> by location, by name, or both.
              </p>
              <p>
                A URI points to a web page using a complete <code>scheme</code> and <code>code fragment</code>.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-routing/2" />

              <h2>Default Routing</h2>
              <p>
                Seme Framework has a default route: the <code>Home</code> Controller class executing its <code>index()</code> method.
                The <code>Home</code> class file must be located at <code>app/controller/home.php</code>.
              </p>
              <p>
                If the file name is not <code>home.php</code>, or the file is not inside the <code>app/controller</code> directory, or the class name is not <code>Home</code>, or the class has no <code>index()</code> method,
                Seme Framework will certainly raise an <span class="text-danger">ERROR</span>, either <code>Error 404 Notfound</code> or another error.
              </p>
              <p>
                In short, Seme Framework routes are built from the address in the browser.
              </p>

              <h2>Route Mapping</h2>
              <p>
                To keep things clear, Seme Framework makes route mapping easier by splitting every address into several segments.
                The segments are separated by a <code>slash (<b>/</b>)</code> in the browser address.
                But be careful: route segmentation only applies to the address written after the <DocLink to="/4.0/globals/#base_url" target="_blank" title="Learn more about the global function base_url() in Seme Framework">base_url <i class="fa fa-window-restore"></i></DocLink>.
                See <DocLink to="/4.0/configuration/" target="_blank">the base_url setting on the configuration page <i class="fa fa-window-restore"></i></DocLink>.
              </p>
              <h3>Route Address Segmentation</h3>
              <p>
                Assume the value of the <DocLink to="/4.0/globals/#base_url" target="_blank" title="Learn more about the global function base_url() in Seme Framework">base_url <i class="fa fa-window-restore"></i></DocLink> setting is <code>localhost/sf/</code>.
                Then the address after <code>localhost/sf/</code> will be split into several segments.
                Let's look at an example URL.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-routing/3" />
              <p>From this example we find 3 segments:</p>
                <ol>
                  <li><b>produk</b>.</li>
                  <li><b>detail</b>.</li>
                  <li><b>rolciz_keju_gulung</b>.</li>
                </ol>
              <h4>Mapping Address Segments to controller classes</h4>
              <p>From the analysis of the address segments, Seme Framework can map them in two alternative cases:</p>
                <ol>
                  <li>
                    <p><b>Alternative 1</b></p>
                    <p>
                      The first segment <b>produk</b> points to the <code>Produk</code> class, whose file is located at <code>app/controller/produk.php</code>.
                    </p>
                    <p>
                      The second segment <b>detail</b> points to the <b>detail()</b> method inside the <code>Produk</code> class.
                    </p>
                    <p>
                      And the third segment <b>rolciz_keju_gulung</b> points to the value of the parameter of the <b>detail()</b> method inside the <code>Produk</code> class.
                    </p>
                    <p>&nbsp;</p>
                  </li>
                  <li>
                    <p><b>Alternative 2</b></p>
                    <p>
                      The first segment <b>produk</b> points to the folder or directory <code>app/controller/produk/</code>.
                    </p>
                    <p>
                      The second segment <b>detail</b> points to the <b>detail</b> class located at <code>app/controller/produk/detail.php</code>.
                    </p>
                    <p>
                      And the third segment <b>rolciz_keju_gulung</b> points to the <b>rolciz_keju_gulung()</b> method of the <code>detail</code> class.
                    </p>
                  </li>
                </ol>
              <p>
                Neither <b>Alternative 1</b> nor <b>Alternative 2</b> is wrong. Seme Framework will <b>automatically</b> choose the mapping whose directory exists first (<b>Alternative 2</b>).
                If there is no <b>produk</b> directory inside <code>app/controller</code>, Seme Framework will use the <b>Alternative 1</b> mapping.
              </p>
              <p>
                In programming terms, Seme Framework tries <b>Alternative 2</b> first and uses <b>Alternative 1</b> as a <code>fallback</code>.
              </p>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Tutorial
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/basic-static/" class="btn">
              Basic Static Page
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Routing',
  description: 'Let us understand and learn how Routing works with Seme Framework',
  name: 'Seme Framework 4 Tutorial'
}
</script>
