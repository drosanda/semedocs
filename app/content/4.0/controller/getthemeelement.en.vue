<template>
  <h1 class="">getThemeElement method</h1>
  <p>
    The getThemeElement method will <code>echo</code> the buffered view components that from another view component.
  </p>

  <h2>Basic Usage</h2>
  <p>The basic usage for getThemeElement method.</p>
  <CodeSnippet src="4.0/controller/getthemeelement/1" />

  <h3>Parameters</h3>
  <p>
    There is 2 required parameters and 1 optional parameter.
  </p>

  <h4>$view_location</h4>
  <p>
    Location relatives to a theme and file name of view without .php suffix.
  </p>

  <h4>$__forward</h4>
  <p>
    Data that will be passed to buffered view component.
  </p>

  <h4>$cacheable</h4>
  <p>
    This parameter value allowed the buffered view cached with expected time value in second(s).
  </p>

  <h2>Example Usage</h2>
  <p>
    Usually this method called inside a layout file. Here is the basic example for <code>getThemeElement</code> method.
    Here is the content of <code>col-1.php</code> layout file.
  </p>
  <CodeSnippet src="4.0/controller/getthemeelement/2" />

  <p>
    Here is the full file and directory structures for <code>page/html/head</code>.
  </p>
  <CodeSnippet src="4.0/controller/getthemeelement/3" />

  <p>
    And then here is the example content of <code>page/html/head</code>.
  </p>
  <CodeSnippet src="4.0/controller/getthemeelement/4" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/getshortcuticon/" class="btn">
        <i class="fa fa-chevron-left"></i>
        getShortcutIcon
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/gettitle/" class="btn">
        getTitle
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'getThemeElement method',
  description: 'Learn more about getThemeElement method on SENE_Controller class Seme Framework.'
}
</script>
