<template>
  <h1 class="">getJsFooter Method</h1>
  <p>
    The <code>getJsFooter</code> method will produce output of javascript with their <code>script</code> tag <DocLink to="/4.0/controller/putjsfooter">putJsFooter <i class="fa fa-window-restore"></i></DocLink> method.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage for <code>getJsFooter</code> method from <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/controller/getjsfooter/1" />

  <h3>Parameters</h3>
  <p>
    This method has no parameter required.
  </p>

  <h2>Example</h2>
  <p>
    Usually this method called inside a layout file. Here is the basic example for <code>getJsFooter</code> method.
    Here is the content of <code>col-1.php</code> layout file.
  </p>
  <CodeSnippet src="4.0/controller/getjsfooter/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/geticon" class="btn">
        <i class="fa fa-chevron-left"></i>
        Get JS Content Method
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/getjsready" class="btn">
        get JS Ready Method
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'getJsFooter Method',
  description: 'Learn more about getJsFooter Method from SENE_Controller on Seme Framework 4'
}
</script>
