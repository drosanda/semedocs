<template>
  <h1 class="">Index Method</h1>
  <p>
    The index method is an <code>abstract method</code> that <b>required</b> on each extended class from <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> and its derivatives.
    The index method are accessible from URL Request and then it will be a fallback method for empty URL request.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>index</code> method from <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/controller/index_method/1" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller" class="btn">
        <i class="fa fa-chevron-left"></i>
        Controller
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/input/" class="btn">
        Input
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Index method',
  description: 'Learn more about index method from SENE_Controller class on Seme Framework 4.'
}
</script>
