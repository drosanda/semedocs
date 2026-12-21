<template>
  <h1 class="">putJsFooter Method</h1>
  <p>
    The <code>putJsFooter</code> method purpose is for loading JavaScript file by add (inject) <code>SCRIPT</code> tag into <NuxtLink to="/4.0/id/controller/getjsfooter">getJsFooter <i class="fa fa-window-restore"></i></NuxtLink> method from a controller.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage for <code>putJsFooter</code> method from <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/controller/putjsfooter/1" />

  <h3>Parameters</h3>
  <p>
    This method has 1 required parameter and 1 optional parameter.
  </p>

  <h4>$src</h4>
  <p>
    The <code>$src</code> value is a string that points to the JavaScript file, like a URL.
    When <code>$ext</code> is <code>0</code>, write it without the <code>.js</code> suffix.
  </p>

  <h4>$ext</h4>
  <p>
    The <code>$ext</code> value is an integer. Use <code>1</code> for an external file, whose <code>$src</code> must include the extension.
    Use <code>0</code> (default) for an internal file, whose <code>$src</code> does not need the <code>.js</code> suffix.
  </p>

  <h2>Example</h2>
  <p>Here is the example for <code>putJsFooter</code> method in a controller.</p>
  <CodeSnippet src="4.0/controller/putjsfooter/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/putjscontent/" class="btn">
        <i class="fa fa-chevron-left"></i>
        putJsContent
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/putjsready/" class="btn">
        putJsReady
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'putJsFooter Method',
  description: 'Learn more about putJsFooter method from SENE_Controller on Seme Framework version 4'
}
</script>
