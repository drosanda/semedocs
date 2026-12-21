<template>
  <h1 class="">Render method</h1>
  <p>
    Render buffered view content into browser. The buffered view method generated or process from buffered view methods. This method should called in the last of method controller class.
  </p>
  <div class="message is-info">
    <div class="message-body">
      <p>If the constructor method is missed, you may get blank result.</p>
    </div>
  </div>

  <h2>Basic Usage</h2>
  <p>The basic usage for render method is:</p>
  <CodeSnippet src="4.0/controller/render/1" />

  <h3>Parameters</h3>
  <p>
    Render method has 1 optional parameters it is cacheable.
  </p>

  <h4>$cacheable</h4>
  <p>
    This parameter value allowed the buffered view cached with expected time value in second(s).
  </p>

  <h2>Example Usage</h2>
  <p>Here is the full example:</p>
  <CodeSnippet src="4.0/controller/render/2" />

  <div class="message is-info">
    <div class="message-body">
      <p>
        The <code>putThemeContent</code>, <code>putJsContent</code>, and <code>loadLayout</code> method(s) has ability for buffered the html view.
      </p>
    </div>
  </div>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/putthemecontent/" class="btn">
        <i class="fa fa-chevron-left"></i>
        putThemeContent
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/resetthemecontent/" class="btn">
        resetThemeContent
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'render method',
  description: 'Learn more about render metod on SENE_Controller class Seme Framework.'
}
</script>
