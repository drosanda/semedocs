<template>
  <h1 class="">Union Create Method</h1>
  <p>
    The <code>union_create</code> method purpose is for creating union query from current Query Builder.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>union_create</code> method from <code>$db</code> property on <DocLink to="/4.0/model/#SENE_Model" target="_blank">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/model/union_create/1" />
  <h3>Parameters</h3>
  <p>This method does not need any parameter.</p>

  <h2>Example</h2>
  <p>
    On this example will show the implementation of <code>union_create</code> method.
  </p>
  <CodeSnippet src="4.0/model/union_create/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/select/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Select Method
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/union_flush/" class="btn">
        Union Flush Method
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Union Create Method',
  description: 'Learn about union_create method from $db property on SENE_Model class for Seme Framework 4.'
}
</script>
