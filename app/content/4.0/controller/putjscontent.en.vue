<template>
  <h1 class="">putJsContent Method</h1>
  <p>This method will be loaded a theme with javascript content from a theme file.</p>
  <p>The <code>$content_location</code> value will be referred to a file name under <code>app/view/THEME/</code>.</p>
  <p>This value also can contain path prefix of subdirectory before the filename.</p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage of <code>putJsContent</code> method from <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/putjscontent/1" />

  <h3>Parameter</h3>
  <p>
    This method has 1 required parameter, <code>$content_location</code>, and 1 optional parameter, <code>$data</code>. It returns the current controller object (<code>$this</code>).
  </p>

  <h4>$content_location</h4>
  <p>
    The <code>$content_location</code> value is a string indicates view component locations from current theme.
    This location value does not require <code>.php</code> suffix.
  </p>

  <h4>$data</h4>
  <p>
    The <code>$data</code> value contains about <code>array of array</code> that passed to view.
    The <code>array key</code> will be parsed as native variable(s) on view.
  </p>

  <h2>Example</h2>
  <p>Here is the example for <code>putThemeContent</code> method:</p>
  <CodeSnippet src="4.0/controller/putjscontent/2" />
  <p>So, the <code>homepage</code> theme, <code>col-1</code> layout and <code>home_bottom.php</code> content should be existed on the directory structure.</p>
  <CodeSnippet src="4.0/controller/putjscontent/3" />
  <h3>Example home_bottom.php content</h3>
  <p>Here is the example code for home_bottom.php content</p>
  <CodeSnippet src="4.0/controller/putjscontent/4" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/loadlayout/" class="btn">
        <i class="fa fa-chevron-left"></i>
        loadLayout
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/putjsfooter/" class="btn">
        putJsFooter
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'putJsContent Method',
  description: 'Learn more about putJsContent Method from SENE_Controller on Seme Framework 4'
}
</script>
