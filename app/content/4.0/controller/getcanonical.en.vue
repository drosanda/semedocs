<template>
  <h1 class="">getCanonical method</h1>
  <p>
    getCanonical URL for the current page, this method used only with <code>setCanonical</code> method.
  </p>

  <h2>Basic Usage</h2>
  <p>The basic usage for getCanonical method is:</p>
  <CodeSnippet src="4.0/controller/getcanonical/1" />

  <h3>Parameters</h3>
  <p>
    There is no parameter available for getCanonical method.
  </p>

  <h2>Example Usage</h2>
  <p>
    Usually this method called inside a layout file. Here is the basic example for <code>getCanonical</code> method.
    Here is the content of <code>col-1.php</code> layout file.
  </p>
  <CodeSnippet src="4.0/controller/getcanonical/2" />

  <p>
    This example for querying canonical url for use with AMP HTML page.
  </p>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/constructor/" class="btn">
        <i class="fa fa-chevron-left"></i>
        __construct
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/getcontentlanguage/" class="btn">
        getContentLanguage
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'getCanonical method',
  description: 'Learn more about getCanonical method on SENE_Controller class Seme Framework.'
}
</script>
