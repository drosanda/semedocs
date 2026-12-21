<template>
              <h1 class="">Lib method</h1>
              <p>
                The <code>lib</code> method purpose is for loading a library class into a controller by generating (<em>instantiating</em>) a new property inside current controller class.
                The new property name will be same as library filename without <code>.php</code> extension in lowercase.
              </p>

              <div class="message is-warning">
                <div class="message-body">
                  <p>This <b>lib</b> method only affected for single file class library.</p>
                  <p>For using 3rd party library like from <code>composer</code> you can read it from <DocLink to="/4.0/library/3rd-party">3rd library section</DocLink>.</p>
                </div>
              </div>

              <h2>Basic Usage</h2>
              <p>
                Here is the basic usage for <code>cdn_url</code> method from <code>SENE_Controller</code> class.
              </p>

              <CodeSnippet src="4.0/controller/lib/1" />

              <h3>Parameters</h3>
              <p>This method has 1 required parameter and 2 optional parameter.</p>
              <h4>$lib_filename</h4>
              <p>
                The <code>$lib_filename</code> value can be contain a string of library filename.
                File location of library always relatives to <code>kero/lib</code> directory.
                So, if we have a library class under <code>kero/lib/seme_email.php</code>
                we have to fill the first parameter with <code>seme_email</code> without <b>.php</b> extension.
              </p>

              <h4>$alias</h4>
              <p>
                The <code>$alias</code> value can be contain a string that override the name of property that instantiated by this method.
              </p>

              <h4>$load_type</h4>
              <p>The <code>$load_type</code> determine load mechanism of this method.
                Here is the list of compatible values:</p>
                <ul>
                  <li>The <code>lib</code> value for loading the library and then automatically instantiate a property.</li>
                  <li>The <code>inc</code> value is for only load the library.</li>
                </ul><p>If <code>$load_type</code> value is not equal to <code>lib</code>, the <code>alias</code> parameter value will ignored.</p>


              <h2>Example</h2>
              <p>
                On this example, will show the implementation of <code>lib</code> method without an alias.
              </p>
              <CodeSnippet src="4.0/controller/lib/2" />

              <h3>Using Alias</h3>
              <p>
                On this example will show the implementation of <code>lib</code> method with an alias.
              </p>
              <CodeSnippet src="4.0/controller/lib/3" />

              <div class="message is-success">
                <div class="message-body">
                  <p><b>Tips</b></p>
                  <p>If you confused how to fill the alias name, you can get from first letter of each class name.</p>
                  <p>example, <code>kero/lib/seme_email.php</code> and then the alias will be <code>se</code>.</p>
                </div>
              </div>

              <h3>Only Load</h3>
              <p>
                On this example will show the implementation of <code>lib</code> method load only mode (<code>inc</code>).
                The library <code>SEME_Email</code> have to instantiated <em>manually</em>.
              </p>
              <CodeSnippet src="4.0/controller/lib/4" />

              <div class="message is-info">
                <div class="message-body">
                  <p><b>Info</b></p>
                  <p>While loading the library from sub directory, the path prefix will not instantiate as object model name.</p>
                  <p>So, be careful for choosing the naming class library or alias.</p>
                  <p>If necessary, you can duplicate a library class to avoid conflict with extra suffix with number.</p>
                  <p>example, <code>kero/lib/seme_email2.php</code> and then the class name <code>Seme_Email2</code>.</p>
                </div>
              </div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/controller/input/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Input Property
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/controller/load/" class="btn">
              Load Method
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Lib Method',
  description: 'Learn more about lib method from SENE_Controller class for Seme Framework 4.'
}
</script>
