<template>
  <h1 class="">getAdditionalAfter method</h1>
  <p>
    The <code>getAdditionalAfter</code> method is used to retrieve set of values that loaded through <DocLink to="/4.0/controller/loadcss/">loadCss <i class="fa fa-window-restore"></i></DocLink> method with <code>$utype</code> value equal to &#x22;after&#x22;.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage for <code>getAdditionalAfter</code> method from <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/controller/getadditionalafter/1" />

  <h3>Parameters</h3>
  <p>
    This method does not require any parameter.
  </p>

  <h2>Example Usage</h2>
  <p>
    Usually this method called inside a layout file. Here is the basic example for <code>getAdditionalAfter</code> method that implemented on <code>col-1.php</code> layout file.
  </p>
  <CodeSnippet src="4.0/controller/getadditionalafter/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/getadditional/" class="btn">
        <i class="fa fa-chevron-left"></i>
        getAdditional
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/getadditionalbefore/" class="btn">
        getAdditionalBefore
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'getAdditionalAfter method',
  description: 'Learn more about getAdditionalAfter method on SENE_Controller class Seme Framework.'
}
</script>
