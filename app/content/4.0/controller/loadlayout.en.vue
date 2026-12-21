<template>
  <h1 class="">loadLayout Method</h1>
  <p>
    This <code>loadLayout</code> method will be loaded a layout file or view component that file relatives in current theme into view buffer.
  </p>

  <h2>Basic Usage</h2>
  <p>Here is the basic usage of <code>loadLayout</code> method.</p>
  <CodeSnippet src="4.0/controller/loadlayout/1" />

  <h3>Parameters</h3>
  <p>
    This method has 1 required parameter and 1 optional parameter.
  </p>

  <h4>$layout</h4>
  <p>
    The $layout value is string name of a file relatives to current theme.
  </p>

  <h5>Layout Requirements</h5>
  <p>The valid layout should only put inside <code>page</code> directory of the current theme.</p>
  <CodeSnippet src="4.0/controller/loadlayout/2" />

  <h2>Example</h2>
  <p>Here is the example for <code>loadLayout</code> method:</p>
  <CodeSnippet src="4.0/controller/loadlayout/3" />
  <p>So, the <code>front</code> theme and <code>col-1</code> layout should be existed on the directory structure.</p>
  <CodeSnippet src="4.0/controller/loadlayout/4" />

  <div class="message is-info">
    <div class="message-body">
      <p><b>Info</b></p>
      <p>
        The <code>putThemeContent</code>, <code>putJsContent</code>, and <code>render</code> method(s) has ability for buffered the html view.
      </p>
    </div>
  </div>

  <div class="message is-success">
    <div class="message-body">
      <p><b>Layout Naming Tips</b></p>
      <p>If you confused how to decided the name of a layout, here is the tips with its filename:</p>
        <ul>
          <li><b>col-1.php</b> is for a page with one column.</li>
          <li><b>col-2-left.php</b> is for a page splitted by two column, and the menu are on left.</li>
          <li><b>col-2-right.php</b> is for a page splitted by two column, and the menu are on right.</li>
          <li><b>col-3.php</b> is for a page splitted by three column.</li>
          <li><b>login.php</b> the special layout for login.</li>
          <li><b>homepage.php</b> the special layout for homepage.</li>
        </ul>
    </div>
  </div>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/loadcss/" class="btn">
        <i class="fa fa-chevron-left"></i>
        loadCss
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/putjscontent/" class="btn">
        putJsContent
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'loadLayout Method',
  description: 'Learn more about loadLayout Method from SENE_Controller on Seme Framework 4'
}
</script>
