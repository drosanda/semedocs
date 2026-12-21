<template>
  <h1 class="">getJsReady Method</h1>
  <p>
    The <code>getJsReady</code> method will get injected javascript that espsecially built for use inside <code>document ready</code> block from <DocLink to="/4.0/controller/putjsready">putJsReady <i class="fa fa-window-restore"></i></DocLink> method.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage for <code>getJsReady</code> method from <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/controller/getjsready/1" />

  <h3>Parameters</h3>
  <p>
    This method has no parameter required.
  </p>

  <h2>Example Usage</h2>
  <p>
    Usually this method called inside a layout file. Here is the basic example for <code>getJsReady</code> method.
    Here is the content of <code>col-1.php</code> layout file.
  </p>
  <CodeSnippet src="4.0/controller/getjsready/2" />

  <p>
    Here is the full file and directory structures.
  </p>
  <CodeSnippet src="4.0/controller/getjsready/3" />

  <p>
    Here is the content of <code>home.php</code> controller file.
  </p>
  <CodeSnippet src="4.0/controller/getjsready/4" />



  <p>
    Here is the content of <code>home_bottom.php</code> embedded javascript file.
  </p>
  <CodeSnippet src="4.0/controller/getjsready/5" />
  <p>
    The <code>$data</code> variable that passed into <code>putJsContent</code> method, has been extracted into native variable depending on key name of array.
  </p>
  <p>
    In this case, the <code>$data[&#x27;admin_name&#x27;]</code> converted into <code>$admin_name</code> if called inside <code>home_bottom.php</code> file.
  </p>

  <div class="message is-info">
    <div class="message-body">
      <p>
        The <code>putThemeContent</code>, <code>putJsContent</code>, and <code>render</code> method(s) has ability for buffered the html view.
      </p>
    </div>
  </div>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/getjsfooter/" class="btn">
        <i class="fa fa-chevron-left"></i>
        getJsFooter
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/getkeyword/" class="btn">
        getKeyword
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'getJsReady Method',
  description: 'Learn more about getJsReady Method from SENE_Controller on Seme Framework 4'
}
</script>
