<template>
  <h1 class="">getAdditional method</h1>
  <p>
    The <code>getAdditional</code> method is used to retrieve the set array values from <DocLink to="/4.0/view/theme_json">theme.json <i class="fa fa-window-restore"></i></DocLink> to display in the HTML head tag.
    This method is usually called in a <DocLink to="/4.0/view/layout">layout file <i class="fa fa-window-restore"></i></DocLink> or in its layout component.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage for <code>getAdditional</code> method from <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/controller/getadditional/1" />

  <h3>Parameters</h3>
  <p>
    This method does not require any parameter.
  </p>

  <h2>Example</h2>
  <p>
    Usually this method called inside a layout file. Here is the basic example for <code>getAdditional</code> method that implemented on <code>col-1.php</code> layout file.
  </p>
  <CodeSnippet src="4.0/controller/getadditional/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/constructor/" class="btn">
        <i class="fa fa-chevron-left"></i>
        __construct method
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/getadditionalafter/" class="btn">
        getAdditionalAfter method
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Get Additional Method',
  description: 'Learn more about getAdditional method on SENE_Controller class Seme Framework version 4.'
}
</script>
