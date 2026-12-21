<template>
  <h1 class="">getJsContent method</h1>
  <p>
    The <code>getJsContent</code> method will <b>echo</b> the buffered view components that contain javascript from <DocLink to="/4.0/controller/putjscontent/">putJsContent <i class="fa fa-window-restore"></i></DocLink> method.
    This method usually called in a <DocLink to="/4.0/view/layout/">view layout</DocLink>.
  </p>

  <h2>Basic Usage</h2>
  <p>The basic usage for getJsContent method.</p>
  <CodeSnippet src="4.0/controller/getjscontent/1" />

  <h3>Parameters</h3>
  <p>
    There is no parameter available for getIcon method.
  </p>

  <h2>Example Usage</h2>
  <p>
    Usually this method called inside a layout file. Here is the basic example for <code>getJsContent</code> method.
    Here is the content of <code>col-1.php</code> layout file.
  </p>
  <CodeSnippet src="4.0/controller/getjscontent/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/geticon/" class="btn">
        <i class="fa fa-chevron-left"></i>
        getIcon
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/getjsfooter/" class="btn">
        getJSFooter
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'getJsContent method',
  description: 'Learn more about getJsContent method from SENE_Controller class on Seme Framework 4.'
}
</script>
