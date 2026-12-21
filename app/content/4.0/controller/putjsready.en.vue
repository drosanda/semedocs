<template>
  <h1 class="">putJsReady Method</h1>
  <p>
    The <code>putJsReady</code> method will put (injected) javascript code into <a href="https://stackoverflow.com/questions/3698200/window-onload-vs-document-ready#answer-3698214" target="_blank">document ready <i class="fa fa-external-link"></i></a> block of javascript.
    This method can be called in controller or in a view as well.
    This method only work if <DocLink to="/4.0/controller/getjsready" target="_blank">getJsReady <i class="fa fa-window-restore"></i></DocLink> method called inside document ready block in a <DocLink to="/4.0/view/#view_layout_example" target="_blank">View Layout</DocLink>.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage for <code>putJsReady</code> method from <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/controller/putjsready/1" />

  <h3>Parameters</h3>
  <p>
    This method has 1 required parameter and 1 optional parameter.
  </p>

  <h4>$content_location</h4>
  <p>
    The <code>$content_location</code> value will be referred to a file name under <code>app/view/THEME/</code>.
    This value also can contain path prefix of subdirectory before the filename.
    Learn more about <DocLink to="/4.0/view/theme#specific_js">javascript specific view component <i class="fa fa-window-restore"></i></DocLink>.
  </p>

  <h4>$data</h4>
  <p>
    The <code>$data</code> value is an array that contained one or more array key value(s).
  </p>

  <h2>Example Usage</h2>
  <p>Here is the basic example for <code>putJsReady</code> method.</p>
  <CodeSnippet src="4.0/controller/putjsready/2" />
  <p>So, the <code>front</code> theme and <code>home_bottom.php</code> layout should be existed on the directory structure.</p>
  <CodeSnippet src="4.0/controller/putjsready/3" />

  <h3>Full Example with $data usage</h3>
  <p>Here is the full example for <code>putJsReady</code> method using $data and its content.</p>
  <CodeSnippet src="4.0/controller/putjsready/4" />

  <p>
    Here is the content of <code>home.php</code> controller file.
  </p>
  <CodeSnippet src="4.0/controller/putjsready/5" />

  <p>
    Here is the content of <code>col-1.php</code> layout file.
  </p>
  <CodeSnippet src="4.0/controller/putjsready/6" />

  <p>
    Here is the content of <code>home_bottom.php</code> embedded javascript file.
  </p>
  <CodeSnippet src="4.0/controller/putjsready/7" />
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
      <DocLink to="/4.0/controller/putjscontent/" class="btn">
        <i class="fa fa-chevron-left"></i>
        putJsContent
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/putthemecontent/" class="btn">
        putThemeContent
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'putJsReady Method',
  description: 'Learn more about putJsReady Method from SENE_Controller on Seme Framework 4'
}
</script>
