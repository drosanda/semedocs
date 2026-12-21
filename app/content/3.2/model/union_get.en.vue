<template>
  <h1 class="">Union Get Method</h1>
  <p>
    The <code>union_get</code> method for getting result from Union Query Builder.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>union_get</code> method from <code>$db</code> property on <DocLink to="/3.2/model/#SENE_Model" target="_blank">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
  </p>

  <CodeSnippet src="3.2/model/union_get/1" />

  <h3>Parameters</h3>
  <p>
    This method has 1 optional parameters.
  </p>

  <h4>$is_debug</h4>
  <p>
    The <code>$is_debug</code> parameter is a marker (<em>flag</em>) to enable <i>debug</i> mode.
    The value of this parameter can be filled with <code>int 1</code> to enable debug mode and display the query to be processed.
    Fill it with another value to not enable debug mode.
    In debug mode, there will be no query execution process to the database system.
  </p>

  <h2>Example</h2>
  <p>
    Here is the example for <code>union_get</code> in a model class.
  </p>
  <CodeSnippet src="3.2/model/union_get/2" />
</template>

<script>
export const meta = {
  title: 'Union Get Method',
  description: 'Learn about union_get method from $db property on SENE_Model class for Seme Framework 3.2.5.'
}
</script>
