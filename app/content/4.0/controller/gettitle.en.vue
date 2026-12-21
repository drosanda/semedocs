<template>
  <h1 class="">getTitle method</h1>
  <p>
    getTitle the current page, this method used only with <code>setTitle</code> method.
  </p>

  <h2>Basic Usage</h2>
  <p>The basic usage for getTitle method is:</p>
  <CodeSnippet src="4.0/controller/gettitle/1" />

  <h3>Parameters</h3>
  <p>
    There is no parameter available for getTitle method.
  </p>

  <h2>Example Usage</h2>
  <p>
    Usually this method called inside a layout file. Here is the basic example for <code>getJsReady</code> method.
    Here is the content of <code>col-1.php</code> layout file.
  </p>
  <CodeSnippet src="4.0/controller/gettitle/2" />

  <p>
    Here is the full file and directory structures.
  </p>
  <CodeSnippet src="4.0/controller/gettitle/3" />

  <p>
    Here is the content of <code>home.php</code> controller file.
  </p>
  <CodeSnippet src="4.0/controller/gettitle/4" />

  <p>
    The page title will be <code>Hello World!</code>.
  </p>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/getthemeelement/" class="btn">
        <i class="fa fa-chevron-left"></i>
        getThemeElement
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/input/" class="btn">
        input
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'getTitle method',
  description: 'Learn more about getTitle method on SENE_Controller class Seme Framework.'
}
</script>
